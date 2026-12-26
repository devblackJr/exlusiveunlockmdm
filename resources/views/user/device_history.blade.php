@extends('layouts.app')

@section('title', 'Device History')

@push('head')
<style>
.dv-fleet{margin-bottom:16px;padding:8px}
.dv-tabs{display:grid;grid-template-columns:repeat(4,1fr);gap:4px}
.dv-tab{padding:14px 16px;border:0;border-radius:var(--radius-lg);background:none;color:var(--text);text-align:start;font:inherit;cursor:pointer}
.dv-tab:hover{background:var(--bg-surface-2)}
.dv-tab span{display:flex;align-items:center;gap:8px;color:var(--text-muted);font-size:var(--fs-small)}
.dv-tab b{display:block;font-size:2rem;line-height:1.3;font-variant-numeric:tabular-nums}
.dv-tab i,.dv-status i{width:7px;height:7px;border-radius:50%;background:currentColor;flex:none}
.dv-tab[aria-pressed="true"]{background:var(--primary-lt);box-shadow:inset 0 0 0 1px var(--primary)}
.dv-tab:focus-visible,.dv-more:focus-visible,.dv-x:focus-visible{outline:2px solid var(--primary);outline-offset:2px}
.dv-meter{display:flex;gap:2px;height:8px;margin:8px 10px 6px;border-radius:99px;overflow:hidden;background:var(--border-color)}
.dv-meter span{background:currentColor}
.dv-bar-top{display:flex;gap:12px;flex-wrap:wrap;justify-content:space-between;align-items:center;padding:16px 18px;border-bottom:1px solid var(--border-color-light)}
.dv-bar-top .input{max-width:360px;width:100%}
.dv-scroll{overflow-x:auto}
.dv{width:100%;border-collapse:collapse}
.dv th,.dv td{padding:6px 14px;text-align:start;white-space:nowrap;border-bottom:1px solid var(--border-color-light)}
.dv th{font-size:var(--fs-small);color:var(--text-muted);font-weight:500}
.dv tbody tr:hover{background:var(--bg-surface-2)}
.dv small{display:block;font-size:var(--fs-small);color:var(--text-muted)}
.dv-name{display:flex;align-items:center;gap:12px}
.dv-icon{display:grid;place-items:center;width:30px;height:30px;border-radius:var(--radius-lg);background:color-mix(in srgb,currentColor 12%,transparent);flex:none}
.dv-status{display:inline-flex;align-items:center;gap:8px;padding:3px 10px;border-radius:99px;font-size:var(--fs-small);font-weight:600;background:color-mix(in srgb,currentColor 12%,transparent)}
.dv-bat{display:inline-flex;align-items:center;gap:8px;font-variant-numeric:tabular-nums}
.dv-cell{width:30px;height:14px;padding:2px;border:1px solid var(--text-muted);border-radius:4px}
.dv-cell i{display:block;height:100%;border-radius:1px;background:currentColor}
.dv .dv-last{text-align:end}
.dv-more{min-width:40px;border-radius:99px;font-size:1.2rem;line-height:1}
.dv-empty{padding:48px 20px;text-align:center}
.dv-menu{position:fixed;margin:0;min-width:250px;max-height:calc(100vh - 16px);overflow-y:auto;padding:6px;background:var(--bg-surface);color:var(--text);border:1px solid var(--border-color);border-radius:var(--radius-lg);box-shadow:0 8px 24px rgba(15,22,35,.18);text-align:start}
.dv-menu .menu-item{display:block;width:100%;text-align:start;padding:8px 10px;border-radius:6px}
.dv-menu .menu-item:disabled{opacity:.5;cursor:not-allowed}
.dv-menu .is-danger{color:var(--bad)}
.dv-group{margin-top:6px;padding:8px 10px 2px;border-top:1px solid var(--border-color-light);font-size:var(--fs-small);color:var(--text-muted)}
.dv-dialog{margin:0 0 0 auto;width:min(600px,100vw);max-width:100vw;height:100dvh;max-height:100dvh;padding:0;border:0;border-inline-start:1px solid var(--border-color);background:var(--bg-surface);color:var(--text);white-space:normal;text-align:start;overflow:auto}
.dv-dialog::backdrop{background:rgba(15,22,35,.55);backdrop-filter:blur(3px)}
.dv-dh{display:flex;align-items:center;gap:14px;padding:18px 20px;background:var(--bg-surface-2);border-bottom:1px solid var(--border-color-light);position:sticky;top:0;z-index:1}
.dv-dh h2{margin:0;font-size:1.15rem;overflow-wrap:anywhere}
.dv-dh form{margin:0 0 0 auto}
.dv-x{width:34px;height:34px;border:0;border-radius:50%;background:none;color:var(--text-muted);font-size:1.4rem;cursor:pointer}
.dv-db{padding:20px}
.dv-gauges{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
.dv-gauge{padding:12px;background:var(--bg-surface-2);border-radius:var(--radius-lg)}
.dv-gauge b{display:block;font-size:1.35rem}
.dv-track{display:block;height:5px;margin-top:6px;border-radius:99px;background:var(--border-color);overflow:hidden}
.dv-track i{display:block;height:100%;background:var(--primary)}
.dv-db h3{margin:24px 0 8px;font-size:1rem}
.dv-db dl{margin:0;padding:2px 14px;border:1px solid var(--border-color-light);border-radius:var(--radius-lg)}
.dv-db dl div{display:flex;justify-content:space-between;gap:16px;padding:9px 0;border-bottom:1px solid var(--border-color-light)}
.dv-db dl div:last-child{border:0}
.dv-db dt{color:var(--text-muted)}
.dv-db dd{margin:0;text-align:end;font-weight:500;overflow-wrap:anywhere}
.dv-alert{margin:0 0 16px;padding:12px 14px;border:1px solid var(--bad);border-radius:var(--radius-lg);color:var(--bad)}
.dv-form label{display:block;margin-top:12px;font-size:var(--fs-small);color:var(--text-muted)}
.dv-form .input,.dv-form textarea{width:100%;margin-top:4px}
.dv-form textarea{min-height:80px;font-family:monospace;font-size:.85rem}
.dv-form .row{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.dv-form h3{padding-top:20px;border-top:1px solid var(--border-color-light)}
.dv-form h3:first-of-type{margin-top:0;padding-top:0;border:0}
.dv-form label.check{display:flex;justify-content:space-between;align-items:center;gap:16px;margin:0;padding:9px 0;color:var(--text);font-size:inherit;cursor:pointer}
.dv-form .check input{appearance:none;position:relative;flex:none;width:38px;height:22px;margin:0;border-radius:99px;background:var(--border-color);cursor:pointer}
.dv-form .check input::after{content:"";position:absolute;top:3px;left:3px;width:16px;height:16px;border-radius:50%;background:#fff;box-shadow:0 1px 3px rgba(0,0,0,.3);transition:transform .15s}
.dv-form .check input:checked{background:var(--primary)}
.dv-form .check input:checked::after{transform:translateX(16px)}
.dv-form .check input:focus-visible{outline:2px solid var(--primary);outline-offset:2px}
.dv-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:20px}
.dv-actions .btn:disabled{opacity:.5;cursor:not-allowed}
.dv-form .dv-actions{position:sticky;bottom:0;margin:20px -20px -20px;padding:14px 20px calc(14px + env(safe-area-inset-bottom,0px));background:var(--bg-surface);border-top:1px solid var(--border-color-light)}
.dv-confirm{margin:auto;width:min(420px,94vw);height:fit-content;padding:22px;border:1px solid var(--border-color);border-radius:var(--radius-lg)}
.dv-confirm h2{margin:0 0 8px;font-size:1.15rem}
.dv-confirm .input{width:100%;margin-top:6px}
.dv-confirm label{display:block;margin-top:14px}
.dv-confirm .is-danger-btn{background:var(--bad);border-color:var(--bad);color:#fff}
.dv-error{margin:12px 0 0;color:var(--bad)}
.dv-toast{position:fixed;right:16px;bottom:calc(16px + env(safe-area-inset-bottom,0px));z-index:50;max-width:min(360px,90vw);padding:12px 16px;background:var(--bg-surface);border:1px solid var(--border-color);border-radius:var(--radius-lg);box-shadow:0 8px 24px rgba(15,22,35,.2)}
@media (max-width:700px){
  .dv-tabs{grid-template-columns:repeat(2,1fr)}
  .dv thead{display:none}
  .dv,.dv tbody,.dv tr,.dv td{display:block}
  .dv tr{padding:4px 0;border-bottom:1px solid var(--border-color)}
  .dv tr[hidden]{display:none}
  .dv td{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:3px 14px;border:0;white-space:normal;text-align:end}
  .dv td::before{content:attr(data-label);color:var(--text-muted);font-size:var(--fs-small)}
  .dv td:first-child{text-align:start}
  .dv td:first-child::before{display:none}
  .dv-form .row{grid-template-columns:1fr}
}
@media (prefers-reduced-motion:reduce){.dv-form .check input::after{transition:none}}
</style>
@endpush

@section('content')
<div class="page-head">
  <div>
    <h1>My devices</h1>
    <p>Devices linked to your account.</p>
  </div>
  <a class="btn btn-primary" href="{{ route('user.enrollment') }}">Enroll a device</a>
</div>

@if($devices->isEmpty())
  <div class="panel dv-empty">
    <h2>No devices yet</h2>
    <p class="muted">Generate a QR code in Enrollment and scan it with your device.</p>
    <a class="btn btn-primary" href="{{ route('user.enrollment') }}">Enroll your first device</a>
  </div>
@else
  @php
    $isOnline = fn ($d) => ! $d->revoked_at && $d->last_seen_at
        && \Illuminate\Support\Carbon::parse($d->last_seen_at)->gt(now()->subMinutes(7));
    $total = $devices->count();
    $onlineCount = $devices->filter($isOnline)->count();
    $revokedCount = $devices->whereNotNull('revoked_at')->count();
    $tones = ['online' => 't-ok', 'offline' => 't-muted', 'revoked' => 't-bad'];
    $counts = ['online' => $onlineCount, 'offline' => $total - $onlineCount - $revokedCount, 'revoked' => $revokedCount];

    // Pon false si command() de tu backend no acepta Lock, Reboot, Kiosk ni Wipe
    $remoteCommands = false;
  @endphp

  <div class="panel dv-fleet">
    <div class="dv-tabs" role="group" aria-label="Filter by status">
      <button type="button" class="dv-tab" data-filter="all" aria-pressed="true"><span>All devices</span><b>{{ $total }}</b></button>
      @foreach($counts as $key => $count)
        <button type="button" class="dv-tab" data-filter="{{ $key }}" aria-pressed="false">
          <span><i class="{{ $tones[$key] }}"></i>{{ ucfirst($key) }}</span><b>{{ $count }}</b>
        </button>
      @endforeach
    </div>
    <div class="dv-meter" aria-hidden="true">
      @foreach($counts as $key => $count)
        @if($count) <span class="{{ $tones[$key] }}" style="flex:{{ $count }}"></span> @endif
      @endforeach
    </div>
  </div>

  <div class="panel">
    <div class="dv-bar-top">
      <label class="visually-hidden" for="dv-search">Search devices</label>
      <input class="input" id="dv-search" type="search" placeholder="Search by name, model, serial or IMEI">
      <select class="input" id="dv-group" aria-label="Group" style="width:auto"><option value="">All groups</option><option value="none">No group</option></select>
      <select class="input" id="dv-platform" aria-label="Platform" style="width:auto"><option value="">All platforms</option><option value="android">Android</option></select>
      <select class="input" id="dv-sync" aria-label="Sync or battery" style="width:auto"><option value="">All sync states</option><option value="synchronized">Synced</option><option value="pending">Pending sync</option><option value="not_synchronized">Out of sync</option><option value="low">Low battery (≤ 20%)</option></select>
      <button type="button" class="btn" onclick="location.reload()">Refresh</button>
      <span class="hint" id="dv-count" aria-live="polite">{{ $total }} of {{ $total }} shown</span>
    </div>

    <div class="dv-scroll">
      <table class="dv">
        <thead>
          <tr>
            <th>Device</th><th>Serial / IMEI</th><th>Android</th><th>Enroll type</th><th>Status</th><th>Command status</th><th class="dv-last"><span class="visually-hidden">Actions</span></th>
          </tr>
        </thead>
        <tbody id="dv-rows">
          @foreach($devices as $device)
            @php
              $seen = $device->last_seen_at ? \Illuminate\Support\Carbon::parse($device->last_seen_at) : null;
              $state = $device->revoked_at ? 'revoked' : ($isOnline($device) ? 'online' : 'offline');
              $bat = $device->battery_level;
              $config = $configs[$device->configuration_id] ?? null;
              $imei = $imeis[$device->id] ?? null;
              $url = fn ($action) => route('user.devices.action', [$device->id, $action]);
              $policy = $device->policy;
              $canEditPolicy = $device->configuration_id === null;
              $lastCommand = $device->commands->first(); // ya viene ordenado del controlador
              $commandTones = ['applied' => 't-ok', 'completed' => 't-ok', 'failed' => 't-bad', 'pending' => 't-warn', 'dispatched' => 't-warn'];
            @endphp
            <tr data-id="{{ $device->id }}" data-bat="{{ $bat }}" data-state="{{ $state }}" data-search="{{ mb_strtolower(implode(' ', [$device->name, $device->manufacturer, $device->model, $device->serial_number, $imei, $config])) }}">
              <td data-label="Device">
                <div class="dv-name">
                  <span class="dv-icon {{ $tones[$state] }}"><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-device"></use></svg></span>
                  <b>{{ $device->name }}</b>
                </div>
              </td>
              <td data-label="Serial / IMEI" class="mono">{{ $device->serial_number ?: ($device->imei ?: '—') }}</td>
              <td data-label="Android">{{ $device->android_version ?: '—' }}</td>
              <td data-label="Enroll type">{{ data_get($device->metrics, 'device_owner') ? 'Device owner' : 'Standard' }}</td>
              <td data-label="Status"><span class="dv-status {{ $tones[$state] }}"><i></i>{{ ucfirst($state) }}</span></td>
              <td data-label="Command status">
                @if($lastCommand)
                  <span class="dv-status {{ $commandTones[$lastCommand->status] ?? 't-muted' }}" title="{{ $lastCommand->type }}"><i></i>{{ ucfirst($lastCommand->status) }}</span>
                @else
                  <span class="muted">—</span>
                @endif
              </td>
              <td data-label="Actions" class="dv-last">
                <button type="button" class="btn btn-sm dv-open dv-more" popovertarget="menu-{{ $device->id }}" aria-label="Actions for {{ $device->name }}">⋯</button>
                <div class="dv-menu" id="menu-{{ $device->id }}" popover>
                  <button type="button" class="menu-item" data-details="info-{{ $device->id }}">View details</button>
                  @if($imei)<button type="button" class="menu-item" data-copy="{{ $imei }}">Copy IMEI</button>@endif
                  @if($canEditPolicy)
                    <button type="button" class="menu-item" data-details="policy-{{ $device->id }}">Edit policy</button>
                  @else
                    <button type="button" class="menu-item" disabled title="Detach the configuration to edit policy directly">Edit policy (detach config)</button>
                  @endif
                  <button type="button" class="menu-item" data-url="{{ $url('update') }}" data-ask="Send an agent update to this device?" @disabled($device->revoked_at)>Update agent</button>
                  @if($canEditPolicy)
                    <button type="button" class="menu-item" data-command="set_volume" data-device="{{ $device->id }}" data-value="{{ $device->volume_level ?? 50 }}" @disabled($device->revoked_at)>Set volume</button>
                    <button type="button" class="menu-item" data-command="set_brightness" data-device="{{ $device->id }}" data-value="{{ $device->brightness_level ?? 50 }}" @disabled($device->revoked_at)>Set brightness</button>
                  @endif
                  @if($remoteCommands)
                    @foreach([
                      'Remote control' => ['LOCK' => 'Lock device', 'UNLOCK' => 'Unlock device', 'REBOOT' => 'Reboot', 'PUSH_RULES' => 'Push rules'],
                      'Kiosk' => ['ENABLE_KIOSK' => 'Enable kiosk', 'DISABLE_KIOSK' => 'Disable kiosk'],
                    ] as $title => $commands)
                      <div class="dv-group">{{ $title }}</div>
                      @foreach($commands as $command => $text)
                        <button type="button" class="menu-item" data-command="{{ $command }}" data-device="{{ $device->id }}" data-ask="Send “{{ $text }}” to this device?" @disabled($device->revoked_at)>{{ $text }}</button>
                      @endforeach
                    @endforeach
                  @endif
                  <div class="dv-group">Danger zone</div>
                  @if($device->reset_status === 'pending')
                    <button type="button" class="menu-item" data-url="{{ $url('cancel-reset') }}" data-ask="Cancel the pending reset?">Cancel reset</button>
                  @else
                    <button type="button" class="menu-item is-danger" data-url="{{ $url('reset') }}" data-word="RESET" @disabled($device->revoked_at || $device->reset_status === 'dispatched')>Factory reset</button>
                  @endif
                  @if($remoteCommands)
                    <button type="button" class="menu-item is-danger" data-command="WIPE" data-device="{{ $device->id }}" data-word="WIPE" @disabled($device->revoked_at)>Wipe</button>
                  @endif
                  <button type="button" class="menu-item is-danger" data-url="{{ $url('revoke') }}" data-ask="Revoke this device? It will stop accepting commands." @disabled($device->revoked_at)>Revoke</button>
                  <button type="button" class="menu-item is-danger" data-url="{{ $url('delete') }}" data-word="DELETE">Delete</button>
                </div>

                <dialog class="dv-dialog" id="info-{{ $device->id }}" aria-labelledby="title-{{ $device->id }}">
                  <header class="dv-dh">
                    <span class="dv-icon {{ $tones[$state] }}"><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-device"></use></svg></span>
                    <div>
                      <h2 id="title-{{ $device->id }}">{{ $device->name }}</h2>
                      <span class="dv-status {{ $tones[$state] }}"><i></i>{{ ucfirst($state) }}</span>
                      <small>{{ $seen ? 'Seen '.$seen->diffForHumans() : 'Never seen' }}</small>
                    </div>
                    <form method="dialog"><button class="dv-x" aria-label="Close">×</button></form>
                  </header>
                  <div class="dv-db">
                    @if($device->reset_error)<p class="dv-alert"><b>Reset error:</b> {{ $device->reset_error }}</p>@endif
                    <div class="dv-gauges">
                      @foreach(['Battery' => $bat, 'Volume' => $device->volume_level, 'Brightness' => $device->brightness_level] as $label => $level)
                        <div class="dv-gauge">
                          <small>{{ $label }}</small>
                          <b>{{ $level !== null ? $level.'%' : '—' }}</b>
                          <span class="dv-track" aria-hidden="true"><i style="width:{{ max(0, min(100, (int) $level)) }}%"></i></span>
                        </div>
                      @endforeach
                    </div>
                    @php
                      $groups = [
                        'Hardware' => ['Manufacturer' => $device->manufacturer, 'Model' => $device->model, 'Serial number' => $device->serial_number, 'IMEI' => $imei, 'Charging' => $device->battery_charging ? 'Yes' : 'No'],
                        'Software' => ['Android / SDK' => implode(' / ', array_filter([$device->android_version, $device->sdk_version])), 'Agent version' => $device->agent_version],
                        'Management' => [
                          'Configuration' => $config,
                          'Enrolled' => $device->enrolled_at ? \Illuminate\Support\Carbon::parse($device->enrolled_at)->toDayDateTimeString() : null,
                          'Reset status' => $device->reset_status,
                        ],
                      ];
                      if ($policy) {
                        $groups['Policy summary'] = [
                          'Kiosk' => ($policy->kiosk_enabled ? 'Enabled' : 'Disabled').' ('.$policy->kiosk_type.')',
                          'Whitelist mode' => $policy->whitelist_mode ? 'Yes' : 'No',
                          'Blocked apps' => count($policy->blocked_apps ?? []),
                          'Disabled apps' => count($policy->disabled_apps ?? []),
                          'Blocked sites' => count($policy->blocked_sites ?? []),
                          'VPN' => $policy->vpn_enabled ? 'Enabled' : 'Disabled',
                          'DNS' => ($policy->dns_primary ?? '—').' / '.($policy->dns_secondary ?? '—'),
                          'Curfew' => $policy->curfew_enabled ? $policy->curfew_time : 'Disabled',
                          'Block settings' => $policy->block_settings_access ? 'Yes' : 'No',
                        ];
                      }
                    @endphp
                    @foreach($groups as $group => $fields)
                      <h3>{{ $group }}</h3>
                      <dl>
                        @foreach($fields as $label => $value)
                          <div><dt>{{ $label }}</dt><dd>{{ filled($value) ? $value : '—' }}</dd></div>
                        @endforeach
                      </dl>
                    @endforeach
                    <div class="dv-extra" data-id="{{ $device->id }}" aria-live="polite"></div>
                  </div>
                </dialog>

                @if($canEditPolicy)
                <dialog class="dv-dialog" id="policy-{{ $device->id }}" aria-labelledby="ptitle-{{ $device->id }}">
                  <header class="dv-dh">
                    <div>
                      <h2 id="ptitle-{{ $device->id }}">Edit policy: {{ $device->name }}</h2>
                      <small>Changes apply on next heartbeat.</small>
                    </div>
                    <form method="dialog"><button class="dv-x" aria-label="Close">×</button></form>
                  </header>
                  <form class="dv-db dv-form" data-device="{{ $device->id }}">
                    <h3>Kiosk</h3>
                    <label class="check">Kiosk enabled <input type="checkbox" name="kiosk_enabled" value="1" @checked($policy?->kiosk_enabled)></label>
                    <div class="row">
                      @foreach([
                        'kiosk_type' => ['Kiosk type', ['web','web_single','web_open','app','launcher']],
                        'orientation' => ['Orientation', ['auto','portrait','landscape']],
                      ] as $field => [$label, $options])
                        <label>{{ $label }}
                          <select name="{{ $field }}" class="input">
                            @foreach($options as $option)
                              <option value="{{ $option }}" @selected(($policy?->{$field} ?? $options[0]) === $option)>{{ $option }}</option>
                            @endforeach
                          </select>
                        </label>
                      @endforeach
                    </div>
                    <label>URL (web kiosk) <input type="url" name="url" class="input" value="{{ $policy?->url }}" placeholder="https://"></label>
                    <label>Allowed origins (one per line) <textarea name="allowed_origins" class="input">{{ implode("\n", $policy?->allowed_origins ?? []) }}</textarea></label>
                    <label>Allowed apps (one package per line) <textarea name="allowed_apps" class="input">{{ implode("\n", $policy?->allowed_apps ?? []) }}</textarea></label>
                    <label class="check">Keep screen on <input type="checkbox" name="keep_screen_on" value="1" @checked($policy?->keep_screen_on ?? true)></label>

                    <h3>App control</h3>
                    <label>Blocked apps (one package per line) <textarea name="blocked_apps" class="input">{{ implode("\n", $policy?->blocked_apps ?? []) }}</textarea></label>
                    <label>Disabled apps (one package per line) <textarea name="disabled_apps" class="input">{{ implode("\n", $policy?->disabled_apps ?? []) }}</textarea></label>
                    <label class="check">Whitelist mode (only allow allowed apps) <input type="checkbox" name="whitelist_mode" value="1" @checked($policy?->whitelist_mode)></label>
                    <label class="check">Block app installs <input type="checkbox" name="disable_installs" value="1" @checked($policy?->disable_installs ?? true)></label>

                    <h3>Sites, VPN and DNS</h3>
                    <label>Blocked sites (one domain per line) <textarea name="blocked_sites" class="input">{{ implode("\n", $policy?->blocked_sites ?? []) }}</textarea></label>
                    <label class="check">VPN enabled <input type="checkbox" name="vpn_enabled" value="1" @checked($policy?->vpn_enabled)></label>
                    <div class="row">
                      <label>DNS primary <input name="dns_primary" class="input" value="{{ $policy?->dns_primary ?? '1.1.1.1' }}"></label>
                      <label>DNS secondary <input name="dns_secondary" class="input" value="{{ $policy?->dns_secondary ?? '1.0.0.1' }}"></label>
                    </div>

                    <h3>Admin controls</h3>
                    @foreach([
                      'lock_settings' => 'Lock settings',
                      'disable_status_bar' => 'Disable status bar',
                      'disable_screenshot' => 'Disable screenshots',
                      'disable_camera' => 'Disable camera',
                      'disable_usb' => 'Disable USB',
                      'block_settings_access' => 'Block settings access',
                    ] as $field => $label)
                      <label class="check">{{ $label }} <input type="checkbox" name="{{ $field }}" value="1" @checked($policy?->{$field})></label>
                    @endforeach

                    <h3>Curfew</h3>
                    <label class="check">Enable curfew <input type="checkbox" name="curfew_enabled" value="1" @checked($policy?->curfew_enabled)></label>
                    <label>Curfew time <input type="time" name="curfew_time" class="input" value="{{ substr($policy?->curfew_time ?? '22:00', 0, 5) }}"></label>

                    <h3>Protection</h3>
                    @foreach([
                      'uninstall_protection_enabled' => 'Uninstall protection',
                      'tamper_lockdown' => 'Lockdown on tamper',
                      'block_self_uninstall' => 'Block self-uninstall',
                    ] as $field => $label)
                      <label class="check">{{ $label }} <input type="checkbox" name="{{ $field }}" value="1" @checked($policy?->{$field} ?? true)></label>
                    @endforeach
                    <label>MDM package name <input name="mdm_package_name" class="input" value="{{ $policy?->mdm_package_name ?? 'com.mdm.agent' }}"></label>
                    <label>Blocked activities (one class per line) <textarea name="blocked_activities" class="input">{{ implode("\n", $policy?->blocked_activities ?? []) }}</textarea></label>

                    <h3>Sync and defaults</h3>
                    <label>Sync interval (minutes) <input type="number" name="sync_interval_minutes" class="input" min="1" max="1440" value="{{ $policy?->sync_interval_minutes ?? 5 }}"></label>
                    <div class="row">
                      <label>Default volume % <input type="number" name="default_volume" class="input" min="0" max="100" value="{{ $policy?->default_volume }}"></label>
                      <label>Default brightness % <input type="number" name="default_brightness" class="input" min="0" max="100" value="{{ $policy?->default_brightness }}"></label>
                    </div>
                    <label>Maintenance PIN (6 to 12 digits, empty keeps current) <input type="password" name="admin_pin" class="input" inputmode="numeric" pattern="[0-9]{6,12}" autocomplete="new-password"></label>

                    <p class="dv-error" role="alert" hidden></p>
                    <div class="dv-actions">
                      <button type="button" class="btn" data-close-dialog>Cancel</button>
                      <button type="submit" class="btn btn-primary">Save policy</button>
                    </div>
                  </form>
                </dialog>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <p class="dv-empty muted" id="dv-none" hidden>No devices match this search or filter.</p>
  </div>

  <dialog class="dv-dialog dv-confirm" id="dv-confirm" aria-labelledby="dv-ctitle">
    <h2 id="dv-ctitle"></h2>
    <p class="muted" id="dv-ctext"></p>
    <label id="dv-cfield" for="dv-cinput">Type <b id="dv-cword"></b> to confirm
      <input class="input mono" id="dv-cinput" autocomplete="off" spellcheck="false">
    </label>
    <label id="dv-vfield" for="dv-vinput">Level: <b id="dv-vout"></b>%
      <input class="input" id="dv-vinput" type="range" min="0" max="100">
    </label>
    <p class="dv-error" id="dv-cerror" role="alert" hidden></p>
    <div class="dv-actions">
      <button type="button" class="btn" data-close-dialog>Cancel</button>
      <button type="button" class="btn btn-primary" id="dv-ok">Confirm</button>
    </div>
  </dialog>
  <div class="dv-toast" id="dv-toast" role="status" hidden></div>

  <script>
  (function () {
    var $ = function (id) { return document.getElementById(id); };
    var all = function (s) { return document.querySelectorAll(s); };
    var base = @json(url('user/devices'));
    var headers = { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()) };

    var filter = 'all', search = $('dv-search'), tabs = all('[data-filter]'), rows = all('#dv-rows tr');
    function extra(tr) {
      var g = $('dv-group').value, s = $('dv-sync').value, d = tr.dataset;
      if (g && (d.group || 'none') !== g) return false;
      var p = $('dv-platform').value;
      if (p && d.platform !== p) return false;
      if (s === 'low') return d.state !== 'revoked' && d.bat !== '' && Number(d.bat) <= 20;
      return !s || d.sync === s;
    }
    function apply() {
      var q = search.value.trim().toLowerCase(), shown = 0;
      rows.forEach(function (tr) {
        tr.hidden = (filter !== 'all' && tr.dataset.state !== filter) || !tr.dataset.search.includes(q) || !extra(tr);
        if (!tr.hidden) shown++;
      });
      $('dv-none').hidden = shown > 0;
      $('dv-count').textContent = shown + ' of ' + rows.length + ' shown';
    }
    search.addEventListener('input', apply);
    $('dv-group').addEventListener('change', apply);
    $('dv-sync').addEventListener('change', apply);
    $('dv-platform').addEventListener('change', apply);
    fetch(base + '/full', { headers: headers }).then(function (r) { if (!r.ok) throw r; return r.json(); }).then(function (list) {
      var seen = {};
      list.forEach(function (d) {
        var tr = document.querySelector('#dv-rows tr[data-id="' + d.id + '"]');
        if (!tr) return;
        tr.dataset.sync = d.sync_state;
        tr.dataset.platform = d.platform;
        tr.dataset.search += ' ' + [d.agent_version, d.group && d.group.name].join(' ').toLowerCase();
        if (!d.group) return;
        tr.dataset.group = d.group.id;
        if (!seen[d.group.id]) { seen[d.group.id] = 1; $('dv-group').add(new Option(d.group.name, d.group.id)); }
      });
      apply();
    }).catch(function () { toast('Group and sync filters are unavailable.'); });
    tabs.forEach(function (b) {
      b.addEventListener('click', function () {
        filter = b.dataset.filter;
        tabs.forEach(function (t) { t.setAttribute('aria-pressed', t === b); });
        apply();
      });
    });

    all('.dv-open').forEach(function (b) {
      b.addEventListener('click', function () {
        var m = $(b.getAttribute('popovertarget')), r = b.getBoundingClientRect();
        requestAnimationFrame(function () {
          var top = r.bottom + 6 + m.offsetHeight < window.innerHeight ? r.bottom + 6 : Math.max(8, r.top - m.offsetHeight - 6);
          m.style.inset = 'auto';
          m.style.top = top + 'px';
          m.style.left = Math.max(8, r.right - m.offsetWidth) + 'px';
        });
      });
    });
    window.addEventListener('scroll', function (e) {
      if (e.target.classList && e.target.classList.contains('dv-menu')) return;
      all('.dv-menu:popover-open').forEach(function (m) { m.hidePopover(); });
    }, true);

    // Cierra al pulsar el fondo, pero no al arrastrar texto desde dentro
    all('.dv-dialog:not(.dv-confirm)').forEach(function (d) {
      var downOutside = false;
      d.addEventListener('mousedown', function (e) { downOutside = e.target === d; });
      d.addEventListener('click', function (e) { if (downOutside && e.target === d) d.close(); });
    });
    all('[data-close-dialog]').forEach(function (b) {
      b.addEventListener('click', function () { b.closest('dialog').close(); });
    });

    var box = $('dv-confirm'), input = $('dv-cinput'), level = $('dv-vinput'), ok = $('dv-ok');
    var pending = null, busy = false, timer;
    var warnings = {
      RESET: 'This erases all data on the device and cannot be undone once sent.',
      DELETE: 'This removes the device from your account.',
      WIPE: 'This performs a full factory wipe on the device. Cannot be undone.'
    };

    function toast(text) {
      var t = $('dv-toast');
      t.textContent = text;
      t.hidden = false;
      clearTimeout(timer);
      timer = setTimeout(function () { t.hidden = true; }, 3500);
    }
    function done(text) {
      try { sessionStorage.setItem('dv-toast', text); } catch (e) {}
      location.reload();
    }
    try {
      var saved = sessionStorage.getItem('dv-toast');
      if (saved) { sessionStorage.removeItem('dv-toast'); toast(saved); }
    } catch (e) {}

    // Devuelve '' si salió bien, o el mensaje de error
    async function request(method, url, body) {
      try {
        var res = await fetch(url, { method: method, headers: headers, body: JSON.stringify(body) });
        if (res.ok) return '';
        if (res.status === 419) return 'Your session expired. Reload the page and try again.';
        var data = await res.json().catch(function () { return {}; });
        return data.message || 'The action failed (' + res.status + ').';
      } catch (e) {
        return 'Could not reach the server.';
      }
    }

    function ask(b) {
      var word = b.dataset.word || '', label = b.textContent.trim();
      var hasValue = b.dataset.value !== undefined;
      pending = { url: b.dataset.url, word: word, label: label, command: b.dataset.command, device: b.dataset.device, hasValue: hasValue };
      $('dv-ctitle').textContent = label + ': ' + b.closest('tr').querySelector('.dv-name b').textContent;
      $('dv-ctext').textContent = warnings[word] || b.dataset.ask || '';
      $('dv-cword').textContent = word;
      $('dv-cfield').hidden = !word;
      $('dv-vfield').hidden = !hasValue;
      level.value = hasValue ? b.dataset.value : 0;
      $('dv-vout').textContent = level.value;
      $('dv-cerror').hidden = true;
      input.value = '';
      ok.textContent = label;
      ok.disabled = !!word;
      ok.classList.toggle('is-danger-btn', b.classList.contains('is-danger'));
      box.showModal();
      (word ? input : hasValue ? level : box.querySelector('[data-close-dialog]')).focus();
    }

    async function send() {
      if (busy || ok.disabled) return;
      busy = true;
      ok.disabled = true;
      ok.textContent = 'Sending…';
      $('dv-cerror').hidden = true;
      var current = pending;
      var url = current.url, body = current.word ? { confirmation: current.word } : {};
      if (current.command) {
        url = base + '/' + current.device + '/command';
        body.type = current.command;
        if (current.hasValue) body.value = Number(level.value);
      }
      var error = await request('POST', url, body);
      if (!error) return done(current.label + ': sent');
      busy = false;
      ok.disabled = false;
      ok.textContent = current.label;
      $('dv-cerror').textContent = error;
      $('dv-cerror').hidden = false;
    }

    level.addEventListener('input', function () { $('dv-vout').textContent = level.value; });
    input.addEventListener('input', function () { ok.disabled = input.value !== pending.word; });
    input.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); send(); } });
    ok.addEventListener('click', send);

    $('dv-rows').addEventListener('click', function (e) {
      var b = e.target.closest('.menu-item');
      if (!b) return;
      b.closest('[popover]').hidePopover();
      if (b.dataset.details) return $(b.dataset.details).showModal();
      if (b.dataset.copy) {
        if (!navigator.clipboard) return toast('Copying needs HTTPS or localhost.');
        return navigator.clipboard.writeText(b.dataset.copy)
          .then(function () { toast('IMEI copied'); }, function () { toast('Could not copy the IMEI.'); });
      }
      if (!busy) ask(b);
    });

    all('.dv-form').forEach(function (form) {
      form.addEventListener('submit', async function (e) {
        e.preventDefault();
        var errorBox = form.querySelector('.dv-error'), button = form.querySelector('[type="submit"]');
        errorBox.hidden = true;
        button.disabled = true;
        button.textContent = 'Saving…';

        // Checkboxes como booleanos y textareas como arrays
        var payload = Object.fromEntries(new FormData(form));
        form.querySelectorAll('[type="checkbox"]').forEach(function (c) { payload[c.name] = c.checked; });
        form.querySelectorAll('textarea').forEach(function (t) {
          payload[t.name] = t.value.split(/\r?\n/).map(function (s) { return s.trim(); }).filter(Boolean);
        });

        var error = await request('PUT', base + '/' + form.dataset.device + '/policy', payload);
        if (!error) return done('Policy saved');
        errorBox.textContent = error;
        errorBox.hidden = false;
        button.disabled = false;
        button.textContent = 'Save policy';
      });
    });
  })();
  </script>
  <script>window.dvApi = { base: @json(url('user/devices')), token: @json(csrf_token()), admin: false };</script>
