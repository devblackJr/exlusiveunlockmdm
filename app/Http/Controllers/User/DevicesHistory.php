<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Configuration;
use App\Models\Device;
use App\Models\DeviceCommand;
use App\Models\DeviceGroup;
use App\Models\Enrollment;
use App\Models\KioskAsset;
use App\Models\Organization;
use App\Services\AgentReleaseManager;
use App\Services\ConfigurationPolicyManager;
use App\Services\DevicePolicyHistory;
use App\Support\AdminPin;
use App\Support\PolicyPayload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DevicesHistory extends Controller
{
    /* ───────────── Vista y consultas ───────────── */

    public function page(Request $request)
    {
        $devices = $this->ownedDevices($request)->latest()->get();

        $imeis = Enrollment::query()
            ->where('user_id', $request->user()->getKey())
            ->whereIn('device_id', $devices->pluck('id'))
            ->pluck('imei', 'device_id');

        $configs = Configuration::query()
            ->whereIn('id', $devices->pluck('configuration_id')->filter())
            ->pluck('name', 'id');

        return view('user.device_history', compact('devices', 'imeis', 'configs'));
    }

    /** Lista JSON ligera de los dispositivos propios. */
    public function index(Request $request)
    {
        return $this->ownedDevices($request)->latest()->get()
            ->map(fn (Device $device) => $this->summary($device));
    }

    /** Resumen JSON de un dispositivo propio. */
    public function show(Request $request, Device $device)
    {
        $this->authorizeDevice($request, $device);

        return $this->summary($device);
    }

    public function devices(Request $request)
    {
        return $this->ownedDevices($request)
            ->when($this->selectedOrganizationId($request), fn ($query, $id) => $query->where('organization_id', $id))
            ->with(['organization', 'policy', 'policyStatus', 'group'])
            ->latest()
            ->get()
            ->map(fn (Device $device) => [
                ...$this->summary($device),
                'organization' => $this->organizationData($device->organization),
                'group' => $this->groupData($device->group),
                'platform' => $device->platform ?: 'android',
                'os_version' => $device->os_version ?: $device->android_version,
                'sdk_version' => $device->sdk_version,
                'agent_version_code' => $device->agent_version_code,
                'management_channel' => 'android_dpc',
                'sync_state' => $this->managementSyncState($device),
                'non_sync_threshold_hours' => $device->organization?->non_sync_threshold_hours ?? 24,
                'kiosk_enabled' => (bool) $device->policy?->kiosk_enabled,
                'kiosk_type' => $device->policy?->kiosk_type ?? 'web',
                'url' => $device->policy?->url ?? '',
                // --- Resumen de control parental ---
                'blocked_apps_count' => count($device->policy?->blocked_apps ?? []),
                'blocked_sites_count' => count($device->policy?->blocked_sites ?? []),
                'whitelist_mode' => (bool) $device->policy?->whitelist_mode,
                'curfew_enabled' => (bool) $device->policy?->curfew_enabled,
            ]);
    }

    public function device(Device $device, AgentReleaseManager $releases)
    {
        $this->authorizeDevice(request(), $device);

        $device->load([
            'organization', 'group', 'configuration', 'policy', 'policyStatus',
            'commands' => fn ($query) => $query->latest('created_at')->latest('id')->limit(12),
            'installedApps',
            'locations' => fn ($query) => $query->latest('created_at')->limit(50),
        ]);
        $availableAgent = $releases->source($device->platform ?: 'android');
        $isAdmin = $this->isAdmin(request());
        $organizationIds = $isAdmin ? null : [$device->organization_id];

        return [
            'device' => [
                ...$this->summary($device),
                'organization_id' => $device->organization_id,
                'organization' => $this->organizationData($device->organization),
                'group_id' => $device->group_id,
                'group' => $this->groupData($device->group),
                'configuration_id' => $device->configuration_id,
                'configuration_name' => $device->configuration?->name,
                'platform' => $device->platform ?: 'android',
                'os_version' => $device->os_version ?: $device->android_version,
                'sdk_version' => $device->sdk_version,
                'agent_version_code' => $device->agent_version_code,
                'volume_level' => $device->volume_level,
                'brightness_level' => $device->brightness_level,
                'metrics' => $device->metrics ?? [],
                'screen' => [
                    'available' => $device->screen_path !== null && Storage::disk('local')->exists($device->screen_path),
                    'updated_at' => optional($device->screen_updated_at)->toISOString(),
                ],
                'sync_state' => $this->managementSyncState($device),
                'non_sync_threshold_hours' => $device->organization?->non_sync_threshold_hours ?? 24,
                'enrolled_at' => optional($device->enrolled_at)->toISOString(),
                'revoked' => $device->revoked_at !== null,
                'reset_status' => $device->reset_status,
                'reset_error' => $device->reset_error,
            ],
            'policy' => PolicyPayload::fromModel($device->policy, $device->organization?->name),
            'permissions' => ['view', 'update', 'delete', 'commands'],
            'policy_status' => $device->policyStatus ? [
                'revision' => $device->policyStatus->revision,
                'status' => $device->policyStatus->status,
                'error_message' => $device->policyStatus->error_message,
                'applied_at' => optional($device->policyStatus->applied_at)->toISOString(),
            ] : null,
            'available_agent' => $availableAgent,
            'update_available' => ($availableAgent['available'] ?? false) && (
                (int) ($availableAgent['version_code'] ?? 0) > $device->agent_version_code
                || ((int) ($availableAgent['version_code'] ?? 0) === $device->agent_version_code
                    && (string) ($availableAgent['version'] ?? '') !== $device->agent_version)
            ),
            'commands' => $device->commands->map(fn (DeviceCommand $command) => $this->commandData($command))->values(),
            'history' => $this->deviceHistory($device),
            'groups' => DeviceGroup::query()->when($organizationIds, fn ($query) => $query->whereIn('organization_id', $organizationIds))->orderBy('name')->get()->map(fn (DeviceGroup $group) => $this->groupData($group))->values(),
            'organizations' => Organization::query()->when($organizationIds, fn ($query) => $query->whereIn('id', $organizationIds))->orderBy('name')->get()->map(fn (Organization $organization) => $this->organizationData($organization))->values(),
            'library_assets' => KioskAsset::query()->whereIn('platform', ['android', 'all'])->latest()->get()->map->present()->values(),
            'configurations' => Configuration::query()
                ->when(! $isAdmin, fn ($query) => $query->where('user_id', request()->user()->getKey()))
                ->where('platform', $device->platform ?: 'android')
                ->orderBy('name')
                ->get(['id', 'name', 'platform']),
            // --- Inventario de apps y ubicaciones ---
            'installed_apps' => $device->installedApps->map(fn ($a) => [
                'package_name' => $a->package_name,
                'app_label' => $a->app_label,
                'version_name' => $a->version_name,
                'version_code' => $a->version_code,
                'is_system' => $a->is_system,
                'last_seen' => optional($a->last_seen)->toISOString(),
            ])->values(),
            'locations' => $device->locations->map(fn ($l) => [
                'latitude' => $l->latitude,
                'longitude' => $l->longitude,
                'accuracy' => $l->accuracy,
                'battery_level' => $l->battery_level,
                'created_at' => optional($l->created_at)->toISOString(),
            ])->values(),
        ];
    }

    /* ───────────── Acciones desde la tabla ───────────── */

    public function action(Request $request, Device $device, string $action)
    {
        $this->authorizeDevice($request, $device);
        $releases = app(AgentReleaseManager::class);

        match ($action) {
            'update' => $this->command($request->merge(['type' => 'agent_update']), $device, $releases),
            'reset' => $this->resetDevice($request, $device),
            'cancel-reset' => $this->cancelReset($request, $device),
            'revoke' => $this->revokeDevice($request, $device),
            'delete' => $this->deleteDevice($request, $device),
            default => abort(404),
        };

        return response()->json(['ok' => true]);
    }

    /* ───────────── Grupos (solo administradores) ───────────── */

    public function groups(Request $request)
    {
        $this->authorizeAdmin($request);

        return DeviceGroup::query()
            ->when($this->selectedOrganizationId($request), fn ($query, $id) => $query->where('organization_id', $id))
            ->withCount('devices')
            ->orderBy('name')
            ->get()
            ->map(fn (DeviceGroup $group) => $this->groupData($group));
    }

    public function createGroup(Request $request)
    {
        $this->authorizeAdmin($request);
        $organizationId = $this->selectedOrganizationId($request) ?? Organization::default()->id;
        $data = $request->validate(['name' => ['required', 'string', 'max:100', Rule::unique('device_groups', 'name')->where('organization_id', $organizationId)]]);
        $group = DeviceGroup::query()->create(['organization_id' => $organizationId, 'name' => trim($data['name'])]);
        $this->audit($request, 'DEVICE_GROUP_CREATED', ['group_id' => $group->id, 'name' => $group->name]);

        return response()->json($this->groupData($group), 201);
    }

    public function updateGroup(Request $request, DeviceGroup $group)
    {
        $this->authorizeAdmin($request);
        $data = $request->validate(['name' => ['required', 'string', 'max:100', Rule::unique('device_groups', 'name')->where('organization_id', $group->organization_id)->ignore($group->id)]]);
        $group->update(['name' => trim($data['name'])]);
        $this->audit($request, 'DEVICE_GROUP_UPDATED', ['group_id' => $group->id, 'name' => $group->name]);

        return $this->groupData($group->loadCount('devices'));
    }

    public function deleteGroup(Request $request, DeviceGroup $group)
    {
        $this->authorizeAdmin($request);
        $payload = ['group_id' => $group->id, 'name' => $group->name, 'devices' => $group->devices()->count()];
        $group->delete();
        $this->audit($request, 'DEVICE_GROUP_DELETED', $payload);

        return ['ok' => true];
    }

    /* ───────────── Gestión del dispositivo ───────────── */

    public function updateDeviceIdentity(Request $request, Device $device, AgentReleaseManager $releases)
    {
        $this->authorizeDevice($request, $device);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'organization_id' => ['sometimes', 'required', 'id', 'exists:organizations,id'],
            'group_id' => ['nullable', 'id', 'exists:device_groups,id'],
        ]);
        $organizationId = $data['organization_id'] ?? $device->organization_id ?? Organization::default()->id;
        if (isset($data['organization_id']) && $data['organization_id'] !== $device->organization_id) {
            $this->authorizeAdmin($request);
        }
        $groupId = array_key_exists('group_id', $data) ? $data['group_id'] : $device->group_id;
        if ($groupId && ! DeviceGroup::query()->whereKey($groupId)->where('organization_id', $organizationId)->exists()) {
            throw ValidationException::withMessages(['group_id' => 'The group must belong to the same organization as the device.']);
        }
        $device->update(['name' => trim($data['name']), 'organization_id' => $organizationId, 'group_id' => $groupId]);
        $this->audit($request, 'DEVICE_IDENTITY_UPDATED', ['name' => $device->name, 'organization_id' => $organizationId, 'group_id' => $groupId], $device);

        return $this->device($device->refresh(), $releases);
    }

    public function command(Request $request, Device $device, AgentReleaseManager $releases)
    {
        $this->authorizeDevice($request, $device);
        $data = $request->validate([
            'type' => ['required', 'in:agent_update,set_volume,set_brightness,LOCK,UNLOCK,WIPE,REBOOT,PUSH_RULES,ENABLE_KIOSK,DISABLE_KIOSK'],
            'value' => ['nullable', 'integer', 'min:0', 'max:100'],
            'force' => ['nullable', 'boolean'],
            'payload' => ['nullable', 'array'],
        ]);
        abort_if($device->revoked_at !== null, 409, 'A revoked device cannot receive commands.');

        if ($data['type'] === 'agent_update') {
            $source = $releases->source($device->platform ?: 'android');
            if (! ($source['available'] ?? false)) {
                throw ValidationException::withMessages(['type' => 'No agent is available for this platform.']);
            }
            $isNewer = (int) $source['version_code'] > $device->agent_version_code
                || ((int) $source['version_code'] === $device->agent_version_code
                    && (string) $source['version'] !== $device->agent_version);
            if (! $isNewer && ! ($data['force'] ?? false)) {
                throw ValidationException::withMessages(['type' => 'This device already uses the latest release.']);
            }
            $payload = [
                'version' => $source['version'],
                'version_code' => $source['version_code'],
                'apk_sha256' => $source['artifact_sha256'] ?? $source['apk_sha256'] ?? null,
                'forced' => (bool) ($data['force'] ?? false),
            ];
        } elseif (in_array($data['type'], ['set_volume', 'set_brightness'], true)) {
            if ($device->configuration_id !== null) {
                throw ValidationException::withMessages(['type' => 'Change volume and brightness in this device’s main configuration.']);
            }
            if (! isset($data['value'])) {
                throw ValidationException::withMessages(['value' => 'A value is required.']);
            }
            $payload = ['value' => (int) $data['value']];
        } else {
            // LOCK, UNLOCK, WIPE, REBOOT, PUSH_RULES, ENABLE_KIOSK, DISABLE_KIOSK
            $payload = $data['payload'] ?? [];
        }

        DB::transaction(function () use ($request, $device, $data, $payload): void {
            $device->commands()->where('type', $data['type'])->where('status', 'pending')->update([
                'status' => 'cancelled',
                'completed_at' => now(),
            ]);
            $command = $device->commands()->create([
                'user_id' => $request->user()->id,
                'type' => $data['type'],
                'payload' => $payload,
                'status' => 'pending',
            ]);
            $this->audit($request, 'DEVICE_COMMAND_CREATED', ['command_id' => $command->id, 'type' => $command->type, 'payload' => $payload], $device);
        });

        return $this->device($device->refresh(), $releases);
    }

    public function updateDevice(Request $request, Device $device)
    {
        $this->authorizeDevice($request, $device);
        if ($device->configuration_id !== null) {
            throw ValidationException::withMessages([
                'configuration' => 'Disable the reusable profile before editing this device’s policy directly.',
            ]);
        }

        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'kiosk_enabled' => ['required', 'boolean'],
            'kiosk_type' => ['nullable', 'string'],
            'url' => ['nullable', 'string'],
            'allowed_origins' => ['nullable', 'array'],
            'allowed_origins.*' => ['string'],
            'allowed_apps' => ['nullable', 'array', 'max:100'],
            'allowed_apps.*' => ['string', 'max:255', 'distinct'],
            'library_item_ids' => ['nullable', 'array', 'max:100'],
            'library_item_ids.*' => ['id', 'distinct', 'exists:kiosk_assets,id'],
            'launcher_background_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'launcher_background_image_id' => ['nullable', 'id', 'exists:kiosk_assets,id'],
            'launcher_auto_grant_permissions' => ['nullable', 'boolean'],
            'orientation' => ['nullable', 'string'],
            'keep_screen_on' => ['required', 'boolean'],
            'sync_interval_minutes' => ['nullable', 'integer', 'min:1', 'max:1440'],
            'default_volume' => ['nullable', 'integer', 'min:0', 'max:100'],
            'default_brightness' => ['nullable', 'integer', 'min:0', 'max:100'],
            'admin_pin' => ['nullable', 'string', 'regex:/^[0-9]{6,12}$/'],

            // --- Control de apps ---
            'blocked_apps' => ['nullable', 'array', 'max:200'],
            'blocked_apps.*' => ['string', 'max:200'],
            'disabled_apps' => ['nullable', 'array', 'max:200'],
            'disabled_apps.*' => ['string', 'max:200'],
            'whitelist_mode' => ['nullable', 'boolean'],
            'disable_installs' => ['nullable', 'boolean'],

            // --- Sitios / VPN / DNS ---
            'blocked_sites' => ['nullable', 'array', 'max:200'],
            'blocked_sites.*' => ['string', 'max:255'],
            'vpn_enabled' => ['nullable', 'boolean'],
            'dns_primary' => ['nullable', 'string', 'max:45'],
            'dns_secondary' => ['nullable', 'string', 'max:45'],

            // --- Controles de admin ---
            'lock_settings' => ['nullable', 'boolean'],
            'disable_status_bar' => ['nullable', 'boolean'],
            'disable_screenshot' => ['nullable', 'boolean'],
            'disable_camera' => ['nullable', 'boolean'],
            'disable_usb' => ['nullable', 'boolean'],
            'block_settings_access' => ['nullable', 'boolean'],

            // --- Curfew ---
            'curfew_enabled' => ['nullable', 'boolean'],
            'curfew_time' => ['nullable', 'regex:/^([01][0-9]|2[0-3]):[0-5][0-9]$/'],
            'curfew_password' => ['nullable', 'string', 'min:4', 'max:50'],
            'uninstall_password' => ['nullable', 'string', 'min:4', 'max:50'],
            'uninstall_protection_enabled' => ['nullable', 'boolean'],
            'tamper_lockdown' => ['nullable', 'boolean'],

            // --- Otros ---
            'block_self_uninstall' => ['nullable', 'boolean'],
            'mdm_package_name' => ['nullable', 'string', 'max:191'],
            'blocked_activities' => ['nullable', 'array', 'max:100'],
            'blocked_activities.*' => ['string', 'max:255'],
        ]);

        $policy = $device->policy;
        $kioskType = $data['kiosk_type'] ?? 'web';
        $url = trim($data['url'] ?? '');
        $allowedOrigins = array_values($data['allowed_origins'] ?? []);
        $orientation = $data['orientation'] ?? 'auto';
        $allowedApps = $data['allowed_apps'] ?? $policy?->allowed_apps ?? [];
        $libraryIds = $data['library_item_ids'] ?? collect($policy?->library_items ?? [])->pluck('id')->all();
        $libraryItems = $kioskType === 'launcher' ? $this->libraryItems($libraryIds) : [];
        $backgroundImageId = $request->exists('launcher_background_image_id')
            ? ($data['launcher_background_image_id'] ?? null)
            : data_get($policy?->launcher_background, 'id');
        $launcherBackground = $kioskType === 'launcher' ? $this->launcherBackground($backgroundImageId) : null;
        if ($kioskType === 'launcher' && $request->exists('library_item_ids')) {
            $allowedApps = collect($libraryItems)->whereIn('type', ['app', 'android_app'])->pluck('package_name')->filter()->unique()->values()->all();
        }
        PolicyPayload::validate($kioskType, $url, $allowedOrigins, $orientation, $allowedApps, $libraryItems);

        $updates = [
            'kiosk_enabled' => $data['kiosk_enabled'],
            'kiosk_type' => $kioskType,
            'url' => $url,
            'allowed_origins' => $allowedOrigins,
            'allowed_apps' => $allowedApps,
            'library_items' => $libraryItems,
            'launcher_background_color' => strtoupper($data['launcher_background_color'] ?? $policy?->launcher_background_color ?? '#7E7F7B'),
            'launcher_background' => $launcherBackground,
            'launcher_auto_grant_permissions' => $data['launcher_auto_grant_permissions'] ?? $policy?->launcher_auto_grant_permissions ?? true,
            'orientation' => $orientation,
            'keep_screen_on' => $data['keep_screen_on'],
            'sync_interval_minutes' => $data['sync_interval_minutes'] ?? $policy?->sync_interval_minutes ?? 5,
            'default_volume' => $request->exists('default_volume') ? ($data['default_volume'] ?? null) : $policy?->default_volume,
            'default_brightness' => $request->exists('default_brightness') ? ($data['default_brightness'] ?? null) : $policy?->default_brightness,
        ];
        if (! empty($data['admin_pin'])) {
            $updates['admin_pin_hash'] = AdminPin::hash($data['admin_pin']);
        }

        // --- Nuevos campos de control parental ---
        $updates['blocked_apps'] = array_values($data['blocked_apps'] ?? $policy?->blocked_apps ?? []);
        $updates['disabled_apps'] = array_values($data['disabled_apps'] ?? $policy?->disabled_apps ?? []);
        $updates['whitelist_mode'] = (bool) ($data['whitelist_mode'] ?? $policy?->whitelist_mode ?? false);
        $updates['disable_installs'] = (bool) ($data['disable_installs'] ?? $policy?->disable_installs ?? true);

        $updates['blocked_sites'] = array_values($data['blocked_sites'] ?? $policy?->blocked_sites ?? []);
        $updates['vpn_enabled'] = (bool) ($data['vpn_enabled'] ?? $policy?->vpn_enabled ?? false);
        $updates['dns_primary'] = $data['dns_primary'] ?? $policy?->dns_primary ?? '1.1.1.1';
        $updates['dns_secondary'] = $data['dns_secondary'] ?? $policy?->dns_secondary ?? '1.0.0.1';

        $updates['lock_settings'] = (bool) ($data['lock_settings'] ?? $policy?->lock_settings ?? false);
        $updates['disable_status_bar'] = (bool) ($data['disable_status_bar'] ?? $policy?->disable_status_bar ?? false);
        $updates['disable_screenshot'] = (bool) ($data['disable_screenshot'] ?? $policy?->disable_screenshot ?? false);
        $updates['disable_camera'] = (bool) ($data['disable_camera'] ?? $policy?->disable_camera ?? false);
        $updates['disable_usb'] = (bool) ($data['disable_usb'] ?? $policy?->disable_usb ?? false);
        $updates['block_settings_access'] = (bool) ($data['block_settings_access'] ?? $policy?->block_settings_access ?? false);

        $updates['curfew_enabled'] = (bool) ($data['curfew_enabled'] ?? $policy?->curfew_enabled ?? false);
        $updates['curfew_time'] = $data['curfew_time'] ?? $policy?->curfew_time ?? '22:00';
        if (! empty($data['curfew_password'])) {
            $updates['curfew_password_hash'] = password_hash($data['curfew_password'], PASSWORD_BCRYPT);
        }
        if (! empty($data['uninstall_password'])) {
            $updates['uninstall_password_hash'] = password_hash($data['uninstall_password'], PASSWORD_BCRYPT);
        }
        $updates['uninstall_protection_enabled'] = (bool) ($data['uninstall_protection_enabled'] ?? $policy?->uninstall_protection_enabled ?? true);
        $updates['tamper_lockdown'] = (bool) ($data['tamper_lockdown'] ?? $policy?->tamper_lockdown ?? true);

        $updates['block_self_uninstall'] = (bool) ($data['block_self_uninstall'] ?? $policy?->block_self_uninstall ?? true);
        $updates['mdm_package_name'] = $data['mdm_package_name'] ?? $policy?->mdm_package_name ?? 'com.mdm.agent';
        $updates['blocked_activities'] = array_values($data['blocked_activities'] ?? $policy?->blocked_activities ?? []);

        DB::transaction(function () use ($request, $device, $data, $updates): void {
            $previousPolicy = $device->policy()->firstOrFail()->toArray();
            if (trim($data['name'] ?? '') !== '') {
                $device->update(['name' => trim($data['name'])]);
            }
            // A través del modelo para que se apliquen los casts de los arrays.
            $current = $device->policy()->lockForUpdate()->firstOrFail();
            $current->forceFill([...$updates, 'revision' => $current->revision + 1])->save();

            app(DevicePolicyHistory::class)->record($device, $previousPolicy, 'DEVICE_POLICY_UPDATED', $request->user()->id);
        });

        return $this->device($device->refresh(), app(AgentReleaseManager::class));
    }

    public function assignConfiguration(Request $request, Device $device, AgentReleaseManager $releases, ConfigurationPolicyManager $configurationPolicies)
    {
        $this->authorizeDevice($request, $device);
        $data = $request->validate(['configuration_id' => ['required', 'id', 'exists:configurations,id']]);
        $configuration = Configuration::query()
            ->when(! $this->isAdmin($request), fn ($query) => $query->where('user_id', $request->user()->getKey()))
            ->findOrFail($data['configuration_id']);
        if ($configuration->platform !== ($device->platform ?: 'android')) {
            throw ValidationException::withMessages(['configuration_id' => 'The configuration must use the same platform as the device.']);
        }

        DB::transaction(function () use ($request, $device, $configuration, $configurationPolicies): void {
            $previousPolicy = $device->policy()->first()?->toArray() ?? [];
            $configurationPolicies->assign($configuration, $device);
            app(DevicePolicyHistory::class)->record($device, $previousPolicy, 'DEVICE_CONFIGURATION_ASSIGNED', $request->user()->id,
                ['configuration_id' => $configuration->id, 'configuration_name' => $configuration->name]);
        });

        return $this->device($device->refresh(), $releases);
    }

    public function detachConfiguration(Request $request, Device $device, AgentReleaseManager $releases)
    {
        $this->authorizeDevice($request, $device);
        DB::transaction(function () use ($request, $device): void {
            $configuration = $device->configuration;
            $device->update(['configuration_id' => null]);
            $this->audit($request, 'DEVICE_CONFIGURATION_DETACHED', [
                'configuration_id' => $configuration?->id,
                'configuration_name' => $configuration?->name,
            ], $device);
        });

        return $this->device($device->refresh(), $releases);
    }

    public function revokeDevice(Request $request, Device $device)
    {
        $this->authorizeDevice($request, $device);
        $device->update(['revoked_at' => $device->revoked_at ?? now()]);
        $this->audit($request, 'DEVICE_REVOKED', [], $device);

        return ['ok' => true];
    }

    public function deleteDevice(Request $request, Device $device)
    {
        $this->authorizeDevice($request, $device);
        $request->validate(['confirmation' => ['required', 'in:DELETE,SUPPRIMER']]);
        DB::transaction(function () use ($request, $device): void {
            $device = Device::query()->lockForUpdate()->findOrFail($device->id);
            if ($device->reset_status === 'pending') {
                $device->update(['reset_status' => null, 'reset_id' => null, 'reset_error' => null]);
                $this->audit($request, 'DEVICE_RESET_CANCELLED', ['reason' => 'device_deleted'], $device);
            }
            if ($device->screen_path !== null) {
                Storage::disk('local')->delete($device->screen_path);
            }
            $device->update(['revoked_at' => now()]);
            $device->delete();
            $this->audit($request, 'DEVICE_DELETED', [], $device);
        });

        return ['ok' => true];
    }

    public function cancelReset(Request $request, Device $device)
    {
        $this->authorizeDevice($request, $device);
        DB::transaction(function () use ($request, $device): void {
            $device = Device::query()->lockForUpdate()->findOrFail($device->id);
            abort_unless($device->reset_status === 'pending', 409, 'The command was already dispatched or no command is pending.');
            $device->update(['reset_status' => null, 'reset_id' => null, 'reset_error' => null]);
            $this->audit($request, 'DEVICE_RESET_CANCELLED', [], $device);
        });

        return $this->device($device->refresh(), app(AgentReleaseManager::class));
    }

    public function resetDevice(Request $request, Device $device)
    {
        $this->authorizeDevice($request, $device);
        $request->validate(['confirmation' => ['required', 'in:RESET,REINITIALISER']]);
        DB::transaction(function () use ($request, $device): void {
            $device = Device::query()->lockForUpdate()->findOrFail($device->id);
            abort_if($device->revoked_at !== null, 409, 'A revoked device cannot receive commands.');
            if (in_array($device->reset_status, ['pending', 'dispatched'])) {
                return;
            }
            $device->update([
                'reset_id' => (string) $device->id,
                'reset_status' => 'pending',
                'reset_error' => null,
            ]);
            $this->audit($request, 'DEVICE_RESET_REQUESTED', ['reset_id' => $device->reset_id], $device);
        });

        return $this->device($device->refresh(), app(AgentReleaseManager::class));
    }

    /* ───────────── Privados ───────────── */

    private function ownedDevices(Request $request)
    {
        $userId = $request->user()->getKey();
        $linked = Enrollment::query()->where('user_id', $userId)->whereNotNull('device_id')->select('device_id');

        return Device::query()->where(fn ($query) => $query
            ->where('user_id', $userId)
            ->orWhere(fn ($query) => $query->whereNull('user_id')->whereIn('id', $linked)));
    }

    private function authorizeDevice(Request $request, Device $device): void
    {
        abort_unless($this->ownedDevices($request)->whereKey($device->getKey())->exists(), 403);
    }

    private function isAdmin(Request $request): bool
    {
        return $request->user()->role === 'admin';
    }

    private function authorizeAdmin(Request $request): void
    {
        abort_unless($this->isAdmin($request), 403);
    }

    private function audit(Request $request, string $action, array $payload, ?Device $device = null): void
    {
        AuditLog::query()->create([
            'user_id' => $request->user()->id,
            'device_id' => $device?->id,
            'action' => $action,
            'payload' => $payload,
        ]);
    }

    private function summary(Device $device): array
    {
        return [
            'id' => $device->id,
            'name' => $device->name,
            'serial_number' => $device->serial_number,
            'manufacturer' => $device->manufacturer,
            'model' => $device->model,
            'android_version' => $device->android_version,
            'agent_version' => $device->agent_version,
            'battery_level' => $device->battery_level,
            'battery_charging' => $device->battery_charging,
            'last_seen_at' => optional($device->last_seen_at)->toISOString(),
            'status' => $this->status($device),
        ];
    }

    private function deviceHistory(Device $device): array
    {
        $commands = $device->commands->map(fn (DeviceCommand $command) => [
            ...$this->commandData($command), 'kind' => 'command',
        ]);
        $events = AuditLog::query()->where('device_id', $device->id)->whereIn('action', DevicePolicyHistory::ACTIONS)
            ->latest('created_at')->latest('id')->limit(30)->get()->map(function (AuditLog $event) use ($device): array {
                $payload = $event->payload ?? [];
                $status = $payload['status'] ?? 'recorded';
                if ($status === 'pending' && ((int) ($payload['revision'] ?? 0) < (int) ($device->policy?->revision ?? 0)
                    || ($payload['enrollment_id'] ?? null) !== $device->enrollment_id)) {
                    $status = 'cancelled';
                }

                return [
                    'id' => $event->id, 'kind' => 'policy', 'type' => $event->action,
                    'status' => $status, 'payload' => $payload,
                    'error_message' => $payload['error'] ?? null,
                    'created_at' => $event->created_at?->toISOString(),
                ];
            });

        return $commands->concat($events)->sortByDesc(fn (array $entry) => ($entry['created_at'] ?? '').$entry['id'])
            ->take(30)->values()->all();
    }

    private function status(Device $device): string
    {
        if ($device->revoked_at) {
            return 'Revoked';
        }

        return $device->last_seen_at && $device->last_seen_at->greaterThan(now()->subMinutes(7))
            ? 'Online'
            : 'Offline';
    }

    private function commandData(DeviceCommand $command): array
    {
        return [
            'id' => $command->id,
            'type' => $command->type,
            'payload' => $command->payload,
            'status' => $command->status,
            'error_message' => $command->error_message ?? $command->error,
            'created_at' => $command->created_at->toISOString(),
            'completed_at' => optional($command->completed_at)->toISOString(),
        ];
    }

    private function groupData(?DeviceGroup $group): ?array
    {
        return $group === null ? null : [
            'id' => $group->id,
            'organization_id' => $group->organization_id,
            'name' => $group->name,
            'devices_count' => $group->devices_count ?? null,
        ];
    }

    private function organizationData(?Organization $organization): ?array
    {
        return $organization === null ? null : [
            'id' => $organization->id,
            'name' => $organization->name,
            'slug' => $organization->slug,
            'non_sync_threshold_hours' => $organization->non_sync_threshold_hours,
        ];
    }

    private function managementSyncState(Device $device): string
    {
        $thresholdHours = (int) ($device->organization?->non_sync_threshold_hours ?? 24);
        $lastActivity = $device->last_seen_at ?? $device->enrolled_at;
        if ($lastActivity === null || $lastActivity->lessThan(now()->subHours($thresholdHours))) {
            return 'not_synchronized';
        }

        $policyStatus = $device->policyStatus;

        return $policyStatus?->status === 'applied' && (int) $policyStatus->revision >= (int) ($device->policy?->revision ?? 1)
            ? 'synchronized'
            : 'pending';
    }

    private function selectedOrganizationId(Request $request): ?string
    {
        $organizationId = $request->header('X-Organization-Id');

        return $organizationId && Organization::query()->whereKey($organizationId)->exists()
            ? $organizationId
            : null;
    }

    /** @return array<int, array<string, mixed>> */
    private function libraryItems(array $ids): array
    {
        $assets = KioskAsset::query()->whereIn('id', $ids)->whereIn('platform', ['android', 'all'])->whereIn('type', ['app', 'android_app', 'file'])->get()->keyBy('id');

        return collect($ids)->map(fn (string $id) => $assets->get($id)?->policyPayload())->filter()->values()->all();
    }

    private function launcherBackground(?string $id): ?array
    {
        if ($id === null) {
            return null;
        }

        $asset = KioskAsset::withTrashed()->find($id);
        if ($asset === null || $asset->type !== 'file' || ! in_array($asset->mime_type, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            throw ValidationException::withMessages([
                'launcher_background_image_id' => 'Select a PNG, JPEG or WebP image from the library.',
            ]);
        }

        return $asset->policyPayload();
    }
}