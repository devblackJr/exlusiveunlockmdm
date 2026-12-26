@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
/* ── Encabezado ── */
.welcome{display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:12px 20px;margin-bottom:22px}
.welcome h1{overflow-wrap:anywhere}
.welcome p{margin:4px 0 0;color:var(--muted);max-width:60ch}
.welcome .tag{font-size:13px;padding:3px 12px}
.welcome .tag::before{content:"";width:7px;height:7px;border-radius:50%;background:currentColor;margin-inline-end:7px}

/* ── Tarjetas de resumen ── */
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:16px}
.stat{position:relative;display:flex;flex-direction:column;gap:2px;padding:18px 20px 18px}
.stat-top{display:flex;align-items:center;gap:10px;margin-bottom:10px}
.stat-ico{display:grid;place-items:center;width:32px;height:32px;border-radius:var(--radius);background:var(--primary-lt);color:var(--accent);flex:none}
.stat-ico svg{width:17px;height:17px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.stat-label{color:var(--muted);font-size:13px;font-weight:500}
.stat strong{display:block;font-size:26px;line-height:1.25;font-weight:600;letter-spacing:-.015em;font-variant-numeric:tabular-nums;overflow-wrap:anywhere}
.stat strong .unit{font-size:14px;font-weight:500;color:var(--muted);letter-spacing:0;margin-inline-start:4px}
.stat small{display:block;color:var(--muted);font-size:13px}
.stat .tag{font-size:14px;padding:3px 14px;margin-top:2px}
.stat .overdue{display:inline-flex;align-items:center;gap:6px;margin-top:8px;padding:2px 10px;border-radius:999px;font-size:12px;font-weight:600;
  color:var(--bad);background:color-mix(in srgb,var(--bad) 9%,transparent);border:1px solid color-mix(in srgb,var(--bad) 35%,transparent);align-self:flex-start}

/* Acento de estado en la tarjeta de licencia */
.stat.st-ok{border-inline-start:3px solid var(--ok)}
.stat.st-warn{border-inline-start:3px solid var(--warn)}
.stat.st-bad{border-inline-start:3px solid var(--bad)}

/* ── Uso de la licencia ── */
.usage{margin-top:16px;padding:20px}
.usage-head{display:flex;align-items:baseline;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:14px}
.usage-head h2{font-size:var(--fs-card)}
.usage-pct{font-size:22px;font-weight:600;font-variant-numeric:tabular-nums;letter-spacing:-.01em}
.usage-pct small{font-size:13px;font-weight:500;color:var(--muted);margin-inline-start:6px}
.bar{height:12px;border-radius:99px;background:var(--bg);overflow:hidden;border:1px solid var(--line)}
.bar i{display:block;height:100%;min-width:4px;background:var(--accent);border-radius:99px}
.bar.is-warn i{background:var(--warn)}
.bar.is-full i{background:var(--bad)}
.usage-foot{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:10px;color:var(--muted);font-size:13px}
.usage-foot b{color:var(--ink);font-weight:600}

@media (max-width:520px){
  .stat strong{font-size:23px}
  .usage-foot{flex-direction:column;gap:4px}
}
</style>
@endpush

@section('content')

@php($statusClass = ['active' => 't-ok', 'inactive' => 't-warn', 'expired' => 't-bad'][$license] ?? 't-warn')
@php($cardClass   = ['active' => 'st-ok', 'inactive' => 'st-warn', 'expired' => 'st-bad'][$license] ?? 'st-warn')

<div class="welcome">
  <div>
    <h1>Welcome, {{ $displayName }}</h1>
    <p>Here is the current state of your account.</p>
  </div>
  <span class="tag {{ $statusClass }}">License {{ $license }}</span>
</div>

<section class="stats" aria-label="Account summary">

  {{-- LICENSE STATUS --}}
  <div class="panel stat {{ $cardClass }}">
    <div class="stat-top">
      <span class="stat-ico" aria-hidden="true">
        <svg viewBox="0 0 24 24"><path d="M12 2 4 5v6c0 5 3.4 8.6 8 11 4.6-2.4 8-6 8-11V5z"/><path d="m9 12 2 2 4-4"/></svg>
      </span>
      <span class="stat-label">License status</span>
    </div>
    <div><span class="tag {{ $statusClass }}">{{ ucfirst($license) }}</span></div>
  </div>

  {{-- BALANCE --}}
  <div class="panel stat">
    <div class="stat-top">
      <span class="stat-ico" aria-hidden="true">
        <svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg>
      </span>
      <span class="stat-label">Balance</span>
    </div>
    <strong>{{ $balance }}<span class="unit">{{ $currency }}</span></strong>
    @if($overDue > 0)
      <span class="overdue">Overdue: {{ number_format($overDue, 2) }} {{ $currency }}</span>
    @endif
  </div>

  {{-- PURCHASED --}}
  <div class="panel stat">
    <div class="stat-top">
      <span class="stat-ico" aria-hidden="true">
        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 2v4M16 2v4"/></svg>
      </span>
      <span class="stat-label">Purchased</span>
    </div>
    <strong>{{ $purchase ? $purchase->format('M d, Y') : '—' }}</strong>
    <small>{{ $purchase ? $purchase->format('H:i') : 'No purchase yet' }}</small>
  </div>

  {{-- EXPIRES / EXPIRED --}}
  <div class="panel stat">
    <div class="stat-top">
      <span class="stat-ico" aria-hidden="true">
        <svg viewBox="0 0 24 24"><path d="M6 2h12M6 22h12M7 2v4a5 5 0 0 0 2 4l3 2-3 2a5 5 0 0 0-2 4v4M17 2v4a5 5 0 0 1-2 4l-3 2 3 2a5 5 0 0 1 2 4v4"/></svg>
      </span>
      <span class="stat-label">{{ $license === 'expired' ? 'Expired' : 'Expires' }}</span>
    </div>
    <strong>{{ $expires ? $expires->format('M d, Y') : '—' }}</strong>
    <small>
      @if(!$expires)
        No expiration date
      @elseif($expires->isPast())
        Expired {{ $expires->diffForHumans() }}
      @else
        {{ $timeRemaining }} remaining
      @endif
    </small>
  </div>

  {{-- TIME USED --}}
  <div class="panel stat">
    <div class="stat-top">
      <span class="stat-ico" aria-hidden="true">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
      </span>
      <span class="stat-label">Time used</span>
    </div>
    <strong>{{ $timeUsed }}</strong>
    <small>{{ $purchase ? 'Since ' . $purchase->format('M d, Y') : 'License not started' }}</small>
  </div>

</section>

@if($purchase && $expires)
@php($pct = max(0, min(100, (int) round($progress))))
@php($barState = $pct >= 100 ? 'is-full' : ($pct >= 80 ? 'is-warn' : ''))
<section class="panel usage" aria-labelledby="usage-title">
  <div class="usage-head">
    <h2 id="usage-title">License usage</h2>
    <span class="usage-pct">{{ $pct }}%<small>used</small></span>
  </div>

  <div class="bar {{ $barState }}" role="progressbar" aria-labelledby="usage-title"
       aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $pct }}">
    <i style="width: {{ $pct }}%"></i>
  </div>

  <div class="usage-foot">
    <span>Started <b>{{ $purchase->format('M d, Y') }}</b></span>
    <span>
      @if($expires->isPast())
        Ended <b>{{ $expires->format('M d, Y') }}</b>
      @else
        Ends <b>{{ $expires->format('M d, Y') }}</b> · {{ $timeRemaining }} left
      @endif
    </span>
  </div>
</section>
@endif

@endsection