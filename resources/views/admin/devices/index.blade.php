@extends('admin.layouts.admin') {{-- cambia al nombre real de tu layout --}}

@section('title', 'Dispositivos')

@push('styles')
<style>
    .dv{--dv-line:rgba(128,128,128,.22);--dv-soft:rgba(128,128,128,.08);--dv-ok:#15945a;--dv-bad:#d63b3b;--dv-accent:#2f6fed}
    .dv-search{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:20px}
    .dv-search input{flex:1 1 220px;max-width:380px;min-width:0}
    .dv input:not([type=hidden]),.dv select{height:40px;padding:0 12px;border:1px solid var(--dv-line);border-radius:8px;background:transparent;color:inherit;font:inherit}
    .dv :is(input,select,button,a,summary):focus-visible{outline:2px solid var(--dv-accent);outline-offset:2px}
    .dv-card{padding:0;overflow:hidden}
    .dv-table{width:100%;border-collapse:collapse}
    .dv-table th{text-align:left;font-size:12.5px;font-weight:500;color:var(--g4-ink-muted);padding:12px 20px;background:var(--dv-soft)}
    .dv-table td{padding:14px 20px;border-top:1px solid var(--dv-line);vertical-align:middle}
    .dv-table tbody tr:hover{background:var(--dv-soft)}
    .dv-device{display:flex;align-items:center;gap:14px}
    /* El icono del teléfono se llena según la batería */
    .dv-phone{position:relative;flex:none;width:26px;height:44px;border:2px solid currentColor;border-radius:7px;overflow:hidden;color:var(--g4-ink-muted)}
    .dv-phone::before{content:"";position:absolute;top:3px;left:50%;width:8px;height:2px;margin-left:-4px;border-radius:2px;background:currentColor;z-index:1}
    .dv-phone i{position:absolute;inset:auto 0 0;background:var(--dv-ok);opacity:.35}
    .dv-phone.low i{background:var(--dv-bad);opacity:.6}
    .dv-name{font-weight:600;font-size:15px}
    .dv-muted{color:var(--g4-ink-muted);font-size:12.5px}
    .dv-num{font-variant-numeric:tabular-nums}
    .dv-pill{display:inline-flex;align-items:center;gap:7px;padding:3px 10px;border-radius:99px;font-size:12.5px;font-weight:600;white-space:nowrap;background:var(--dv-soft);color:var(--g4-ink-muted)}
    .dv-pill::before{content:"";width:7px;height:7px;border-radius:50%;background:currentColor}
    .dv-pill.on{color:var(--dv-ok);background:rgba(21,148,90,.12)}
    .dv-pill.revoked{color:var(--dv-bad);background:rgba(214,59,59,.12)}
    .dv-warn{color:var(--dv-bad);font-size:12.5px;font-weight:600}
    .dv-end{text-align:right!important}
    .dv-empty{text-align:center;padding:48px 20px!important;color:var(--g4-ink-muted)}

    .dv-panel{position:fixed;inset:0 0 0 auto;margin:0;padding:0;width:min(420px,100%);height:100%;max-height:100%;max-width:100%;border:0;border-left:1px solid var(--dv-line);background:var(--g4-surface,#fff);color:var(--g4-ink,#111827);text-align:left;overflow-y:auto}
    .dv-panel::backdrop{background:rgba(10,15,25,.5)}
    .dv-head{position:sticky;top:0;z-index:1;display:flex;justify-content:space-between;align-items:flex-start;gap:12px;padding:20px;background:inherit;border-bottom:1px solid var(--dv-line)}
    .dv-head h2{margin:0 0 4px;font-size:19px}
    .dv-group{padding:20px;border-bottom:1px solid var(--dv-line)}
    .dv-group h3{margin:0 0 12px;font-size:14px}
    .dv-group form{display:flex;gap:8px;margin:0 0 10px}
    .dv-group form:last-child{margin-bottom:0}
    .dv-group :is(input,select){flex:1;min-width:0}
    .dv-group button{white-space:nowrap}
    .dv-group .dv-full button{width:100%}
    .dv-group summary{cursor:pointer;font-weight:600;font-size:14px}
    .dv-group details[open] summary{margin-bottom:12px}
    .dv-danger{color:var(--dv-bad)!important}
    .dv-card{overflow-x:auto;border:1px solid var(--dv-line);border-radius:12px}
    .dv-table th,.dv-table td{padding-left:14px;padding-right:14px}
    .dv-table td{font-size:13.5px}
    .dv-meter{display:block;width:96px;height:5px;margin:5px 0;border-radius:3px;background:var(--dv-line);overflow:hidden}
    .dv-meter i{display:block;height:100%;background:var(--dv-accent)}
    .dv-meter i.low{background:var(--dv-bad)}
    .dv-info{display:grid;grid-template-columns:auto 1fr;gap:8px 16px;margin:0;font-size:13px}
    .dv-info dt{color:var(--g4-ink-muted)}
    .dv-info dd{margin:0;text-align:right;overflow-wrap:anywhere}

    @media (max-width:960px){
        .dv-table thead{display:none}
        .dv-table,.dv-table tbody,.dv-table tr,.dv-table td{display:block;width:100%}
        .dv-table tr{padding:12px 0;border-top:1px solid var(--dv-line)}
        .dv-table td{padding:6px 16px;border:0}
        .dv-table td[data-label]{display:flex;justify-content:space-between;align-items:center;gap:12px;text-align:right}
        .dv-table td[data-label]::before{content:attr(data-label);color:var(--g4-ink-muted);font-size:12.5px}
        .dv-end .btn{width:100%}
    }
    @media (min-width:961px){
        .dv-table th,.dv-table td{padding:8px}
        .dv-table th{font-size:12px;white-space:nowrap}
        .dv-table td{font-size:12.5px;line-height:1.35}
        .dv-table .dv-muted,.dv-table .dv-warn{font-size:11.5px}
        .dv-table .dv-name{font-size:13.5px}
        .dv-device{gap:8px}
        .dv-phone{width:18px;height:30px;border-radius:5px}
        .dv-meter{width:60px;height:4px;margin:3px 0}
        .dv-pill{padding:2px 8px;font-size:11.5px}
        .dv-end{width:1%;white-space:nowrap}
        .dv-end>.btn{padding:4px 10px;font-size:12.5px}
    }
</style>
@endpush

@section('content')
<div class="dv">
    <form class="dv-search" method="GET" action="{{ route('admin.devices.index') }}" role="search">
        <input type="search" name="q" value="{{ $search }}" placeholder="Nombre, modelo, serie o IMEI" aria-label="Buscar dispositivo">
        <button class="btn btn-primary">Buscar</button>
        @if ($search)
            <a class="btn btn-ghost" href="{{ route('admin.devices.index') }}">Limpiar</a>
        @endif
    </form>

    <div class="card dv-card">
        <table class="dv-table">
            <thead>
                <tr><th>Dispositivo</th><th>IMEI o serie</th><th>Estado</th><th>Batería</th><th>Almacenamiento</th><th>Red wifi</th><th class="dv-end">Acciones</th></tr>
            </thead>
            <tbody>
            @forelse ($devices as $device)
                @php
                    $metrics = json_decode($device->metrics ?? '', true) ?: [];
                    $seen = $device->last_seen_at ? \Illuminate\Support\Carbon::parse($device->last_seen_at) : null;
                    $online = $seen?->gt(now()->subMinutes(10));
                    $battery = $device->battery_level;
                    $low = $battery !== null && $battery <= 20;
                    $state = $device->revoked_at ? 'revoked' : ($online ? 'on' : 'off');
                    $stateLabel = ['revoked' => 'Revocado', 'on' => 'En línea', 'off' => 'Sin conexión'][$state];

                    $gb = fn ($bytes) => $bytes === null ? null : number_format($bytes / 1073741824, 1).' GB';
                    $usage = function ($total, $free) {
                        return $total && $free !== null ? (int) round(($total - $free) * 100 / $total) : null;
                    };
                    $disk = $usage($metrics['storage_total_bytes'] ?? null, $metrics['storage_free_bytes'] ?? null);
                    $ram = $usage($metrics['memory_total_bytes'] ?? null, $metrics['memory_free_bytes'] ?? null);
                    $rssi = $metrics['wifi_rssi'] ?? null;
                    $signal = $rssi === null ? null : ($rssi >= -60 ? 'Buena' : ($rssi >= -75 ? 'Regular' : 'Débil'));
                    $hardware = trim(($device->manufacturer ?? '').' '.($device->model ?? ''));
                    $charging = $device->battery_charging ?? null;
                    $uptime = $metrics['uptime_seconds'] ?? null;
                    $enrolled = $device->enrolled_at ?? null;
                    $config = $configurations->firstWhere('id', $device->configuration_id);
                    $info = [
                        'Fabricante y modelo' => $hardware ?: null,
                        'Número de serie' => $device->serial_number ?? null,
                        'IMEI 1' => $device->imei ?? null,
                        'IMEI 2' => $device->imei2 ?? null,
                        'Android' => $device->android_version.(($device->sdk_version ?? 0) ? ' (SDK '.$device->sdk_version.')' : ''),
                        'Agente' => $device->agent_version,
                        'Configuración' => $config->name ?? 'Sin configuración',
                        'Volumen' => isset($device->volume_level) ? $device->volume_level.'%' : null,
                        'Brillo' => isset($device->brightness_level) ? $device->brightness_level.'%' : null,
                        'Almacenamiento libre' => isset($metrics['storage_free_bytes']) ? $gb($metrics['storage_free_bytes']).' de '.$gb($metrics['storage_total_bytes'] ?? null) : null,
                        'Memoria RAM libre' => isset($metrics['memory_free_bytes']) ? $gb($metrics['memory_free_bytes']).' de '.$gb($metrics['memory_total_bytes'] ?? null) : null,
                        'Uso de RAM' => $ram === null ? null : $ram.'%',
                        'Señal wifi' => $signal ? $signal.' ('.$rssi.' dBm)' : null,
                        'Velocidad wifi' => isset($metrics['wifi_link_mbps']) ? $metrics['wifi_link_mbps'].' Mbps' : null,
                        'Pantalla' => isset($metrics['screen_width'], $metrics['screen_height']) ? $metrics['screen_width'].' × '.$metrics['screen_height'] : null,
                        'Apps instaladas' => $metrics['installed_app_count'] ?? null,
                        'Encendido al reportar' => $uptime === null ? null : intdiv($uptime, 3600).' h '.intdiv($uptime % 3600, 60).' min',
                        'Modo kiosco' => isset($metrics['kiosk_active']) ? ($metrics['kiosk_active'] ? 'Activo' : 'Inactivo') : null,
                        'Última conexión' => $seen ? $seen->locale('es')->diffForHumans() : 'Nunca conectado',
                        'Carga' => $charging === null ? null : ($charging ? 'Cargando' : 'Sin cargar'),
                        'Device Owner' => ($metrics['device_owner'] ?? false) ? 'Sí' : 'No',
                        'Enrolado' => $enrolled ? \Illuminate\Support\Carbon::parse($enrolled)->format('d/m/Y H:i') : null,
                        'Error de restablecimiento' => $device->reset_error ?? null,
                    ];
                @endphp
                <tr>
                    <td>
                        <div class="dv-device">
                            <span class="dv-phone {{ $low ? 'low' : '' }}" aria-hidden="true"><i style="height:{{ $battery ?? 0 }}%"></i></span>
                            <div>
                                <div class="dv-name">{{ $device->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td data-label="IMEI o serie" class="dv-num">{{ $device->imei ?: (($device->serial_number ?? null) ?: 'Sin registrar') }}
                    </td>
                    <td data-label="Estado">
                        <div>
                            <span class="dv-pill {{ $state }}">{{ $stateLabel }}</span>
                        </div>
                    </td>
                    <td data-label="Batería" class="dv-num">
                        <div>
                            @if ($battery !== null)
                                <span class="{{ $low ? 'dv-warn' : '' }}">{{ $battery }}%</span>
                            @else
                                <span class="dv-muted">Sin dato</span>
                            @endif
                        </div>
                    </td>
                    <td data-label="Almacenamiento" class="dv-num">
                        <div>
                            @if ($disk !== null)
                                {{ $disk }}% usado
                            @else
                                <span class="dv-muted">Sin dato</span>
                            @endif
                        </div>
                    </td>
                    <td data-label="Red wifi">
                        <div>
                            {{ $signal ?? 'Sin dato' }}
                        </div>
                    </td>
                    <td class="dv-end">
                        <button type="button" class="btn btn-outline" onclick="document.getElementById('dv-{{ $device->id }}').showModal()">Administrar</button>

                        <dialog id="dv-{{ $device->id }}" class="dv-panel" aria-labelledby="dv-title-{{ $device->id }}" onclick="if(event.target===this)this.close()">
                            <div class="dv-head">
                                <div>
                                    <h2 id="dv-title-{{ $device->id }}">{{ $device->name }}</h2>
                                    <span class="dv-pill {{ $state }}">{{ $stateLabel }}</span>
                                    <div class="dv-muted">IMEI: {{ $device->imei ?? 'Sin registrar' }}</div>
                                </div>
                                <button type="button" class="btn btn-ghost" onclick="this.closest('dialog').close()">Cerrar</button>
                            </div>

                            <div class="dv-group">
                                <h3>Información del equipo</h3>
                                <dl class="dv-info">
                                    @foreach ($info as $label => $value)
                                        @if ($value !== null && $value !== '')
                                            <dt>{{ $label }}</dt><dd>{{ $value }}</dd>
                                        @endif
                                    @endforeach
                                </dl>
                            </div>

                            @if ($device->revoked_at)
                                <div class="dv-group dv-danger">Este dispositivo está revocado y ya no recibe comandos.</div>
                            @else
                                <div class="dv-group">
                                    <h3>General</h3>
                                    <form method="POST" action="{{ route('admin.devices.rename', $device->id) }}">
                                        @csrf @method('PUT')
                                        <input type="text" name="name" value="{{ $device->name }}" aria-label="Nombre" required>
                                        <button class="btn btn-outline">Guardar nombre</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.devices.configuration', $device->id) }}">
                                        @csrf @method('PUT')
                                        <select name="configuration_id" aria-label="Configuración">
                                            <option value="">Sin configuración</option>
                                            @foreach ($configurations->where('platform', $device->platform) as $configuration)
                                                <option value="{{ $configuration->id }}" @selected($configuration->id === $device->configuration_id)>{{ $configuration->name }}</option>
                                            @endforeach
                                        </select>
                                        <button class="btn btn-outline">Aplicar configuración</button>
                                    </form>
                                </div>

                                <div class="dv-group">
                                    <h3>Controles</h3>
                                    @unless ($device->configuration_id)
                                        @foreach (['set_volume' => 'Volumen', 'set_brightness' => 'Brillo'] as $type => $label)
                                            <form method="POST" action="{{ route('admin.devices.command', $device->id) }}">
                                                @csrf
                                                <input type="hidden" name="type" value="{{ $type }}">
                                                <input type="number" name="value" min="0" max="100" aria-label="{{ $label }}" placeholder="{{ $label }} 0 a 100" required>
                                                <button class="btn btn-outline">Cambiar {{ strtolower($label) }}</button>
                                            </form>
                                        @endforeach
                                    @endunless
                                    <form class="dv-full" method="POST" action="{{ route('admin.devices.command', $device->id) }}">
                                        @csrf
                                        <input type="hidden" name="type" value="agent_update">
                                        <button class="btn btn-outline">Actualizar agente</button>
                                    </form>
                                </div>
                            @endif

                            <div class="dv-group">
                                <details @if ($device->reset_status === 'pending') open @endif>
                                    <summary class="dv-danger">Zona de riesgo</summary>
                                    @unless ($device->revoked_at)
                                        @if ($device->reset_status === 'pending')
                                            <form class="dv-full" method="POST" action="{{ route('admin.devices.reset.cancel', $device->id) }}">
                                                @csrf
                                                <button class="btn btn-outline">Cancelar restablecimiento</button>
                                            </form>
                                        @elseif ($device->reset_status === 'dispatched')
                                            <p class="dv-muted">El restablecimiento ya se envió al equipo.</p>
                                        @else
                                            <form class="dv-full" method="POST" action="{{ route('admin.devices.reset', $device->id) }}"
                                                  onsubmit="return confirm('Se borrarán todos los datos del equipo. ¿Continuar?')">
                                                @csrf
                                                <button class="btn btn-outline dv-danger">Restablecer de fábrica</button>
                                            </form>
                                        @endif
                                        <form class="dv-full" method="POST" action="{{ route('admin.devices.revoke', $device->id) }}"
                                              onsubmit="return confirm('El equipo dejará de recibir comandos. ¿Revocar?')">
                                            @csrf
                                            <button class="btn btn-outline dv-danger">Revocar</button>
                                        </form>
                                    @endunless
                                    <form class="dv-full" method="POST" action="{{ route('admin.devices.destroy', $device->id) }}"
                                          onsubmit="return confirm('¿Eliminar este dispositivo del panel?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-ghost dv-danger">Eliminar del panel</button>
                                    </form>
                                </details>
                            </div>
                        </dialog>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="dv-empty">{{ $search ? 'Ningún dispositivo coincide con la búsqueda.' : 'Aún no hay dispositivos. Genera un QR de enrolamiento para agregar uno.' }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px">{{ $devices->links() }}</div>
</div>
@endsection