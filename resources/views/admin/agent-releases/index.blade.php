@extends('admin.layouts.admin')

@section('title', 'Versiones del agente')

@section('content')
@php
    $user = auth()->user();
    $isAdmin = (bool) ($user?->is_admin ?? false)
        || ($user?->can('agent-releases.manage') ?? false);

    $platformLabels = [
        'android' => 'Android',
        'ios' => 'iOS',
        'windows' => 'Windows',
        'macos' => 'macOS',
        'linux' => 'Linux',
    ];
    $platformLabel = $platformLabels[$platform] ?? ucfirst($platform);
    $acceptMap = [
        'android' => '.apk,.aab',
        'ios' => '.ipa',
        'windows' => '.msi,.exe,.msix',
        'macos' => '.pkg,.dmg',
    ];
    $acceptAttr = $acceptMap[$platform] ?? null;

    $formatBytes = static function (?int $bytes): string {
        if (! $bytes) {
            return '—';
        }
        if ($bytes < 1048576) {
            return round($bytes / 1024).' KB';
        }
        return number_format($bytes / 1048576, 1).' MB';
    };

    $sourceType = $activeSource['source'] ?? ($activeRelease ? 'upload' : 'default');
    $activeVersion = $activeSource['version'] ?? ($activeRelease['version'] ?? null);
    $activeCode = $activeSource['version_code'] ?? ($activeRelease['version_code'] ?? null);
    $activeName = $activeSource['artifact_name'] ?? ($activeRelease['artifact_name'] ?? 'Agente MyMDM');
    $activeSize = $activeSource['artifact_size'] ?? ($activeRelease['artifact_size'] ?? null);
    $activeSha = $activeSource['artifact_sha256'] ?? ($activeRelease['artifact_sha256'] ?? null);
    $activeDownloadable = (bool) ($activeSource['downloadable'] ?? ($activeRelease['downloadable'] ?? false));
    $activeDownloadUrl = $activeSource['download_url'] ?? ($activeRelease['download_url'] ?? '/downloads/mdm-agent.apk');
    $hasActiveSource = (bool) ($activeSource['available'] ?? $activeRelease ?? false);
@endphp

