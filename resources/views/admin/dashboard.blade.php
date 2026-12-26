@extends('admin.layouts.admin')

@section('title', 'Panel de control')

@push('head')
    @vite('resources/js/dashboard.js')
@endpush

@push('styles')
<style>
/* ---------- Layout de rejillas ---------- */
.dash-grid { display: grid; gap: 16px; }
.dash-stats { grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); margin-bottom: 16px; }
.dash-cols { grid-template-columns: minmax(0, 2fr) minmax(0, 1fr); align-items: start; margin-bottom: 16px; }
@media (max-width: 1000px) { .dash-cols { grid-template-columns: minmax(0, 1fr); } }

.page-subtitle {
    margin: -6px 0 22px;
    padding-inline-start: 16px;
    font-size: 13px;
    color: var(--g4-ink-muted);
}

.stack { display: grid; gap: 16px; }
.muted { color: var(--g4-ink-muted); }

/* ---------- Tarjetas ---------- */
.card { overflow: hidden; }

.card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.card-title {
    margin: 0;
    font-size: 14.5px;
    font-weight: 650;
    letter-spacing: -0.005em;
    color: var(--g4-ink);
}

.btn-sm { padding: 5px 11px; font-size: 12.5px; border-radius: 8px; }
.card-header .btn-sm {
    background: transparent;
    border: 1px solid var(--g4-border);
    color: var(--g4-ink-muted);
}
.card-header .btn-sm:hover { border-color: var(--g4-accent); color: var(--g4-accent); background: var(--g4-accent-soft); }

.table-responsive { overflow-x: auto; }
.table td.wrap { overflow-wrap: anywhere; }
.table .empty-row td { padding: 28px 14px; text-align: center; color: var(--g4-ink-muted); }
.table tbody tr:last-child td { border-bottom: 0; }

/* ---------- Chips ---------- */
.chip {
    display: inline-block;
    padding: 2px 10px;
    border-radius: 999px;
    border: 1px solid var(--g4-border);
    background: transparent;
    color: var(--g4-ink-muted);
    font-size: 11.5px;
    font-weight: 600;
    white-space: nowrap;
}
.chip-strong {
    background: var(--g4-accent-soft);
    border-color: var(--g4-accent-line);
    color: var(--g4-accent);
}

/* ---------- Tarjetas de métricas ---------- */
.dash-stat {
    position: relative;
    padding: 16px 18px 16px;
}

.dash-stat::before {
    content: "";
    position: absolute;
    inset-inline-start: 0;
    top: 16px;
    bottom: 16px;
    width: 4px;
    border-radius: 0 4px 4px 0;
    background: var(--g4-accent);
}

.dash-stat-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.dash-stat-label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--g4-ink-muted);
}

.dash-ico {
    width: 34px;
    height: 34px;
    flex-shrink: 0;
    display: inline-grid;
    place-items: center;
    border-radius: var(--g4-radius);
    background: var(--g4-accent-soft);
    color: var(--g4-accent);
}

.dash-stat-value {
    margin-top: 8px;
    font-size: 28px;
    font-weight: 650;
    letter-spacing: -0.02em;
    font-variant-numeric: tabular-nums;
    line-height: 1.1;
    color: var(--g4-ink);
}

.dash-stat-value small { font-size: 14px; font-weight: 400; color: var(--g4-ink-muted); letter-spacing: 0; }
.dash-stat-sub { margin-top: 8px; font-size: 12.5px; color: var(--g4-ink-muted); }