@verbatim
  <script>
  (function (api) {
    var esc = function (v) { return String(v ?? '—').replace(/[&<>"']/g, function (c) { return '&#' + c.charCodeAt(0) + ';'; }); };
    var date = function (v) { return v ? new Date(v).toLocaleString() : '—'; };
    var list = function (o) { return '<dl>' + Object.entries(o).map(([k, v]) => `<div><dt>${esc(k)}</dt><dd>${esc(v)}</dd></div>`).join('') + '</dl>'; };
    var opts = function (items, sel, empty) { return `<option value="">${empty}</option>` + items.map(i => `<option value="${esc(i.id)}" ${String(i.id) === String(sel) ? 'selected' : ''}>${esc(i.name)}</option>`).join(''); };

    async function call(url, method, body) {
      var res = await fetch(url, { method: method || 'GET', body: body && JSON.stringify(body),
        headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': api.token } });
      var data = await res.json().catch(() => ({}));
      if (!res.ok) throw new Error(data.message || 'Request failed (' + res.status + ').');
      return data;
    }

    function render(box, data) {
      var d = data.device, m = d.metrics || {}, a = data.available_agent || {};
      var pct = (free, total) => total && free != null ? Math.round((total - free) / total * 100) + '%' : '—';
      var gb = (free, total) => total && free != null ? ` (${(free / 1073741824).toFixed(1)} GB free of ${(total / 1073741824).toFixed(1)} GB)` : '';
      var lat = Number(m.location_latitude), lon = Number(m.location_longitude);
      var hasMap = m.location_latitude != null && m.location_longitude != null && isFinite(lat) && isFinite(lon);
      var map = hasMap ? `<iframe title="Device location" style="width:100%;height:240px;border:0" loading="lazy" referrerpolicy="no-referrer" src="https://www.openstreetmap.org/export/embed.html?bbox=${lon - .012},${lat - .012},${lon + .012},${lat + .012}&layer=mapnik&marker=${lat},${lon}"></iframe>` : '<p class="muted">' + esc(locationHelp(m, d.agent_version_code)) + '</p>';
      if (hasMap) map += `<p class="muted">${lat.toFixed(6)}, ${lon.toFixed(6)} · ±${esc(m.location_accuracy_meters)} m · ${esc(m.location_timestamp ? date(Number(m.location_timestamp)) : null)} · ${esc(m.location_provider)}</p>`;
      var shot = d.screen && d.screen.available ? `<img alt="Latest kiosk screenshot" style="max-width:100%" src="${api.base}/${d.id}/screenshot?v=${encodeURIComponent(d.screen.updated_at || '')}">` : '<p class="muted">No screenshots received.</p>';
      var show = v => v == null ? 'Not set' : Array.isArray(v) ? v.map(x => x && x.name || x).join(', ') || 'None' : typeof v === 'object' ? v.name || 'Not set' : String(v);
      var history = (data.history || data.commands || []).map(e => {
        var x = e.payload || {};
        var lines = Object.entries(x.changes || {}).map(([k, c]) => k === 'admin_pin' ? 'Maintenance PIN changed' : `${k}: ${show(c.from)} → ${show(c.to)}`);
        if (x.configuration_name) lines.unshift('Profile: ' + x.configuration_name);
        if (x.value !== undefined) lines.unshift('Value: ' + x.value + '%');
        if (x.revision) lines.push('Revision ' + x.revision);
        if (e.error_message) lines.push('Error: ' + e.error_message);
        return `<div><dt>${esc(e.type)}<br>${esc(e.status)}</dt><dd>${esc(date(e.created_at))}${lines.map(l => '<br>' + esc(l)).join('')}</dd></div>`;
      });

      box.innerHTML = `
        <h3>Performance</h3>${list({ CPU: m.cpu_percent != null ? m.cpu_percent + '%' : null, RAM: pct(m.memory_free_bytes, m.memory_total_bytes) + gb(m.memory_free_bytes, m.memory_total_bytes), Storage: pct(m.storage_free_bytes, m.storage_total_bytes) + gb(m.storage_free_bytes, m.storage_total_bytes) })}
        <h3>Kiosk screenshot</h3>${shot}
        <h3>Latest location</h3>${map}
        <h3>Technical metrics</h3>${list({ 'MDM ID': d.id, 'Sync state': d.sync_state, 'Policy revision': data.policy?.revision, 'Serial number': d.serial_number || m.serial, 'Enrolled on': date(d.enrolled_at), 'Last seen': date(d.last_seen_at), 'Wi-Fi': m.wifi_ssid, 'Wi-Fi speed (Mb/s)': m.wifi_link_mbps, 'Density (dpi)': m.screen_density_dpi, Display: m.screen_width ? m.screen_width + ' × ' + m.screen_height : null, 'Visible apps': m.installed_app_count, 'Uptime (hours)': m.uptime_seconds != null ? Math.floor(m.uptime_seconds / 3600) : null, 'Device Owner': m.device_owner == null ? null : m.device_owner ? 'Active' : 'Inactive' })}
        <h3>Agent</h3>${list({ Installed: d.agent_version, Available: a.available ? a.version : 'None' })}
        <div class="dv-actions"><button type="button" class="btn" data-reinstall ${a.available && !d.revoked ? '' : 'disabled'}>${data.update_available ? 'Update' : 'Reinstall'}</button></div>
        <form class="dv-form" data-identity>
          <h3>Identity</h3>
          <label>Device name <input class="input" name="name" required maxlength="255" value="${esc(d.name)}"></label>
          <label>Organization <select class="input" name="organization_id" required>${opts(data.organizations, d.organization_id, 'Select')}</select></label>
          <label>Group <select class="input" name="group_id"></select></label>
          <div class="dv-actions" style="position:static;margin:12px 0;padding:0;border:0"><button class="btn btn-primary">Save</button></div>
        </form>
        <div class="dv-form"><label>Reusable profile <select class="input" data-profile>${opts(data.configurations, d.configuration_id, 'Independent settings')}</select></label></div>
        <p class="dv-error" role="alert" hidden></p>
        <h3>Action history</h3>${history.length ? '<dl>' + history.join('') + '</dl>' : '<p class="muted">No actions recorded.</p>'}`;

      var f = box.querySelector('[data-identity]');
      var fill = sel => f.elements.group_id.innerHTML = opts(data.groups.filter(g => String(g.organization_id ?? g.organization?.id) === f.elements.organization_id.value), sel, 'No group');
      fill(d.group_id);
      f.elements.organization_id.onchange = () => fill('');

      var url = api.base + '/' + d.id;
      var can = p => !data.permissions || data.permissions.includes(p);
      if (!can('update')) f.querySelectorAll('input,select,button').forEach(el => el.disabled = true);
      box.querySelector('[data-profile]').disabled = !can('update') || !api.admin;
      if (!can('commands')) box.querySelector('[data-reinstall]').disabled = true;
      var run = async function (path, method, body) {
        var error = box.querySelector('.dv-error');
        error.hidden = true;
        try { await call(url + path, method, body); location.reload(); }
        catch (e) { error.textContent = e.message; error.hidden = false; error.scrollIntoView({ block: 'nearest' }); }
      };
      f.onsubmit = e => { e.preventDefault(); var b = Object.fromEntries(new FormData(f)); b.group_id = b.group_id || null; run('/identity', 'PUT', b); };
      box.querySelector('[data-profile]').onchange = e => e.target.value
        ? run('/configuration', 'POST', { configuration_id: e.target.value })
        : run('/configuration', 'DELETE', {});
      var pol = data.policy || {};
      if (pol.kiosk_type === 'launcher') {
        var assets = data.library_assets || [];
        var picked = (pol.library_items || []).map(a => String(a.id));
        var bg = String(pol.launcher_background?.id || '');
        var images = assets.filter(a => /image|background|wallpaper/i.test(a.type));
        var check = (attr, on, label) => `<label class="check">${esc(label)} <input type="checkbox" ${attr} ${on ? 'checked' : ''}></label>`;
        box.insertAdjacentHTML('afterbegin', `<form class="dv-form" data-launcher><fieldset style="border:0;margin:0;padding:0">
          <h3>Applications and files</h3>
          ${d.configuration_id ? '<p class="muted">Managed by the profile. Set independent settings to edit.</p>' : ''}
          ${assets.map(a => check(`data-asset="${esc(a.id)}"`, picked.includes(String(a.id)), a.name + ' (' + a.type + ')')).join('') || '<p class="muted">No library items.</p>'}
          <label>Background color <input type="color" class="input" name="color" value="${esc(pol.launcher_background_color || '#7E7F7B')}"></label>
          <label>Background image <select class="input" name="image">${opts(images.length ? images : assets, bg, 'None')}</select></label>
          ${check('name="grant"', pol.launcher_auto_grant_permissions !== false, 'Grant permissions automatically')}
          <div class="dv-actions" style="position:static;margin:12px 0;padding:0;border:0"><button class="btn btn-primary">Apply to device</button></div>
        </fieldset></form>`);
        var lf = box.querySelector('[data-launcher]');
        lf.querySelector('fieldset').disabled = !!d.configuration_id || !can('update');
        lf.onsubmit = e => {
          e.preventDefault();
          run('/policy', 'PUT', {
            kiosk_enabled: !!pol.kiosk_enabled, kiosk_type: 'launcher', keep_screen_on: !!pol.keep_screen_on,
            url: pol.url, orientation: pol.orientation, allowed_origins: pol.allowed_origins || [],
            sync_interval_minutes: pol.sync_interval_minutes || 5,
            library_item_ids: [...lf.querySelectorAll('[data-asset]:checked')].map(c => c.dataset.asset),
            launcher_background_color: lf.elements.color.value,
            launcher_background_image_id: lf.elements.image.value || null,
            launcher_auto_grant_permissions: lf.elements.grant.checked
          });
        };
      }
      box.querySelector('[data-reinstall]').onclick = e => { e.target.disabled = true; run('/command', 'POST', { type: 'agent_update', force: !data.update_available }); };
    }

    function locationHelp(m, code) {
      if (Number(code || 0) < 43) return 'Update the agent to 0.4.3-dev (build 43) to enable location tracking.';
      if (m.location_permission_granted === false) return 'Location permission has not been granted.';
      if (m.location_background_permission_granted === false) return 'Background location permission has not been granted.';
      if (m.location_enabled === false) return 'Location services are disabled on the device.';
      return m.location_last_error || 'Location will be reported on a later sync.';
    }

    document.getElementById('dv-rows').addEventListener('click', async function (e) {
      var b = e.target.closest('[data-details^="info-"]');
      if (!b) return;
      var box = document.getElementById(b.dataset.details).querySelector('.dv-extra');
      box.innerHTML = '<p class="muted">Loading device…</p>';
      try { render(box, await call(api.base + '/' + box.dataset.id + '/detail')); }
      catch (err) { box.innerHTML = '<p class="dv-error">' + esc(err.message) + '</p>'; }
    });
  })(window.dvApi);
  </script>
@endverbatim
@endif
@endsection