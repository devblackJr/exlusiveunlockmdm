@extends('admin.layouts.admin') {{-- cambia al nombre real de tu layout --}}

@section('title', __('views.admin.configurations.title'))

@section('content')
<style>
    .cf{--line:rgba(128,128,128,.24);--soft:rgba(128,128,128,.08);--accent:#2f6fed}
    .cf-bar,.cf-search,.cf-actions{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
    .cf-bar{justify-content:space-between;margin-bottom:16px}
    .cf :is(input:not([type=checkbox],[type=hidden],[type=color]),select,textarea){width:100%;min-height:38px;padding:8px 10px;border:1px solid var(--line);border-radius:8px;background:transparent;color:inherit;font:inherit}
    .cf-search input{width:260px!important}
    .cf :is(input,select,textarea,button):focus-visible{outline:2px solid var(--accent);outline-offset:2px}
    .cf-card{padding:0;overflow-x:auto;border:1px solid var(--line);border-radius:12px}
    .cf-table{width:100%;border-collapse:collapse;font-size:13.5px}
    .cf-table th,.cf-table td{text-align:left;padding:10px 12px;border-top:1px solid var(--line);white-space:nowrap}
    .cf-table th{border-top:0;background:var(--soft);font-size:12px;font-weight:500;color:var(--g4-ink-muted)}
    .cf-table tbody tr:hover{background:var(--soft)}
    .cf-table .cf-end{width:1%;text-align:right}
    .cf-pill{display:inline-block;padding:2px 9px;border-radius:99px;background:var(--soft);font-size:12px;font-weight:600}
    .cf-pill.on{color:#15945a;background:rgba(21,148,90,.12)}
    .cf-pill.warn{color:#c2710c;background:rgba(217,119,6,.13)}
    .cf-danger{color:#d63b3b!important}
    .cf-panel{position:fixed;inset:0 0 0 auto;margin:0;padding:0;width:min(480px,100%);height:100%;max-height:100%;max-width:100%;overflow-y:auto;border:0;border-left:1px solid var(--line);background:var(--g4-surface,#fff);color:var(--g4-ink,#111827)}
    .cf-panel::backdrop,.cf-modal::backdrop{background:rgba(10,15,25,.5)}
    .cf-head{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:16px 20px;border-bottom:1px solid var(--line)}
    .cf-head h2{margin:0;font-size:18px}
    .cf fieldset{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin:0;padding:16px 20px;border:0;border-bottom:1px solid var(--line)}
    .cf legend{float:left;grid-column:1/-1;padding:0;font-size:14px;font-weight:600}
    .cf label{display:flex;flex-direction:column;gap:4px;font-size:13px}
    .cf label.cf-check{flex-direction:row;align-items:center;gap:8px}
    .cf-wide{grid-column:1/-1}
    .cf-save{position:sticky;bottom:0;display:flex;gap:8px;padding:14px 20px;background:var(--g4-surface,#fff);border-top:1px solid var(--line)}
    .cf-extra{padding:16px 20px}
    .cf-modal{padding:20px;border:0;border-radius:12px;background:#fff;color:#111827;text-align:center}
    @media (max-width:520px){.cf fieldset{grid-template-columns:1fr}.cf-search input{width:100%!important}}
</style>

<div class="cf">
    @if (session('status'))
        <p role="status" class="cf-pill on">{{ session('status') }}</p>
    @endif
    @if ($errors->any())
        <ul class="cf-danger" role="alert">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    @endif

    <div class="cf-bar">
        <form class="cf-search" method="GET" action="{{ route('admin.configurations.index') }}" role="search">
            <input type="search" name="q" value="{{ $search }}" placeholder="Buscar por nombre" aria-label="Buscar">
            <button class="btn btn-outline">Buscar</button>
        </form>
        <button type="button" class="btn btn-primary" onclick="document.getElementById('cf-new').showModal()">Nueva configuración</button>
    </div>

    <div class="card cf-card">
        <table class="cf-table">
            <thead><tr><th>Nombre</th><th>Quiosco</th><th>Equipos</th><th>QR</th><th class="cf-end">Acciones</th></tr></thead>
            <tbody>
            @forelse ($configurations as $c)
                <tr>
                    <td><strong>{{ $c['name'] }}</strong></td>
                    <td>
                        @php($kiosk = $c['policy']['kiosk_enabled'] ?? false)
                        <span class="cf-pill {{ $kiosk ? 'on' : '' }}">{{ $kiosk ? 'Activado' : 'Desactivado' }}</span>
                    </td>
                    <td>{{ $c['managed_devices_count'] }}</td>
                    <td>
                        @if ($c['has_pending_changes'])
                            <span class="cf-pill warn">Regenerar</span>
                        @else
                            {{ $c['enrollment_id'] ? $c['use_count'].' usos' : 'Sin QR' }}
                        @endif
                    </td>
                    <td class="cf-end">
                        @if ($c['qr_text'])
                            <button type="button" class="btn btn-ghost" data-qr="{{ $c['qr_text'] }}" onclick="showQr(this)">Ver QR</button>
                        @endif
                        <button type="button" class="btn btn-outline" onclick="document.getElementById('cf-{{ $c['id'] }}').showModal()">Editar</button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">{{ $search ? 'Nada coincide con la búsqueda.' : 'Aún no hay configuraciones. Crea la primera.' }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:16px">{{ $configurations->links() }}</div>

    @foreach (collect([null])->concat($configurations->items()) as $c)
        @php
            $key = $c['id'] ?? 'new';
            $p = $c['policy'] ?? [];
            $failed = old('_dialog') === (string) $key;
            $val = fn (string $name, $default = '') => $failed ? old($name, $default) : $default;
            $lines = fn (string $name) => is_array($v = $val($name, $p[$name] ?? [])) ? implode("\n", $v) : $v;
            $type = $val('kiosk_type', $p['kiosk_type'] ?? 'web_single');
            $types = ['web' => 'Web', 'web_single' => 'Web única', 'web_open' => 'Web libre', 'launcher' => 'Lanzador de apps'];

            $source = $val('enrollment_agent_source', $c['enrollment_agent_source'] ?? 'active');
            $release = (string) $val('enrollment_agent_release_id', $c['enrollment_agent_release_id'] ?? '');
            $agent = $source === 'release' ? $release : $source;
            $releases = collect($agents ?? []);

            $mode = $val('management_mode', $c['management_mode'] ?? $p['management_mode'] ?? 'fully_managed');
            $color = $val('launcher_background_color', $p['launcher_background_color'] ?? '#7E7F7B');
            $background = (string) $val('launcher_background_image_id', data_get($p, 'launcher_background.id', ''));
            $selectedItems = array_map('strval', (array) $val('library_item_ids', collect($p['library_items'] ?? [])->pluck('id')->all()));
            $library = collect($assets ?? []);
            $assetName = fn ($a) => data_get($a, 'name') ?? data_get($a, 'filename') ?? data_get($a, 'id');
        @endphp
        <dialog id="cf-{{ $key }}" class="cf-panel" aria-labelledby="cf-title-{{ $key }}" @if($failed) data-reopen @endif>
            <div class="cf-head">
                <h2 id="cf-title-{{ $key }}">{{ $c ? $c['name'] : 'Nueva configuración' }}</h2>
                <button type="button" class="btn btn-ghost" onclick="this.closest('dialog').close()">Cerrar</button>
            </div>
            <form method="POST" action="{{ $c ? route('admin.configurations.update', $c['id']) : route('admin.configurations.store') }}">
                @csrf
                @if ($c) @method('PUT') @endif
                <input type="hidden" name="_dialog" value="{{ $key }}">

                <fieldset>
                    <legend>General</legend>
                    <label class="cf-wide">Nombre<input name="name" value="{{ $val('name', $c['name'] ?? '') }}" maxlength="255" required></label>
                    <label class="cf-wide">Agente de enrolamiento
                        <select onchange="setAgent(this)">
                            <option value="active" @selected($agent === 'active')>Agente activo</option>
                            <option value="android" @selected($agent === 'android')>Compilación Android incluida</option>
                            @foreach ($releases as $a)
                                <option value="{{ data_get($a, 'id') }}" @selected($agent === (string) data_get($a, 'id')) @disabled(!data_get($a, 'downloadable', true) && $agent !== (string) data_get($a, 'id'))>
                                    {{ data_get($a, 'version') }} (build {{ data_get($a, 'version_code') }})
                                </option>
                            @endforeach
                            @if ($source === 'release' && !$releases->contains(fn ($a) => (string) data_get($a, 'id') === $release))
                                <option value="{{ $release }}" selected>Versión actual ({{ $release }})</option>
                            @endif
                        </select>
                        <input type="hidden" name="enrollment_agent_source" value="{{ $source }}">
                        <input type="hidden" name="enrollment_agent_release_id" value="{{ $source === 'release' ? $release : '' }}">
                    </label>
                    <label>Modo de administración
                        <select name="management_mode">
                            @foreach (['fully_managed' => 'Totalmente administrado', 'supervised' => 'Supervisado', 'corporate' => 'Corporativo', 'standard' => 'Estándar'] as $v => $text)
                                <option value="{{ $v }}" @selected($v === $mode)>{{ $text }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>Sincronización (min)<input type="number" name="sync_interval_minutes" min="1" max="1440" value="{{ $val('sync_interval_minutes', $p['sync_interval_minutes'] ?? 5) }}"></label>
                    <label class="cf-wide">PIN de mantenimiento<input type="password" name="admin_pin" inputmode="numeric" pattern="[0-9]{6,12}" autocomplete="new-password" placeholder="{{ ($p['admin_pin_enabled'] ?? false) ? 'Sin cambios' : '6 a 12 dígitos' }}"></label>
                    <label class="cf-wide">Notas<textarea name="notes" rows="2">{{ $val('notes', $c['notes'] ?? $p['notes'] ?? '') }}</textarea></label>
                </fieldset>

                <fieldset>
                    <legend>Quiosco</legend>
                    <label class="cf-check cf-wide"><input type="hidden" name="kiosk_enabled" value="0"><input type="checkbox" name="kiosk_enabled" value="1" @checked($val('kiosk_enabled', $p['kiosk_enabled'] ?? false))>Modo quiosco</label>
                    <label class="cf-wide">Tipo
                        <select name="kiosk_type">
                            @foreach ($types + [$type => $type] as $v => $text)
                                <option value="{{ $v }}" @selected($v === $type)>{{ $text }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="cf-wide">URL<input name="url" value="{{ $val('url', $p['url'] ?? '') }}" placeholder="https://"></label>
                    <label class="cf-wide">Orígenes permitidos (uno por línea)<textarea name="allowed_origins" rows="2">{{ $lines('allowed_origins') }}</textarea></label>
                    <label class="cf-wide">Apps permitidas (un paquete por línea)<textarea name="allowed_apps" rows="3">{{ $lines('allowed_apps') }}</textarea></label>
                    <label class="cf-check cf-wide"><input type="hidden" name="launcher_auto_grant_permissions" value="0"><input type="checkbox" name="launcher_auto_grant_permissions" value="1" @checked($val('launcher_auto_grant_permissions', $p['launcher_auto_grant_permissions'] ?? true))>Conceder permisos automáticamente</label>
                </fieldset>

                <fieldset>
                    <legend>Lanzador y biblioteca</legend>
                    <label>Color de fondo<input type="color" name="launcher_background_color" value="{{ $color }}"></label>
                    @if ($library->isNotEmpty())
                        <label>Imagen de fondo
                            <select name="launcher_background_image_id">
                                <option value="">Sin imagen</option>
                                @foreach ($library as $a)
                                    @if (data_get($a, 'type') === 'file' && in_array(data_get($a, 'mime_type'), ['image/jpeg', 'image/png', 'image/webp'], true))
                                        <option value="{{ data_get($a, 'id') }}" @selected($background === (string) data_get($a, 'id'))>{{ $assetName($a) }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </label>
                        <div class="cf-wide">
                            <p>Archivos de la biblioteca</p>
                            @foreach ($library as $a)
                                <label class="cf-check"><input type="checkbox" name="library_item_ids[]" value="{{ data_get($a, 'id') }}" @checked(in_array((string) data_get($a, 'id'), $selectedItems, true))>{{ $assetName($a) }}</label>
                            @endforeach
                        </div>
                    @else
                        {{-- Sin $assets: conserva lo ya guardado --}}
                        <input type="hidden" name="launcher_background_image_id" value="{{ $background }}">
                        @foreach ($selectedItems as $id)
                            <input type="hidden" name="library_item_ids[]" value="{{ $id }}">
                        @endforeach
                        <p class="cf-wide">No hay archivos en la biblioteca.</p>
                    @endif
                </fieldset>

                <fieldset>
                    <legend>Pantalla y sonido</legend>
                    <label>Orientación
                        <select name="orientation">
                            @foreach (['auto' => 'Automática', 'portrait' => 'Vertical', 'landscape' => 'Horizontal'] as $v => $text)
                                <option value="{{ $v }}" @selected($val('orientation', $p['orientation'] ?? 'auto') === $v)>{{ $text }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="cf-check"><input type="hidden" name="keep_screen_on" value="0"><input type="checkbox" name="keep_screen_on" value="1" @checked($val('keep_screen_on', $p['keep_screen_on'] ?? true))>Pantalla siempre encendida</label>
                    <label>Volumen (0 a 100)<input type="number" name="default_volume" min="0" max="100" value="{{ $val('default_volume', $p['default_volume'] ?? '') }}"></label>
                    <label>Brillo (0 a 100)<input type="number" name="default_brightness" min="0" max="100" value="{{ $val('default_brightness', $p['default_brightness'] ?? '') }}"></label>
                </fieldset>

                <fieldset>
                    <legend>Red WiFi</legend>
                    <label>Nombre de la red<input name="wifi_ssid" maxlength="32" value="{{ $val('wifi_ssid', $c['wifi_ssid'] ?? '') }}"></label>
                    <label>Contraseña<input type="password" name="wifi_password" minlength="8" maxlength="63" autocomplete="new-password" placeholder="{{ ($c['wifi_password_enabled'] ?? false) ? 'Sin cambios' : '' }}"></label>
                    <label>Seguridad
                        <select name="wifi_security_type">
                            @foreach (['WPA' => 'WPA', 'NONE' => 'Abierta'] as $v => $text)
                                <option value="{{ $v }}" @selected($val('wifi_security_type', $c['wifi_security_type'] ?? 'WPA') === $v)>{{ $text }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="cf-check"><input type="hidden" name="wifi_hidden" value="0"><input type="checkbox" name="wifi_hidden" value="1" @checked($val('wifi_hidden', $c['wifi_hidden'] ?? false))>Red oculta</label>
                </fieldset>

                <div class="cf-save">
                    <button class="btn btn-primary">{{ $c ? 'Guardar cambios' : 'Crear configuración' }}</button>
                </div>
            </form>

            @if ($c)
                <div class="cf-extra cf-actions">
                    <form method="POST" action="{{ route('admin.configurations.regenerate', $c['id']) }}" onsubmit="return confirm('Se generará un QR nuevo. ¿Continuar?')">
                        @csrf
                        <button class="btn btn-outline">Regenerar QR</button>
                    </form>
                    <form method="POST" action="{{ route('admin.configurations.destroy', $c['id']) }}" onsubmit="return confirm('Los equipos quedarán sin configuración. ¿Eliminar?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-ghost cf-danger">Eliminar configuración</button>
                    </form>
                </div>
            @endif
        </dialog>
    @endforeach

    <dialog id="cf-qr" class="cf-modal">
        <div class="cf-qr"></div>
        <p><button type="button" class="btn btn-outline" onclick="this.closest('dialog').close()">Cerrar</button></p>
    </dialog>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    function setAgent(select) {
        const form = select.form;
        const fixed = ['active', 'android'].includes(select.value);
        form.elements.enrollment_agent_source.value = fixed ? select.value : 'release';
        form.elements.enrollment_agent_release_id.value = fixed ? '' : select.value;
    }
    function showQr(button) {
        const box = document.querySelector('.cf-qr');
        box.innerHTML = '';
        new QRCode(box, {text: button.dataset.qr, width: 280, height: 280, correctLevel: QRCode.CorrectLevel.L});
        document.getElementById('cf-qr').showModal();
    }
    document.querySelector('dialog[data-reopen]')?.showModal();
</script>
@endsection