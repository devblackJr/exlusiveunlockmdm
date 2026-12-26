@extends('layouts.app')

@section('title', 'HWID logs')

@push('head')
<style>
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;margin-bottom:18px}
.stat{padding:16px 18px}
.stat small{display:block;color:var(--text-muted);font-size:var(--fs-small);font-weight:600;text-transform:uppercase;letter-spacing:.06em}
.stat b{display:block;margin-top:4px;font-size:24px;font-weight:600;letter-spacing:-.02em}
.filters{display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:12px;align-items:end}
.filters .field{margin:0}
.filters .actions{display:flex;gap:8px}
.table-wrap{overflow-x:auto}
.tbl{width:100%;border-collapse:collapse;font-size:var(--fs-body)}
.tbl th{padding:10px 16px;text-align:start;font-size:var(--fs-small);font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:.05em;background:var(--bg-surface-2);border-bottom:1px solid var(--border-color);white-space:nowrap}
.tbl td{padding:12px 16px;border-bottom:1px solid var(--border-color-light);vertical-align:middle}
.tbl tbody tr:hover{background:var(--primary-lt)}
.tbl tbody tr:last-child td{border-bottom:0}
.hwid{font-size:12.5px;word-break:break-all}
.arrow{color:var(--text-muted);padding:0 4px}
.empty{padding:48px 20px;text-align:center;color:var(--text-muted)}
.pager{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:14px 20px;border-top:1px solid var(--border-color-light)}
.pager .btn[aria-disabled="true"]{opacity:.5;pointer-events:none}
@media (max-width:991px){.filters{grid-template-columns:1fr 1fr}.filters .field:first-child{grid-column:1/-1}}
@media (max-width:560px){.filters{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="page-head">
  <div>
    <h1>Login logs</h1>
   
  </div>
</div>

{{-- Stats --}}
<div class="stats">
  <div class="card stat"><small>Total de cambios</small><b>{{ number_format($stats['total']) }}</b></div>

  <div class="card stat"><small>Últimas 24 h</small><b>{{ number_format($stats['last24']) }}</b></div>
</div>

{{-- Filtros --}}
<form method="GET" action="{{ route('user.lastlogin') }}" class="panel" style="margin-bottom:18px">
  <div class="panel-b">
    <div class="filters">
      <div class="field">
        <label class="lbl" for="q">Buscar</label>
        <input class="input" type="search" id="q" name="q" value="{{ $filters['q'] ?? '' }}"
               placeholder="{{ $isAdmin ? 'Usuario, email, HWID o IP' : 'HWID o IP' }}">
      </div>
      <div class="field">
        <label class="lbl" for="from">Desde</label>
        <input class="input" type="date" id="from" name="from" value="{{ $filters['from'] ?? '' }}">
      </div>
      <div class="field">
        <label class="lbl" for="to">Hasta</label>
        <input class="input" type="date" id="to" name="to" value="{{ $filters['to'] ?? '' }}">
      </div>
      <div class="actions">
        <button class="btn btn-primary" type="submit">Filtrar</button>
        @if(array_filter($filters))
          <a class="btn" href="{{ route('hwid-logs.index') }}">Limpiar</a>
        @endif
      </div>
    </div>
    @if($errors->any())
      <div class="err" style="margin-top:10px">{{ $errors->first() }}</div>
    @endif
  </div>
</form>

{{-- Tabla --}}
<div class="panel">
  <div class="panel-h">
    <h2>Registros</h2>
    <span class="chip">{{ number_format($logs->total()) }} resultado(s)</span>
  </div>

  @if($logs->count())
    <div class="table-wrap">
      <table class="tbl">
        <thead>
          <tr>
            <th>#</th>
            @if($isAdmin)<th>Usuario</th>@endif
            <th>HWID anterior → nuevo</th>
            <th>IP</th>
            <th>Fecha</th>
          </tr>
        </thead>
        <tbody>
          @foreach($logs as $log)
            <tr>
              <td class="muted">{{ $log->id }}</td>
              @if($isAdmin)
                <td>
                  @if($log->user)
                    <b>{{ $log->user->username ?: $log->user->name }}</b><br>
                    <span class="hint">{{ $log->user->email }}</span>
                  @else
                    <span class="muted">#{{ $log->user_id }} (eliminado)</span>
                  @endif
                </td>
              @endif
              <td>
                @if($log->old_hwid)
                  <code class="hwid t-muted">{{ $log->old_hwid }}</code>
                @else
                  <span class="tag t-muted">Sin HWID</span>
                @endif
                <span class="arrow">→</span>
                <code class="hwid">{{ $log->new_hwid }}</code>
              </td>
              <td><code>{{ $log->ip_address ?: '—' }}</code></td>
              <td title="{{ $log->created_at?->format('Y-m-d H:i:s') }} UTC">
                {{ $log->created_at?->format('d/m/Y H:i') ?? '—' }}
                <br><span class="hint">{{ $log->created_at?->diffForHumans() }}</span>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="pager">
      <span class="hint">Página {{ $logs->currentPage() }} de {{ $logs->lastPage() }}</span>
      <div style="display:flex;gap:8px">
        <a class="btn btn-sm" href="{{ $logs->previousPageUrl() ?? '#' }}" @if(!$logs->previousPageUrl()) aria-disabled="true" @endif>← Anterior</a>
        <a class="btn btn-sm" href="{{ $logs->nextPageUrl() ?? '#' }}" @if(!$logs->nextPageUrl()) aria-disabled="true" @endif>Siguiente →</a>
      </div>
    </div>
  @else
    <div class="empty">No hay registros{{ array_filter($filters) ? ' con esos filtros' : '' }}.</div>
  @endif
</div>
@endsection