<style>
    .ar{display:grid;gap:16px}
    .ar-hero{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px}
    .ar-hero h2{margin:4px 0;font-size:1.35rem}
    .ar-eyebrow{display:inline-flex;align-items:center;gap:6px;font-size:12px;text-transform:uppercase;letter-spacing:.05em;color:var(--g4-ink-muted)}
    .ar-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:16px;align-items:start}
    .ar-pad{padding:16px}
    .ar-stack{display:grid;gap:12px}
    .ar-row{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px}
    .ar-actions{display:flex;flex-wrap:wrap;align-items:center;gap:8px}
    .ar-actions .btn{display:inline-flex;align-items:center;gap:6px}
    .ar-form{display:grid;gap:12px}
    .ar-form label{display:grid;gap:4px;font-size:13px}
    .ar-form input[type="text"],
    .ar-form input[type="number"],
    .ar-form input:not([type]){width:100%;padding:8px 10px;border:1px solid rgba(128,128,128,.35);border-radius:8px;background:transparent;color:inherit;font:inherit}
    .ar-drop{display:grid;place-items:center;text-align:center;gap:6px;padding:18px;border:1px dashed rgba(128,128,128,.45);border-radius:10px;cursor:pointer}
    .ar-drop input[type="file"]{position:absolute;width:1px;height:1px;opacity:0;pointer-events:none}
    .ar-dl{display:grid;grid-template-columns:auto 1fr;gap:6px 12px;margin:0;font-size:13.5px}
    .ar-dl dt{color:var(--g4-ink-muted)}
    .ar-dl dd{margin:0;word-break:break-all}
    .ar-mono{font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace;font-size:12px}
    .ar-scroll{overflow-x:auto}
    .ar-table{width:100%;min-width:680px;border-collapse:collapse}
    .ar-table th,.ar-table td{text-align:left;padding:14px 16px;border-bottom:1px solid rgba(128,128,128,.25)}
    .ar-current{background:rgba(22,163,74,.08)}
    .ar-muted{color:var(--g4-ink-muted);font-size:12.5px}
    .ar-ok{color:#16a34a;font-weight:600}
    .ar-danger{color:#dc2626}
    .ar-pill{display:inline-block;padding:2px 8px;border-radius:999px;font-size:12px;border:1px solid rgba(128,128,128,.3)}
    .ar-pill-ok{color:#16a34a;border-color:rgba(22,163,74,.4);background:rgba(22,163,74,.08)}
    .ar-pill-err{color:#dc2626;border-color:rgba(220,38,38,.4);background:rgba(220,38,38,.08)}
    .ar-copy{background:none;border:0;padding:0;color:inherit;font:inherit;text-decoration:underline dotted;cursor:pointer}
    .ar-readonly{opacity:.95}
</style>

<div class="ar">
    <section class="card ar-pad ar-hero">
        <div>
            <span class="ar-eyebrow"><x-icon name="shield-check" /> Distribución · {{ $platformLabel }}</span>
            <h2>Administrar agentes MyMDM</h2>
            <p class="ar-muted" style="margin:0">Una versión disponible solo se instala en los dispositivos que reciban un comando de actualización.</p>
        </div>
        <a class="btn btn-outline" href="{{ route('admin.agent-releases.index', ['platform' => $platform]) }}">
            <x-icon name="refresh-cw" /> Actualizar
        </a>
    </section>

    @if (session('status'))
        <div class="card ar-pad ar-ok" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="card ar-pad ar-danger" role="alert">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    @if (count($platforms) > 1)
        <nav class="ar-actions" aria-label="Plataforma">
            @foreach ($platforms as $p)
                <a class="btn {{ $p === $platform ? 'btn-primary' : 'btn-outline' }}"
                   href="{{ route('admin.agent-releases.index', ['platform' => $p]) }}">{{ $platformLabels[$p] ?? ucfirst($p) }}</a>
            @endforeach
        </nav>
    @endif

    <section class="ar-grid {{ $isAdmin ? '' : 'ar-readonly' }}">
        <div class="card ar-pad ar-stack">
            <div class="ar-row">
                <div>
                    <span class="ar-eyebrow">Agente objetivo · {{ $platformLabel }}</span>
                    <h3 style="margin:2px 0 0">Versión disponible</h3>
                </div>
                @if ($hasActiveSource && $activeDownloadable)
                    <span class="ar-ok" title="Activa"><x-icon name="check-circle-2" /></span>
                @endif
            </div>

            @if ($hasActiveSource)
                <div class="ar-row" style="justify-content:flex-start;gap:10px">
                    <div>
                        <strong>{{ $activeVersion ?: 'Predeterminado' }}</strong>
                        @if (! is_null($activeCode))
                            <div class="ar-muted">Build {{ $activeCode }}</div>
                        @endif
                    </div>
                </div>

                @if (! $activeDownloadable)
                    <div class="ar-danger">El archivo de la versión activa no está disponible.</div>
                @endif

                <dl class="ar-dl">
                    <dt>Origen</dt>
                    <dd>{{ $sourceType === 'upload' ? 'Subida de administrador' : 'Compilación incluida en el servidor' }}</dd>
                    <dt>Archivo</dt>
                    <dd>{{ $activeName }}</dd>
                    <dt>Tamaño</dt>
                    <dd>{{ $formatBytes($activeSize) }}</dd>
                    <dt>Checksum</dt>
                    <dd class="ar-mono">
                        @if ($activeSha)
                            <button type="button" class="ar-copy" data-copy="{{ $activeSha }}" title="Copiar SHA-256 completo">{{ $activeSha }}</button>
                        @else
                            —
                        @endif
                    </dd>
                </dl>

                <div class="ar-actions">
                    @if ($activeDownloadable)
                        <a class="btn btn-outline" href="{{ $activeDownloadUrl }}">
                            <x-icon name="download" /> Descargar agente activo
                        </a>
                    @endif

                    @if ($isAdmin && $platform === 'android' && $sourceType === 'upload')
                        <form method="POST" action="{{ route('admin.agent-releases.use-default') }}" data-confirm="¿Usar la compilación incluida para {{ $platformLabel }}?">
                            @csrf
                            <input type="hidden" name="platform" value="{{ $platform }}">
                            <button class="btn btn-outline"><x-icon name="rotate-ccw" /> Usar compilación incluida</button>
                        </form>
                    @endif
                </div>
            @else
                <div class="ar-muted">
                    <strong>No hay agente para {{ $platformLabel }}</strong>
                    <div>Sube la primera versión para preparar esta plataforma.</div>
                </div>
            @endif
        </div>

        @if ($isAdmin)
            <form class="card ar-pad ar-form" method="POST" action="{{ route('admin.agent-releases.store') }}" enctype="multipart/form-data" data-busy="Subiendo…">
                @csrf
                <input type="hidden" name="platform" value="{{ $platform }}">

                <div class="ar-row">
                    <div>
                        <span class="ar-eyebrow">Nueva versión · {{ $platformLabel }}</span>
                        <h3 style="margin:2px 0 0">Subir y activar agente</h3>
                    </div>
                    <x-icon name="file-up" />
                </div>

                <label>Nombre de versión
                    <input name="version" value="{{ old('version') }}" maxlength="64" placeholder="Ejemplo: 1.0.0" required>
                </label>

                <label>Número de compilación (build)
                    <input type="number" name="version_code" value="{{ old('version_code', $nextVersionCode) }}" min="1" required>
                    <small class="ar-muted">Aumenta este número para habilitar actualizaciones.</small>
                </label>

                <label class="ar-drop" for="ar-artifact-input">
                    <x-icon name="upload" />
                    <strong id="ar-file-name">Selecciona el agente para {{ $platformLabel }}</strong>
                    <span class="ar-muted" id="ar-file-meta">{{ $acceptAttr ? $acceptAttr.' · ' : '' }}Máximo 500 MB</span>
                    <input id="ar-artifact-input" type="file" name="artifact" @if ($acceptAttr) accept="{{ $acceptAttr }}" @endif required>
                </label>

                <p class="ar-muted" style="margin:0">Verifica la firma, el ID de paquete y el número de compilación antes de publicar. La versión activa se ofrecerá a los dispositivos.</p>

                <div class="ar-actions">
                    <button class="btn btn-primary" type="submit"><x-icon name="upload" /> Subir y activar</button>
                </div>
            </form>
        @endif
    </section>

    <section class="card ar-scroll">
        <div class="ar-pad ar-row" style="border-bottom:1px solid rgba(128,128,128,.2)">
            <div>
                <span class="ar-eyebrow"><x-icon name="archive" /> Historial · {{ $platformLabel }}</span>
                <h3 style="margin:2px 0 0">Versiones subidas</h3>
            </div>
            <span class="ar-muted">{{ count($releases) }} versión(es)</span>
        </div>

        <table class="ar-table">
            <thead>
                <tr>
                    <th>Versión</th>
                    <th>Archivo</th>
                    <th>Estado</th>
                    <th>Checksum</th>
                    <th>Subida</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($releases as $r)
                @php($sha = $r['artifact_sha256'] ?? ($r['apk_sha256'] ?? null))
                @php($size = $r['artifact_size'] ?? ($r['apk_size'] ?? null))
                <tr @class(['ar-current' => ! empty($r['active'])])>
                    <td>
                        <strong>{{ $r['version'] }}</strong>
                        <div class="ar-muted">Build {{ $r['version_code'] }}</div>
                    </td>
                    <td>
                        {{ $r['artifact_name'] ?: 'Agente' }}
                        <div class="ar-muted">{{ $formatBytes($size) }}</div>
                    </td>
                    <td>
                        @if (empty($r['downloadable']))
                            <span class="ar-pill ar-pill-err">Archivo faltante</span>
                        @elseif (! empty($r['active']))
                            <span class="ar-pill ar-pill-ok">Activa</span>
                        @else
                            <span class="ar-pill">Disponible</span>
                        @endif
                    </td>
                    <td class="ar-mono">
                        @if ($sha)
                            <button type="button" class="ar-copy" data-copy="{{ $sha }}" title="Copiar SHA-256 completo">
                                {{ \Illuminate\Support\Str::limit($sha, 16, '…') }}
                            </button>
                        @else
                            <span class="ar-muted">—</span>
                        @endif
                    </td>
                    <td>
                        @if (! empty($r['created_at']))
                            @php($date = \Illuminate\Support\Carbon::parse($r['created_at']))
                            <span title="{{ $date->copy()->timezone(config('app.timezone'))->format('d/m/Y H:i') }}">{{ $date->diffForHumans() }}</span>
                        @else
                            <span class="ar-muted">—</span>
                        @endif
                    </td>
                    <td>
                        <div class="ar-actions">
                            @if (! empty($r['downloadable']) && ! empty($r['download_url']))
                                <a class="btn btn-outline" href="{{ $r['download_url'] }}" title="Descargar">
                                    <x-icon name="download" />
                                </a>
                            @endif

                            @if ($isAdmin && empty($r['active']))
                                @if (! empty($r['downloadable']))
                                    <form method="POST" action="{{ route('admin.agent-releases.activate', $r['id']) }}" data-confirm="¿Activar la versión {{ $r['version'] }}?">
                                        @csrf
                                        <button class="btn btn-primary" type="submit">Activar</button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('admin.agent-releases.destroy', $r['id']) }}" data-confirm="¿Eliminar permanentemente el agente {{ $r['version'] }} (build {{ $r['version_code'] }})?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-ghost ar-danger" type="submit" title="Eliminar">
                                        <x-icon name="trash" />
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No hay versiones subidas para {{ $platformLabel }}.</td></tr>
            @endforelse
            </tbody>
        </table>
    </section>
</div>

<script>
    (function () {
        const fileInput = document.getElementById('ar-artifact-input');
        const fileNameEl = document.getElementById('ar-file-name');
        const fileMetaEl = document.getElementById('ar-file-meta');

        if (fileInput && fileNameEl && fileMetaEl) {
            const defaultName = fileNameEl.textContent;
            const defaultMeta = fileMetaEl.textContent;
            fileInput.addEventListener('change', () => {
                const file = fileInput.files && fileInput.files[0];
                if (!file) {
                    fileNameEl.textContent = defaultName;
                    fileMetaEl.textContent = defaultMeta;
                    return;
                }
                fileNameEl.textContent = file.name;
                fileMetaEl.textContent = file.size < 1048576
                    ? `${Math.round(file.size / 1024)} KB`
                    : `${(file.size / 1048576).toFixed(1)} MB`;
            });
        }

        document.querySelectorAll('.ar form').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
                    event.preventDefault();
                    return;
                }
                const button = form.querySelector('button[type="submit"], button:not([type])');
                if (!button) return;
                if (!button.dataset.origHtml) button.dataset.origHtml = button.innerHTML;
                button.disabled = true;
                if (form.dataset.busy) button.textContent = form.dataset.busy;
            });
        });

        document.querySelectorAll('[data-copy]').forEach((button) => {
            button.addEventListener('click', async () => {
                const origHtml = button.innerHTML;
                try {
                    await navigator.clipboard.writeText(button.dataset.copy);
                    button.textContent = 'Copiado';
                } catch {
                    button.textContent = 'No se pudo copiar';
                }
                setTimeout(() => {
                    button.innerHTML = origHtml;
                }, 1500);
            });
        });
    })();
</script>
@endsection