.dash-dot {
    display: inline-block;
    width: 9px;
    height: 9px;
    border-radius: 50%;
    margin-inline-end: 7px;
    vertical-align: 2px;
    background: var(--g4-ink-muted);
}
.dash-dot.on { background: #2ecc71; box-shadow: 0 0 0 3px rgba(46, 204, 113, 0.2); }
.dash-dot.off { background: #e5533d; box-shadow: 0 0 0 3px rgba(229, 83, 61, 0.2); }
.dash-dot.warn { background: #e0a030; }

/* ---------- Gráfico de barras ---------- */
.dash-bars { display: flex; align-items: flex-end; gap: 6px; height: 170px; padding-top: 8px; overflow-x: auto; }
.dash-bar { flex: 1 0 22px; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; gap: 6px; height: 100%; min-width: 0; }
.dash-bar > i {
    display: block;
    width: 100%;
    max-width: 30px;
    min-height: 3px;
    height: var(--h);
    border-radius: 8px 8px 3px 3px;
    background: linear-gradient(180deg, var(--g4-accent), var(--g4-accent-hover));
    box-shadow: 0 4px 12px var(--g4-accent-soft);
    transition: filter 0.15s ease;
}
.dash-bar:hover > i { filter: brightness(1.1); }
.dash-bar.is-zero > i { background: var(--g4-border); box-shadow: none; }
.dash-bar b { font-size: 12px; font-weight: 650; font-variant-numeric: tabular-nums; color: var(--g4-ink); }
.dash-bar small { font-size: 10px; color: var(--g4-ink-muted); white-space: nowrap; }

/* ---------- Listas ---------- */
.dash-list { list-style: none; margin: 0; padding: 0; }
.dash-list > li {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 11px 0;
    border-top: 1px solid var(--g4-border);
    font-size: 13.5px;
}
.dash-list > li:first-child { border-top: 0; padding-top: 0; }
.dash-list > li:last-child { padding-bottom: 0; }
.dash-list .grow { min-width: 0; overflow-wrap: anywhere; }
.dash-list small { display: block; color: var(--g4-ink-muted); font-size: 12px; }

/* ---------- Atención ---------- */
.dash-attn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 12px;
    border-radius: var(--g4-radius);
    border: 1px solid var(--g4-border);
    background: transparent;
    margin-bottom: 8px;
    font-size: 13.5px;
}
.dash-attn:last-child { margin-bottom: 0; }
.dash-attn-count {
    min-width: 32px;
    height: 28px;
    padding: 0 9px;
    display: inline-grid;
    place-items: center;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 650;
    font-variant-numeric: tabular-nums;
}
.dash-attn.yellow { border-color: rgba(224, 160, 48, 0.35); background: rgba(224, 160, 48, 0.07); }
.dash-attn.red    { border-color: rgba(229, 83, 61, 0.35);  background: rgba(229, 83, 61, 0.07); }
.dash-attn.yellow .dash-attn-count { background: rgba(224, 160, 48, 0.18); color: #b97a0e; }
.dash-attn.red .dash-attn-count    { background: rgba(229, 83, 61, 0.16);  color: #c9402b; }
[data-theme='dark'] .dash-attn.yellow .dash-attn-count { color: #fbbf24; }
[data-theme='dark'] .dash-attn.red .dash-attn-count    { color: #fca5a5; }

.dash-ok {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px;
    border-radius: var(--g4-radius);
    background: var(--g4-accent-soft);
    color: var(--g4-accent);
    font-weight: 600;
    font-size: 13.5px;
}

.dash-quick { display: flex; flex-wrap: wrap; gap: 8px; }
.dash-quick .btn-sm { background: transparent; border: 1px solid var(--g4-border); color: var(--g4-ink); }
.dash-quick .btn-sm:hover { border-color: var(--g4-accent); color: var(--g4-accent); background: var(--g4-accent-soft); }
</style>
@endpush

@section('content')
@php
    use Illuminate\Support\Carbon;

    $link = function (string $name, string $fallback = '#') {
        foreach ([$name, 'admin.' . $name] as $r) {
            if (Route::has($r)) return route($r);
        }
        return $fallback;
    };
    $ago = fn ($v) => $v ? Carbon::parse($v)->diffForHumans() : 'Nunca';
    $n   = fn ($v) => number_format((int) $v);

    $svg = fn (string $inner) => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $inner . '</svg>';
    $icons = [
        'users'   => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>',
        'user-plus' => '<path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line>',
        'alert'   => '<path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line>',
        'user-off'=> '<path d="M16 21v-2a4 4 0 0 0-3-3.87"></path><path d="M8.5 11a4 4 0 0 1 0-8"></path><line x1="1" y1="1" x2="23" y2="23"></line><path d="M3 21v-2a4 4 0 0 1 4-4h2"></path>',
        'shield'  => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>',
        'card'    => '<rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line>',
        'activity'=> '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>',
        'wrench'  => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>',
    ];
@endphp

<div class="page-subtitle">
    Resumen del sistema · actualizado {{ now()->format('d/m/Y H:i') }}
</div>

{{-- ============ Tarjetas principales ============ --}}
<div class="dash-grid dash-stats">
    <div class="card dash-stat">
        <div class="dash-stat-head">
            <div class="dash-stat-label">Usuarios</div>
            <span class="dash-ico">{!! $svg($icons['users']) !!}</span>
        </div>
        <div class="dash-stat-value">{{ $n($counts['users'] ?? 0) }}</div>
        <div class="dash-stat-sub">{{ $n($counts['users_new'] ?? 0) }} nuevos en 7 días</div>
    </div>

    <div class="card dash-stat">
        <div class="dash-stat-head">
            <div class="dash-stat-label">Sin confirmar</div>
            <span class="dash-ico">{!! $svg($icons['user-plus']) !!}</span>
        </div>
        <div class="dash-stat-value">{{ $n($counts['users_unconfirmed'] ?? 0) }}</div>
        <div class="dash-stat-sub">Cuentas pendientes de confirmación</div>
    </div>

    <div class="card dash-stat">
        <div class="dash-stat-head">
            <div class="dash-stat-label">Inactivos</div>
            <span class="dash-ico">{!! $svg($icons['user-off']) !!}</span>
        </div>
        <div class="dash-stat-value">{{ $n($counts['users_inactive'] ?? 0) }}</div>
        <div class="dash-stat-sub">Cuentas desactivadas</div>
    </div>

    <div class="card dash-stat">
        <div class="dash-stat-head">
            <div class="dash-stat-label">2FA activo</div>
            <span class="dash-ico">{!! $svg($icons['shield']) !!}</span>
        </div>
        <div class="dash-stat-value">{{ $n($counts['two_factor'] ?? 0) }}</div>
        <div class="dash-stat-sub">Usuarios con doble factor</div>
    </div>

    @if(($counts['memberships'] ?? null) !== null)
    <div class="card dash-stat">
        <div class="dash-stat-head">
            <div class="dash-stat-label">Membresías activas</div>
            <span class="dash-ico">{!! $svg($icons['card']) !!}</span>
        </div>
        <div class="dash-stat-value">{{ $n($counts['memberships']) }}</div>
        <div class="dash-stat-sub">Planes vigentes</div>
    </div>
    @endif

    {{-- ============ NUEVA: Herramientas ============ --}}
    <div class="card dash-stat">
        <div class="dash-stat-head">
            <div class="dash-stat-label">Herramientas</div>
            <span class="dash-ico">{!! $svg($icons['wrench']) !!}</span>
        </div>
        <div class="dash-stat-value">{{ $n($counts['tools'] ?? 0) }}</div>
        <div class="dash-stat-sub">
            {{ $n($counts['tools_files'] ?? 0) }} archivos · {{ $n($counts['tools_links'] ?? 0) }} enlaces
        </div>
    </div>
</div>

{{-- ============ Gráfico de registros + Atención ============ --}}
<div class="dash-grid dash-cols">
    <div class="card">
        <div class="card-header"><h2 class="card-title">Registros de los últimos 14 días</h2></div>
        <div class="card-body">
            @php
                $signups = $signups ?? [];
                $maxDay  = max(1, collect($signups)->max('count') ?? 1);
            @endphp
            <div class="dash-bars" role="img" aria-label="Registros por día">
                @forelse($signups as $s)
                    @php
                        $count = (int) ($s['count'] ?? 0);
                        $label = $s['date'] instanceof \Illuminate\Support\Carbon
                            ? $s['date']->format('d/m')
                            : Carbon::parse($s['date'])->format('d/m');
                    @endphp
                    <div class="dash-bar {{ $count === 0 ? 'is-zero' : '' }}">
                        <b>{{ $count }}</b>
                        <i style="--h:{{ max(2, round($count / $maxDay * 100)) }}%"></i>
                        <small>{{ $label }}</small>
                    </div>
                @empty
                    <div class="muted">Sin registros en los últimos 14 días.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h2 class="card-title">Requiere atención</h2></div>
        <div class="card-body">
            @forelse($attention ?? [] as $a)
                <div class="dash-attn {{ $a['level'] ?? 'yellow' }}">
                    <span class="dash-attn-count">{{ $n($a['count'] ?? 0) }}</span>
                    <span>{{ $a['text'] ?? '' }}</span>
                </div>
            @empty
                <div class="dash-ok">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>
                    Todo en orden
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- ============ Fallos del doctor ============ --}}
@if(($doctorFailures ?? collect())->isNotEmpty())
<div class="card" style="margin-bottom:16px">
    <div class="card-header"><h2 class="card-title">Comprobaciones fallidas</h2></div>
    <div class="card-body">
        <ul class="dash-list">
            @foreach($doctorFailures as $f)
                <li>
                    <span class="grow">{{ $f['label'] ?? $f['name'] ?? 'Comprobación' }}
                        <small>{{ $f['message'] ?? '' }}</small>
                    </span>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endif

{{-- ============ Usuarios recientes + Actividad reciente ============ --}}
<div class="dash-grid dash-cols">
    @if(!empty($recentUsers))
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Usuarios recientes</h2>
            <a class="btn btn-sm" href="{{ $link('users.index') }}">Ver todos</a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Nombre</th><th>Email</th><th>Estado</th><th>Registro</th></tr></thead>
                <tbody>
                @forelse($recentUsers as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td class="wrap">{{ $u->email }}</td>
                        <td>
                            @if(method_exists($u, 'isConfirmed') ? !$u->isConfirmed() : (isset($u->confirmed) && !$u->confirmed))
                                <span class="chip">Sin confirmar</span>
                            @elseif(isset($u->active) && !$u->active)
                                <span class="chip">Inactivo</span>
                            @else
                                <span class="chip chip-strong">Activo</span>
                            @endif
                        </td>
                        <td>{{ $ago($u->created_at) }}</td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="4">Sin usuarios.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @if(!empty($recentActivity))
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Actividad reciente</h2>
            <a class="btn btn-sm" href="{{ $link('activity.index') }}">Ver todo</a>
        </div>
        <div class="card-body">
            <ul class="dash-list">
                @forelse($recentActivity as $a)
                    <li>
                        <span class="grow">{{ $a->description }}<small>{{ $a->causer?->name ?? 'Sistema' }}</small></span>
                        <span class="muted">{{ $ago($a->created_at) }}</span>
                    </li>
                @empty
                    <li class="muted">Sin actividad.</li>
                @endforelse
            </ul>
        </div>
    </div>
    @endif
</div>

{{-- ============ NUEVA: Herramientas recientes ============ --}}
@if(!empty($recentTools))
<div class="card" style="margin-bottom:16px">
    <div class="card-header">
        <h2 class="card-title">Herramientas recientes</h2>
        <a class="btn btn-sm" href="{{ $link('tools.index') }}">Ver todas</a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Nombre</th><th>Tipo</th><th>Ruta</th></tr></thead>
            <tbody>
            @forelse($recentTools as $t)
                <tr>
                    <td>{{ $t->name }}</td>
                    <td>
                        <span class="chip {{ $t->type === 'file' ? 'chip-strong' : '' }}">
                            {{ $t->type === 'file' ? 'Archivo' : 'Enlace' }}
                        </span>
                    </td>
                    <td class="wrap">{{ $t->path }}</td>
                </tr>
            @empty
                <tr class="empty-row"><td colspan="3">Sin herramientas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- ============ Acciones rápidas ============ --}}
@if(!empty($quickActions))
<div class="card">
    <div class="card-body">
        <div class="dash-quick">
            @foreach($quickActions as $qa)
                <a class="btn btn-sm" href="{{ $qa['url'] ?? $qa['href'] ?? '#' }}">{{ $qa['label'] ?? $qa['text'] ?? 'Acción' }}</a>
            @endforeach
        </div>
    </div>
</div>
@endif
@endsection