<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgentRelease;
use App\Models\AuditLog;
use App\Models\Configuration;
use App\Models\KioskAsset;
use App\Services\AgentReleaseManager;
use App\Services\ConfigurationEnrollment;
use App\Services\ConfigurationPolicyManager;
use App\Support\AdminPin;
use App\Support\PolicyPayload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ConfigurationController extends Controller
{
    /** Listas simples de la política: campo => máximo de elementos. */
    private const LISTS = ['blocked_apps' => 200, 'disabled_apps' => 200, 'blocked_sites' => 200, 'blocked_activities' => 100];

    /** Interruptores de la política: campo => valor por defecto. */
    private const FLAGS = [
        'whitelist_mode' => false,
        'disable_installs' => true,
        'vpn_enabled' => false,
        'lock_settings' => false,
        'disable_status_bar' => false,
        'disable_screenshot' => false,
        'disable_camera' => false,
        'disable_usb' => false,
        'block_settings_access' => false,
        'curfew_enabled' => false,
        'uninstall_protection_enabled' => true,
        'tamper_lockdown' => true,
        'block_self_uninstall' => true,
    ];

    /** Textos de la política: campo => valor por defecto. */
    private const TEXTS = [
        'management_mode' => 'fully_managed',
        'dns_primary' => '1.1.1.1',
        'dns_secondary' => '1.0.0.1',
        'curfew_time' => '22:00',
        'mdm_package_name' => 'com.mdm.agent',
    ];

    /** @var array<string, string> */
    private array $agentHashes = [];

    public function index(Request $request, AgentReleaseManager $releases): View|JsonResponse
    {
        $search = trim((string) $request->query('q'));

        $query = Configuration::query()
            ->where('user_id', $request->user()->id)
            ->with(['activeEnrollment', 'enrollmentAgentRelease'])
            ->withCount('devices')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"));

        if ($request->expectsJson()) {
            return response()->json($query->latest()->get()->map(fn (Configuration $c): array => $this->present($c)));
        }

        $configurations = $query->orderBy('name')
            ->paginate(15)
            ->withQueryString()
            ->through(fn (Configuration $c): array => [
                ...$this->present($c),
                'qr_text' => $c->activeEnrollment?->qr_text,
            ]);

        $agents = AgentRelease::query()
            ->where('platform', 'android')
            ->orderByDesc('version_code')
            ->get()
            ->map(fn (AgentRelease $release): array => [
                'id' => $release->id,
                'version' => $release->version,
                'version_code' => $release->version_code,
                'downloadable' => $releases->isDownloadable($release),
            ]);

        $assets = KioskAsset::query()
            ->whereIn('platform', ['android', 'all'])
            ->whereIn('type', ['app', 'android_app', 'file'])
            ->get();

        return view('admin.configurations.index', compact('configurations', 'search', 'agents', 'assets'));
    }

    public function store(Request $request, ConfigurationEnrollment $generator): JsonResponse|RedirectResponse
    {
        $values = $this->validated($request);

        $configuration = DB::transaction(function () use ($values, $request, $generator): Configuration {
            $configuration = new Configuration($values);
            $configuration->user_id = $request->user()->id;
            $configuration->save();
            $enrollment = $generator->generate($configuration);
            $this->audit($request, 'CONFIGURATION_CREATED', $configuration, $enrollment->id);

            return $configuration;
        });

        return $this->respond($request, $configuration, 'Configuración creada.', 201);
    }

    public function update(Request $request, Configuration $configuration, ConfigurationPolicyManager $configurationPolicies): JsonResponse|RedirectResponse
    {
        $this->authorizeOwner($request, $configuration);

        DB::transaction(function () use ($request, $configuration, $configurationPolicies): void {
            $locked = Configuration::query()->lockForUpdate()->findOrFail($configuration->id);
            $locked->update($this->validated($request, $locked));
            if ($locked->wasChanged('policy')) {
                $configurationPolicies->synchronizeLinkedDevices($locked, $request->user()->id);
            }
            $this->audit($request, 'CONFIGURATION_UPDATED', $locked);
        });

        return $this->respond($request, $configuration->refresh(), 'Configuración guardada.');
    }

    public function regenerate(Request $request, Configuration $configuration, ConfigurationEnrollment $generator): JsonResponse|RedirectResponse
    {
        $this->authorizeOwner($request, $configuration);

        if ($configuration->platform !== 'android') {
            throw ValidationException::withMessages(['platform' => 'Los códigos QR solo existen para configuraciones Android.']);
        }

        DB::transaction(function () use ($request, $configuration, $generator): void {
            $enrollment = $generator->generate($configuration);
            $this->audit($request, 'CONFIGURATION_QR_REGENERATED', $configuration, $enrollment->id);
        });

        return $this->respond($request, $configuration->refresh(), 'QR regenerado.');
    }

    public function destroy(Request $request, Configuration $configuration): JsonResponse|RedirectResponse
    {
        $this->authorizeOwner($request, $configuration);

        DB::transaction(function () use ($request, $configuration): void {
            $locked = Configuration::query()->lockForUpdate()->findOrFail($configuration->id);
            $locked->activeEnrollment()->update(['status' => 'revoked']);
            $locked->devices()->update(['configuration_id' => null]);
            $this->audit($request, 'CONFIGURATION_DELETED', $locked);
            $locked->delete();
        });

        return $request->expectsJson()
            ? response()->json(['ok' => true])
            : redirect()->route('admin.configurations.index')->with('status', 'Configuración eliminada.');
    }

    private function authorizeOwner(Request $request, Configuration $configuration): void
    {
        abort_unless((string) $configuration->user_id === (string) $request->user()->id, 404);
    }

    private function respond(Request $request, Configuration $configuration, string $message, int $status = 200): JsonResponse|RedirectResponse
    {
        if (! $request->expectsJson()) {
            return redirect()->route('admin.configurations.index')->with('status', $message);
        }

        $configuration->load('activeEnrollment')->loadCount('devices');

        return response()->json($this->present($configuration), $status);
    }

    private function present(Configuration $configuration): array
    {
        $platform = $configuration->platform ?: 'android';
        $policy = [
            'sync_interval_minutes' => 5,
            'launcher_background_color' => '#7E7F7B',
            'launcher_background' => null,
            'launcher_auto_grant_permissions' => true,
            'default_volume' => null,
            'default_brightness' => null,
            'notes' => '',
            ...array_fill_keys(array_keys(self::LISTS), []),
            ...self::FLAGS,
            ...self::TEXTS,
            ...($configuration->policy ?? []),
        ];

        // Nunca exponer hashes
        foreach (['admin_pin', 'curfew_password', 'uninstall_password'] as $secret) {
            $policy["{$secret}_enabled"] = ! empty($policy["{$secret}_hash"]);
            unset($policy["{$secret}_hash"]);
        }

        $wifi = $configuration->wifi ?? [];
        $enrollment = $configuration->activeEnrollment;
        $qr = $enrollment ? (json_decode($enrollment->qr_text, true) ?: []) : [];
        $wifiChanged = ($qr['android.app.extra.PROVISIONING_WIFI_SSID'] ?? '') !== ($wifi['ssid'] ?? '')
            || ($qr['android.app.extra.PROVISIONING_WIFI_PASSWORD'] ?? '') !== ($wifi['password'] ?? '')
            || ($qr['android.app.extra.PROVISIONING_WIFI_SECURITY_TYPE'] ?? 'WPA') !== ($wifi['security_type'] ?? 'WPA')
            || ($qr['android.app.extra.PROVISIONING_WIFI_HIDDEN'] ?? false) !== ($wifi['hidden'] ?? false);

        $agentChanged = false;
        if ($platform === 'android' && $enrollment) {
            try {
                $path = app(ConfigurationEnrollment::class)->agentPath($configuration);
                $agentChanged = ! is_file($path) || ($this->agentHashes[$path] ??= hash_file('sha256', $path)) !== $enrollment->apk_sha256;
            } catch (ValidationException) {
                $agentChanged = true;
            }
        }

        return [
            'id' => $configuration->id,
            'name' => $configuration->name,
            'platform' => $platform,
            'management_mode' => $policy['management_mode'],
            'notes' => $policy['notes'],
            'enrollment_agent_source' => $configuration->enrollment_agent_source ?? 'active',
            'enrollment_agent_release_id' => $configuration->enrollment_agent_release_id,
            'qr_apk_sha256' => $enrollment?->apk_sha256,
            'policy' => $policy,
            'wifi_ssid' => $wifi['ssid'] ?? '',
            'wifi_security_type' => $wifi['security_type'] ?? 'WPA',
            'wifi_hidden' => $wifi['hidden'] ?? false,
            'wifi_password_enabled' => ! empty($wifi['password']),
            'has_pending_changes' => $platform === 'android' && $enrollment && ($wifiChanged || $agentChanged),
            'enrollment_id' => $enrollment?->id,
            'qr_created_at' => $enrollment?->created_at?->toISOString(),
            'use_count' => $enrollment?->use_count ?? 0,
            'managed_devices_count' => (int) ($configuration->devices_count ?? 0),
        ];
    }

    /** Ajustes propios del formulario web. Solo toca lo que llega, para no borrar lo demás. */
    private function normalizeForm(Request $request): void
    {
        if ($request->expectsJson()) {
            return;
        }

        foreach (['allowed_apps', 'allowed_origins', ...array_keys(self::LISTS)] as $field) {
            if (! $request->exists($field) || is_array($request->input($field))) {
                continue;
            }
            $lines = array_map('trim', preg_split('/\R/', (string) $request->input($field)));
            $request->merge([$field => array_values(array_filter($lines, fn (string $line) => $line !== ''))]);
        }

        // Sin casillas marcadas el navegador no envía el campo
        if (! $request->exists('library_item_ids')) {
            $request->merge(['library_item_ids' => []]);
        }
    }

    private function validated(Request $request, ?Configuration $configuration = null): array
    {
        $this->normalizeForm($request);

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'platform' => ['nullable', Rule::in(['android'])],
            'enrollment_agent_source' => ['nullable', Rule::in(['active', 'android', 'release'])],
            'enrollment_agent_release_id' => ['nullable', 'exists:agent_releases,id'],
            'management_mode' => ['nullable', Rule::in(['fully_managed', 'supervised', 'corporate', 'standard'])],
            'notes' => ['nullable', 'string', 'max:4000'],
            'kiosk_enabled' => ['required', 'boolean'],
            'kiosk_type' => ['nullable', 'string'],
            'allowed_apps' => ['nullable', 'array', 'max:100'],
            'allowed_apps.*' => ['string', 'max:255', 'distinct'],
            'library_item_ids' => ['nullable', 'array', 'max:100'],
            'library_item_ids.*' => ['distinct', 'exists:kiosk_assets,id'],
            'launcher_background_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'launcher_background_image_id' => ['nullable', 'exists:kiosk_assets,id'],
            'launcher_auto_grant_permissions' => ['nullable', 'boolean'],
            'url' => ['nullable', 'string', 'max:2048'],
            'allowed_origins' => ['present', 'array', 'max:100'],
            'allowed_origins.*' => ['string', 'max:2048'],
            'orientation' => ['required', 'in:auto,portrait,landscape'],
            'keep_screen_on' => ['required', 'boolean'],
            'sync_interval_minutes' => ['nullable', 'integer', 'min:1', 'max:1440'],
            'default_volume' => ['nullable', 'integer', 'min:0', 'max:100'],
            'default_brightness' => ['nullable', 'integer', 'min:0', 'max:100'],
            'admin_pin' => ['nullable', 'string', 'regex:/^[0-9]{6,12}$/'],
            'wifi_ssid' => ['nullable', 'string', 'max:32'],
            'wifi_security_type' => ['required', 'in:WPA,NONE'],
            'wifi_password' => ['nullable', 'string', 'max:63'],
            'wifi_hidden' => ['required', 'boolean'],
            'dns_primary' => ['nullable', 'ip'],
            'dns_secondary' => ['nullable', 'ip'],
            'curfew_time' => ['nullable', 'date_format:H:i'],
            'curfew_password' => ['nullable', 'string', 'min:4', 'max:50'],
            'uninstall_password' => ['nullable', 'string', 'min:4', 'max:50'],
            'mdm_package_name' => ['nullable', 'string', 'max:191'],
        ];
        foreach (self::LISTS as $field => $max) {
            $rules[$field] = ['nullable', 'array', "max:{$max}"];
            $rules["{$field}.*"] = ['string', 'max:255'];
        }
        foreach (array_keys(self::FLAGS) as $field) {
            $rules[$field] = ['nullable', 'boolean'];
        }

        $data = $request->validate($rules);
        $old = $configuration?->policy ?? [];

        $agentSource = $data['enrollment_agent_source'] ?? $configuration?->enrollment_agent_source ?? 'active';
        $agentReleaseId = $request->exists('enrollment_agent_release_id')
            ? ($data['enrollment_agent_release_id'] ?? null)
            : $configuration?->enrollment_agent_release_id;
        if ($agentSource === 'release') {
            $release = $agentReleaseId ? AgentRelease::query()->find($agentReleaseId) : null;
            if ($release === null || $release->platform !== 'android' || ! app(AgentReleaseManager::class)->isDownloadable($release)) {
                throw ValidationException::withMessages(['enrollment_agent_release_id' => 'Elige un agente disponible.']);
            }
        }

        $url = trim($data['url'] ?? '');
        $type = $data['kiosk_type'] ?? $old['kiosk_type'] ?? 'web_single';
        $apps = $data['allowed_apps'] ?? $old['allowed_apps'] ?? [];
        $librarySelected = $request->exists('library_item_ids');
        $libraryIds = $librarySelected
            ? ($data['library_item_ids'] ?? [])
            : collect($old['library_items'] ?? [])->pluck('id')->all();
        $libraryItems = $type === 'launcher' ? $this->libraryItems($libraryIds) : [];
        $backgroundId = $request->exists('launcher_background_image_id')
            ? ($data['launcher_background_image_id'] ?? null)
            : data_get($old, 'launcher_background.id');
        $background = $type === 'launcher' ? $this->launcherBackground($backgroundId) : null;

        // Las apps de la biblioteca se suman a las escritas a mano
        if ($type === 'launcher' && $librarySelected) {
            $apps = collect($apps)
                ->merge(collect($libraryItems)->whereIn('type', ['app', 'android_app'])->pluck('package_name'))
                ->filter()->unique()->values()->all();
        }

        PolicyPayload::validate($type, $url, $data['allowed_origins'], $data['orientation'], $apps, $libraryItems);

        $enabled = (bool) $data['kiosk_enabled'];
        $pin = ! empty($data['admin_pin']) ? AdminPin::hash($data['admin_pin']) : ($old['admin_pin_hash'] ?? null);
        if ($enabled && ($pin === null || (in_array($type, ['web', 'web_single', 'web_open'], true) && $url === ''))) {
            throw ValidationException::withMessages(['kiosk_enabled' => 'El modo quiosco requiere un PIN de mantenimiento y, en modo web, una URL.']);
        }

        $wifi = null;
        $ssid = trim($data['wifi_ssid'] ?? '');
        if ($ssid !== '') {
            $security = $data['wifi_security_type'];
            $password = $security === 'NONE' ? '' : ($data['wifi_password'] ?? $configuration?->wifi['password'] ?? '');
            if ($security === 'WPA' && strlen($password) < 8) {
                throw ValidationException::withMessages(['wifi_password' => 'La contraseña WPA debe tener al menos 8 caracteres.']);
            }
            $wifi = ['ssid' => $ssid, 'security_type' => $security, 'password' => $password, 'hidden' => (bool) $data['wifi_hidden']];
        }

        // Se parte de la política guardada para no perder claves
        $policy = [
            ...$old,
            'kiosk_enabled' => $enabled,
            'kiosk_type' => $type,
            'allowed_apps' => array_values($apps),
            'library_items' => $libraryItems,
            'launcher_background_color' => strtoupper($data['launcher_background_color'] ?? $old['launcher_background_color'] ?? '#7E7F7B'),
            'launcher_background' => $background,
            'launcher_auto_grant_permissions' => (bool) ($data['launcher_auto_grant_permissions'] ?? $old['launcher_auto_grant_permissions'] ?? true),
            'url' => $url,
            'allowed_origins' => $data['allowed_origins'],
            'orientation' => $data['orientation'],
            'keep_screen_on' => (bool) $data['keep_screen_on'],
            'sync_interval_minutes' => (int) ($data['sync_interval_minutes'] ?? $old['sync_interval_minutes'] ?? 5),
            'default_volume' => $this->optionalInt($request, $data, 'default_volume', $old),
            'default_brightness' => $this->optionalInt($request, $data, 'default_brightness', $old),
            'notes' => $request->exists('notes') ? (string) ($data['notes'] ?? '') : ($old['notes'] ?? ''),
            'admin_pin_hash' => $pin,
        ];
        foreach (array_keys(self::LISTS) as $field) {
            $policy[$field] = array_values($data[$field] ?? $old[$field] ?? []);
        }
        foreach (self::FLAGS as $field => $default) {
            $policy[$field] = (bool) ($data[$field] ?? $old[$field] ?? $default);
        }
        foreach (self::TEXTS as $field => $default) {
            $policy[$field] = $data[$field] ?? $old[$field] ?? $default;
        }
        foreach (['curfew_password', 'uninstall_password'] as $secret) {
            $policy["{$secret}_hash"] = ! empty($data[$secret])
                ? password_hash($data[$secret], PASSWORD_BCRYPT)
                : ($old["{$secret}_hash"] ?? null);
        }

        return [
            'name' => trim($data['name']),
            'platform' => 'android',
            'enrollment_agent_source' => $agentSource,
            'enrollment_agent_release_id' => $agentSource === 'release' ? $agentReleaseId : null,
            'wifi' => $wifi,
            'policy' => $policy,
        ];
    }

    /** Vacío borra el valor; si el campo no llega, se conserva el guardado. */
    private function optionalInt(Request $request, array $data, string $key, array $old): ?int
    {
        $value = $request->exists($key) ? ($data[$key] ?? null) : ($old[$key] ?? null);

        return $value === null ? null : (int) $value;
    }

    /** @return array<int, array<string, mixed>> */
    private function libraryItems(array $ids): array
    {
        $assets = KioskAsset::query()
            ->whereIn('id', $ids)
            ->whereIn('platform', ['android', 'all'])
            ->whereIn('type', ['app', 'android_app', 'file'])
            ->get()
            ->keyBy('id');

        return collect($ids)->map(fn ($id) => $assets->get($id)?->policyPayload())->filter()->values()->all();
    }

    private function launcherBackground(int|string|null $id): ?array
    {
        if ($id === null) {
            return null;
        }

        $asset = KioskAsset::withTrashed()->find($id);
        if ($asset === null || $asset->type !== 'file' || ! in_array($asset->mime_type, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            throw ValidationException::withMessages(['launcher_background_image_id' => 'Selecciona una imagen PNG, JPEG o WebP de la biblioteca.']);
        }

        return $asset->policyPayload();
    }

    private function audit(Request $request, string $action, Configuration $configuration, int|string|null $enrollmentId = null): void
    {
        AuditLog::query()->create([
            'user_id' => $request->user()->id,
            'action' => $action,
            'payload' => ['configuration_id' => $configuration->id, 'enrollment_id' => $enrollmentId],
        ]);
    }
}