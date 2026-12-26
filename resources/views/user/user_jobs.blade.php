@extends('layouts.app')

@section('title', 'User jobs')

@push('head')
<style>
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;margin-bottom:18px}
.stat{padding:16px 18px}
.stat small{display:block;color:var(--text-muted);font-size:var(--fs-small);font-weight:600;text-transform:uppercase;letter-spacing:.06em}
.stat b{display:block;margin-top:4px;font-size:24px;font-weight:600;letter-spacing:-.02em}
.filters{display:grid;grid-template-columns:2fr 1fr 1fr 1fr auto;gap:12px;align-items:end}
.filters .field{margin:0}
.filters .actions{display:flex;gap:8px}
select.input{padding-inline-end:28px}
.table-wrap{overflow-x:auto}
.tbl{width:100%;border-collapse:collapse;font-size:var(--fs-body)}
.tbl th{padding:10px 16px;text-align:start;font-size:var(--fs-small);font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:.05em;background:var(--bg-surface-2);border-bottom:1px solid var(--border-color);white-space:nowrap}
.tbl td{padding:12px 16px;border-bottom:1px solid var(--border-color-light);vertical-align:top}
.tbl tbody tr:hover{background:var(--primary-lt)}
.tbl tbody tr:last-child td{border-bottom:0}
.job-text{max-width:460px;font-size:13px;line-height:1.5}
.job-text summary{cursor:pointer;list-style:none;color:var(--text)}
.job-text summary::-webkit-details-marker{display:none}
.job-text summary span.more{color:var(--primary);font-weight:600;margin-inline-start:6px}
.job-text pre{margin:8px 0 0;padding:10px 12px;background:var(--bg-surface-2);border:1px solid var(--border-color-light);border-radius:var(--radius);white-space:pre-wrap;word-break:break-word;font:12.5px/1.5 ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;max-height:260px;overflow:auto}
.job-text details[open] summary .more{display:none}
.empty{padding:48px 20px;text-align:center;color:var(--text-muted)}
.pager{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:14px 20px;border-top:1px solid var(--border-color-light)}
.pager .btn[aria-disabled="true"]{opacity:.5;pointer-events:none}
@media (max-width:991px){.filters{grid-template-columns:1fr 1fr}.filters .field:first-child{grid-column:1/-1}}
@media (max-width:560px){.filters{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
@php
  $statusClass = function (?string $s) {
      return match (strtolower((string) $s)) {
          'completed', 'success', 'done'                 => 't-ok',
          'failed', 'error', 'cancelled', 'canceled'     => 't-bad',
          'pending', 'processing', 'running', 'queued'   => 't-warn',
          default                                        => 't-muted',
      };
  };
@endphp

<div class="page-head">
  <div>
    <h1>Operation history</h1>
    <p>{{ $isAdmin ? 'Trabajos realizados por todos los usuarios.' : 'Trabajos realizados con tu cuenta.' }}</p>
  </div>
</div>

{{-- Stats --}}
<div class="stats">
  <div class="card stat"><small>Total de trabajos</small><b>{{ number_format($stats['total']) }}</b></div>
  <div class="card stat"><small>Completados</small><b class="t-ok">{{ number_format($stats['completed']) }}</b></div>
  <div class="card stat"><small>Últimas 24 h</small><b>{{ number_format($stats['last24']) }}</b></div>
</div>

{{-- Filtros --}}
<form method="GET" action="{{ route('user.history') }}" class="panel" style="margin-bottom:18px">
  <div class="panel-b">
    <div class="filters">
      <div class="field">
        <label class="lbl" for="q">Buscar</label>
        <input class="input" type="search" id="q" name="q" value="{{ $filters['q'] ?? '' }}"
               placeholder="{{ $isAdmin ? 'Usuario, modelo, trabajo o IP' : 'Modelo, trabajo o IP' }}">
      </div>
      <div class="field">
        <label class="lbl" for="status">Estado</label>
        <select class="input" id="status" name="status">
          <option value="">Todos</option>
          @foreach($statuses as $st)
            <option value="{{ $st }}" @selected(($filters['status'] ?? '') === $st)>{{ ucfirst($st) }}</option>
          @endforeach
        </select>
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
          <a class="btn" href="{{ route('user-jobs.index') }}">Limpiar</a>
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
    <span class="chip">{{ number_format($jobs->total()) }} resultado(s)</span>
  </div>

  @if($jobs->count())
    <div class="table-wrap">
      <table class="tbl">
        <thead>
          <tr>
            <th>#</th>
            @if($isAdmin)<th>Usuario</th>@endif
            <th>Modelo</th>
            <th>Trabajo</th>
            <th>Estado</th>
            <th>IP</th>
            <th>Fecha</th>
          </tr>
        </thead>
        <tbody>
          @foreach($jobs as $job)
            @php($text = (string) $job->jobs)
            <tr>
              <td class="muted">{{ $job->id }}</td>
              @if($isAdmin)
                <td><b>{{ $job->username }}</b><br><span class="hint">ID {{ $job->user_id }}</span></td>
              @endif
              <td><b>{{ $job->model }}</b></td>
              <td>
                <div class="job-text">
                  @if(mb_strlen($text) > 90)
                    <details>
                      <summary>{{ \Illuminate\Support\Str::limit($text, 90) }}<span class="more">Ver todo</span></summary>
                      <pre>{{ $text }}</pre>
                    </details>
                  @else
                    {{ $text }}
                  @endif
                </div>
              </td>
              <td><span class="tag {{ $statusClass($job->status) }}">{{ ucfirst($job->status) }}</span></td>
              <td><code>{{ $job->ip_address ?: '—' }}</code></td>
              <td title="{{ $job->created_at?->format('Y-m-d H:i:s') }} UTC" style="white-space:nowrap">
                {{ $job->created_at?->format('d/m/Y H:i') ?? '—' }}
                <br><span class="hint">{{ $job->created_at?->diffForHumans() }}</span>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="pager">
      <span class="hint">Página {{ $jobs->currentPage() }} de {{ $jobs->lastPage() }}</span>
      <div style="display:flex;gap:8px">
        <a class="btn btn-sm" href="{{ $jobs->previousPageUrl() ?? '#' }}" @if(!$jobs->previousPageUrl()) aria-disabled="true" @endif>← Anterior</a>
        <a class="btn btn-sm" href="{{ $jobs->nextPageUrl() ?? '#' }}" @if(!$jobs->nextPageUrl()) aria-disabled="true" @endif>Siguiente →</a>
      </div>
    </div>
  @else
    <div class="empty">No hay registros{{ array_filter($filters) ? ' con esos filtros' : '' }}.</div>
  @endif
</div>
@endsection