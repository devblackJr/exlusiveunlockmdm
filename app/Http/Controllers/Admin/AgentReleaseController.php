<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgentRelease;
use App\Models\AuditLog;
use App\Services\AgentReleaseManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AgentReleaseController extends Controller
{
    private const MAX_UPLOAD_KB = 512000;

    public function __construct(private readonly AgentReleaseManager $releases) {}

    public function index(Request $request): View|JsonResponse
    {
        $platform = $this->platform($request);

        $items = AgentRelease::query()
            ->where('platform', $platform)
            ->latest('version_code')
            ->latest()
            ->get()
            ->map(fn (AgentRelease $release): array => [
                ...$this->present($release),
                'downloadable' => $this->releases->isDownloadable($release),
            ]);

        if ($request->expectsJson()) {
            return response()->json($items);
        }

        $activeRelease = $items->firstWhere('active', true);
        $activeSource = $this->releases->source($platform);

        if (($activeSource['source'] ?? null) === 'upload' && $activeRelease) {
            $activeSource['downloadable'] = (bool) ($activeRelease['downloadable'] ?? false);
        } elseif (($activeSource['available'] ?? false) === true) {
            $fallbackPath = $this->releases->fallbackApkPath();
            $activeSource['downloadable'] = $fallbackPath !== '' && is_file($fallbackPath);
        } else {
            $activeSource['downloadable'] = false;
        }

        return view('admin.agent-releases.index', [
            'releases' => $items,
            'platform' => $platform,
            'platforms' => AgentReleaseManager::PLATFORMS,
            'activeRelease' => $activeRelease,
            'activeSource' => $activeSource,
            'nextVersionCode' => ($items->max('version_code') ?? 0) + 1,
        ]);
    }

    public function source(Request $request): JsonResponse
    {
        return response()->json($this->releases->source($this->platform($request)));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $platform = $this->platform($request);
        $fileRules = ['nullable', 'file', 'max:'.self::MAX_UPLOAD_KB];

        if ($platform === 'android') {
            $fileRules[] = 'extensions:apk';
        }

        $data = $request->validate([
            'artifact' => [...$fileRules, 'required_without:apk'],
            'apk' => [...$fileRules, 'required_without:artifact'],
            'version' => ['required', 'string', 'max:64'],
            'version_code' => [
                'required', 'integer', 'min:1', 'max:2147483647',
                Rule::unique(AgentRelease::class, 'version_code')->where('platform', $platform),
            ],
        ], [
            'version_code.unique' => 'Ya existe una versión con ese código en esta plataforma.',
        ]);

        $field = $request->hasFile('artifact') ? 'artifact' : 'apk';
        $file = $request->file($field);

        if (! $file instanceof UploadedFile) {
            throw ValidationException::withMessages([
                $field => 'Debes adjuntar un archivo válido.',
            ]);
        }

        $release = $this->guard($field, fn () => $this->releases->store(
            $file,
            $data['version'],
            (int) $data['version_code'],
            $platform,
        ));

        $this->audit($request, 'AGENT_RELEASE_UPLOADED', [
            'agent_release_id' => $release->id,
            'platform' => $release->platform,
            'version' => $release->version,
            'version_code' => $release->version_code,
        ]);

        return $this->respond($request, $this->present($release), $release->platform, "Versión {$release->version} subida.", 201);
    }

    public function activate(Request $request, AgentRelease $release): JsonResponse|RedirectResponse
    {
        $this->guard('release', fn () => $this->releases->activate($release));
        $this->audit($request, 'AGENT_RELEASE_ACTIVATED', ['agent_release_id' => $release->id]);

        return $this->respond($request, $this->releases->source($release->platform), $release->platform, "Versión {$release->version} activada.");
    }

    public function useDefault(Request $request): JsonResponse|RedirectResponse
    {
        $platform = $this->platform($request);
        $fallbackPath = $this->releases->fallbackApkPath();

        if ($fallbackPath === '' || ! is_file($fallbackPath)) {
            throw ValidationException::withMessages([
                'apk' => 'No se encontró el agente predeterminado. Compílalo y verifica que el servidor pueda leer el archivo.',
            ]);
        }

        $this->guard('apk', fn () => $this->releases->useDefault($platform));
        $this->audit($request, 'AGENT_DEFAULT_SELECTED', ['platform' => $platform]);

        return $this->respond($request, $this->releases->source($platform), $platform, 'Se usará el agente predeterminado.');
    }

    public function destroy(Request $request, AgentRelease $release): JsonResponse|RedirectResponse
    {
        $version = $release->version;
        $releaseId = $release->id;

        $this->guard('release', fn () => $this->releases->delete($release));
        $this->audit($request, 'AGENT_RELEASE_DELETED', [
            'agent_release_id' => $releaseId,
            'version' => $version,
        ]);

        return $this->respond($request, ['ok' => true], $release->platform, "Versión {$version} eliminada.");
    }

    public function download(AgentRelease $release): BinaryFileResponse
    {
        abort_unless($this->releases->isDownloadable($release), 404, 'Agent not found.');

        return response()->download(
            $this->releases->storedApkPath($release),
            $release->original_name ?: basename((string) $release->apk_path),
            ['Content-Type' => 'application/octet-stream'],
        );
    }

    /** Convierte los errores del servicio en errores de validación. */
    private function guard(string $field, callable $action): mixed
    {
        try {
            return $action();
        } catch (RuntimeException $exception) {
            throw ValidationException::withMessages([$field => $exception->getMessage()]);
        }
    }

    private function present(AgentRelease $release): array
    {
        return [
            'id' => $release->id,
            'platform' => $release->platform,
            'version' => $release->version,
            'version_code' => $release->version_code,
            'artifact_name' => $release->original_name,
            'artifact_sha256' => $release->apk_sha256,
            'artifact_size' => $release->apk_size,
            'apk_sha256' => $release->apk_sha256,
            'apk_size' => $release->apk_size,
            'download_url' => $release->download_url,
            'active' => (bool) $release->active,
            'created_at' => $release->created_at?->toISOString(),
        ];
    }

    private function respond(Request $request, mixed $payload, string $platform, string $message, int $status = 200): JsonResponse|RedirectResponse
    {
        return $request->expectsJson()
            ? response()->json($payload, $status)
            : redirect()->route('admin.agent-releases.index', ['platform' => $platform])->with('status', $message);
    }

    private function audit(Request $request, string $action, array $payload): void
    {
        AuditLog::query()->create([
            'user_id' => $request->user()?->id,
            'action' => $action,
            'payload' => $payload,
        ]);
    }

    private function platform(Request $request): string
    {
        return $request->validate([
            'platform' => ['nullable', Rule::in(AgentReleaseManager::PLATFORMS)],
        ])['platform'] ?? 'android';
    }
}