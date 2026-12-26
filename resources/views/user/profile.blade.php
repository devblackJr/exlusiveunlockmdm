@extends('layouts.app')

@section('title', 'Profile')

@push('styles')
<style>
.hero{display:flex;align-items:center;gap:20px;padding:24px;flex-wrap:wrap}
.hero .big{width:72px;height:72px;font-size:26px}
.hero h1{font-size:22px}
.hero .meta{display:flex;gap:8px;flex-wrap:wrap;margin-top:8px}
.hero .sub{color:var(--muted);margin-top:2px;word-break:break-all}
.hero-info{flex:1;min-width:220px}
.stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin:16px 0}
.stat .panel-b{display:flex;flex-direction:column;gap:12px;height:100%}
.stat-t{display:flex;align-items:center;justify-content:space-between;gap:8px;color:var(--muted);font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:.04em}
.big-n{font-size:30px;font-weight:700;line-height:1.1}
.big-n small{font-size:14px;font-weight:600;color:var(--muted);margin-left:4px}
.bar{height:8px;border-radius:99px;background:var(--bg);border:1px solid var(--line);overflow:hidden}
.bar>i{display:block;height:100%;background:var(--accent);border-radius:99px}
.bar.warn>i{background:var(--warn)}
.bar.bad>i{background:var(--bad)}
.kv{display:grid;grid-template-columns:auto 1fr;gap:6px 16px;font-size:14px;margin:0}
.kv dt{color:var(--muted)}
.kv dd{margin:0;text-align:right;font-weight:600;word-break:break-all}
.mini-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.mini{padding:12px;border:1px solid var(--line);border-radius:8px;background:var(--bg)}
.mini b{display:block;font-size:22px;line-height:1.1}
.mini span{font-size:12px;color:var(--muted)}
.cols{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:16px;align-items:start}
.stack{display:grid;gap:16px}
.theme-opts{display:flex;gap:10px}
.theme-opts label{flex:1;display:flex;align-items:center;gap:10px;padding:10px 12px;border:1px solid var(--line);border-radius:8px;cursor:pointer;background:var(--bg);font-weight:600}
.theme-opts input{accent-color:var(--accent)}
.theme-opts label:has(input:checked){border-color:var(--accent);box-shadow:0 0 0 3px color-mix(in srgb,var(--accent) 20%,transparent)}
.switch{display:flex;align-items:center;gap:12px;cursor:pointer;font-weight:600}
.switch input{width:18px;height:18px;accent-color:var(--accent)}
.keybox{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.keybox code{flex:1;min-width:0;padding:10px 12px;border:1px dashed var(--line);border-radius:8px;background:var(--bg);word-break:break-all;font-size:13px}
.newkey{border-color:var(--ok);background:color-mix(in srgb,var(--ok) 8%,var(--surface))}
.actions{display:flex;gap:10px;flex-wrap:wrap;justify-content:flex-end;margin-top:4px}
@media (max-width:1100px){.stats{grid-template-columns:1fr 1fr}.cols{grid-template-columns:1fr}}
@media (max-width:640px){.stats{grid-template-columns:1fr}.theme-opts{flex-direction:column}}
</style>
@endpush

@section('content')
@php
  $stateClass = ['active' => 't-ok', 'inactive' => 't-warn', 'expired' => 't-bad'][$license['state']] ?? 't-muted';
  $barClass = $license['state'] === 'expired' ? 'bad' : ($license['expiring_soon'] ? 'warn' : '');
@endphp

<div class="page-head">
  <div>
    <h1>My profile</h1>
    <p>Manage your account, license, credits and API access.</p>
  </div>
</div>

{{-- ============ HERO ============ --}}
<section class="panel hero">
  <span class="avatar big">
    @if($user->photos)
      <img src="{{ asset('storage/' . $user->photos) }}" alt="">
    @else
      {{ $initials }}
    @endif
  </span>
  <div class="hero-info">
    <h1>{{ $user->name ?: ($user->username ?? $user->email) }}</h1>
    <div class="sub">{{ $user->email }}</div>
    <div class="meta">
      <span class="tag t-muted">{{ ucfirst(str_replace('_', ' ', $user->role)) }}</span>
      @if($isAdmin)<span class="tag t-warn">Admin</span>@endif
      <span class="tag {{ $twoFactor ? 't-ok' : 't-muted' }}">2FA {{ $twoFactor ? 'on' : 'off' }}</span>
    </div>
  </div>
  <dl class="kv" style="min-width:220px">
    <dt>Member since</dt><dd>{{ $memberSince?->format('M j, Y') ?? '—' }}</dd>
    <dt>Last login</dt><dd>{{ $lastLogin?->diffForHumans() ?? '—' }}</dd>
  </dl>
</section>

{{-- ============ STATS ============ --}}
<div class="stats">
  {{-- Licencia --}}
  <section class="panel stat">
    <div class="panel-b">
      <div class="stat-t"><span>License</span><span class="tag {{ $stateClass }}">{{ $license['label'] }}</span></div>
      @if($license['state'] === 'active' && $license['days_left'] !== null)
        <div class="big-n">{{ $license['days_left'] }}<small>days left</small></div>
      @elseif($license['state'] === 'expired')
        <div class="big-n" style="color:var(--bad)">Expired</div>
      @else
        <div class="big-n">—</div>
      @endif

      @if($license['progress'] !== null)
        <div class="bar {{ $barClass }}" role="progressbar" aria-valuenow="{{ $license['progress'] }}" aria-valuemin="0" aria-valuemax="100"><i style="width:{{ $license['progress'] }}%"></i></div>
      @endif

      @if($license['expiring_soon'])
        <div class="hint" style="color:var(--warn)">Your license expires soon. Renew to avoid interruptions.</div>
      @endif

      <dl class="kv">
        <dt>Purchased</dt><dd>{{ $license['purchased'] ?? '—' }}</dd>
        <dt>Expires</dt><dd>{{ $license['expires'] ?? '—' }}</dd>
        <dt>HWID</dt><dd class="mono" style="font-size:12px">{{ $license['hwid'] ?? '—' }}</dd>
      </dl>
    </div>
  </section>

  {{-- Créditos --}}
  <section class="panel stat">
    <div class="panel-b">
      <div class="stat-t"><span>Credits</span><span class="tag t-muted">{{ $credits['currency'] }}</span></div>
      <div class="big-n">{{ $credits['balance'] }}</div>
      @if($credits['over_due'] > 0)
        <div class="hint" style="color:var(--bad)">Overdue: {{ rtrim(rtrim(number_format($credits['over_due'], 2), '0'), '.') }}</div>
      @endif
      <dl class="kv">
        <dt>Cost per QR</dt><dd>{{ $credits['cost'] }}</dd>
        <dt>QR available</dt><dd>{{ $credits['qr_available'] ?? '∞' }}</dd>
      </dl>
    </div>
  </section>

  {{-- Uso --}}
  <section class="panel stat">
    <div class="panel-b">
      <div class="stat-t"><span>Usage</span></div>
      <div class="mini-grid">
        <div class="mini"><b>{{ $usage['devices'] }}</b><span>Active devices</span></div>
        <div class="mini"><b style="color:var(--ok)">{{ $usage['online'] }}</b><span>Online now</span></div>
        <div class="mini"><b>{{ $usage['qr_ready'] }}</b><span>QR ready</span></div>
        <div class="mini"><b>{{ $usage['enrolled'] }}</b><span>Enrolled</span></div>
      </div>
    </div>
  </section>
</div>

{{-- ============ FORMULARIOS ============ --}}
<div class="cols">
  <div class="stack">

    {{-- Perfil --}}
    <section class="panel">
      <div class="panel-h"><h2>Personal information</h2></div>
      <form class="panel-b" method="POST" action="{{ route('user.profile.update') }}" novalidate>
        @csrf
        @method('PUT')

        <div class="field">
          <label class="lbl" for="email">Email</label>
          <input class="input" id="email" type="email" value="{{ $user->email }}" readonly>
        </div>

        <div class="field">
          <label class="lbl" for="name">Name</label>
          <input class="input @error('name', 'profile') is-bad @enderror" id="name" name="name" type="text" maxlength="120" required autocomplete="name" value="{{ old('name', $user->name) }}">
          @error('name', 'profile')<div class="err">{{ $message }}</div>@enderror
        </div>

        <div class="field">
          <label class="lbl" for="mobile">Mobile</label>
          <input class="input @error('mobile', 'profile') is-bad @enderror" id="mobile" name="mobile" type="tel" maxlength="30" autocomplete="tel" value="{{ old('mobile', $user->mobile) }}">
          @error('mobile', 'profile')<div class="err">{{ $message }}</div>@enderror
        </div>

        <div class="field">
          <span class="lbl">Theme</span>
          @php($mode = old('theme_mode', $user->theme_mode === 'dark' ? 'dark' : 'light'))
          <div class="theme-opts">
            <label><input type="radio" name="theme_mode" value="light" @checked($mode === 'light') onchange="setTheme(this.value)"> Light</label>
            <label><input type="radio" name="theme_mode" value="dark" @checked($mode === 'dark') onchange="setTheme(this.value)"> Dark</label>
          </div>
          @error('theme_mode', 'profile')<div class="err">{{ $message }}</div>@enderror
        </div>

        <div class="actions"><button class="btn btn-primary" type="submit">Save changes</button></div>
      </form>
    </section>

    {{-- Contraseña --}}
    <section class="panel">
      <div class="panel-h"><h2>Change password</h2></div>
      <form class="panel-b" method="POST" action="{{ route('user.profile.password') }}" novalidate>
        @csrf
        @method('PUT')

        <div class="field">
          <label class="lbl" for="current_password">Current password</label>
          <input class="input @error('current_password', 'password') is-bad @enderror" id="current_password" name="current_password" type="password" required autocomplete="current-password">
          @error('current_password', 'password')<div class="err">{{ $message }}</div>@enderror
        </div>

        <div class="field">
          <label class="lbl" for="password">New password</label>
          <input class="input @error('password', 'password') is-bad @enderror" id="password" name="password" type="password" required autocomplete="new-password">
          @error('password', 'password')<div class="err">{{ $message }}</div>@enderror
          <div class="hint" style="margin-top:4px">Minimum 8 characters, with letters and numbers.</div>
        </div>

        <div class="field">
          <label class="lbl" for="password_confirmation">Confirm new password</label>
          <input class="input" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
        </div>

        <div class="actions"><button class="btn btn-primary" type="submit">Update password</button></div>
      </form>
    </section>
  </div>

  <div class="stack">

    {{-- API --}}
    <section class="panel">
      <div class="panel-h">
        <h2>API access</h2>
        <span class="tag {{ $api['allowed'] ? 't-ok' : 't-muted' }}">{{ $api['allowed'] ? 'Enabled' : 'Disabled' }}</span>
      </div>
      <div class="panel-b">

        @if(session('new_api_key'))
          <div class="panel panel-b newkey" style="margin-bottom:16px">
            <div class="lbl" style="color:var(--ok)">Your new API key</div>
            <div class="keybox">
              <code id="newKey">{{ session('new_api_key') }}</code>
              <button class="btn btn-sm" type="button" id="copyKey">Copy</button>
            </div>
            <div class="hint" style="margin-top:8px">Copy it now. For security, it won't be shown in full again.</div>
          </div>
        @elseif($api['has_key'])
          <div class="field">
            <span class="lbl">API key</span>
            <div class="keybox"><code>{{ $api['masked'] }}</code></div>
          </div>
        @endif

        <form method="POST" action="{{ route('user.profile.api') }}" novalidate>
          @csrf
          @method('PUT')

          <div class="field">
            <input type="hidden" name="api_allow" value="0">
            <label class="switch">
              <input type="checkbox" name="api_allow" value="1" @checked(old('api_allow', $api['allowed']))>
              Allow API access
            </label>
            @error('api_allow', 'api')<div class="err">{{ $message }}</div>@enderror
          </div>

          <div class="field">
            <label class="lbl" for="api_ip">Allowed IPs</label>
            <textarea class="input @error('api_ip', 'api') is-bad @enderror" id="api_ip" name="api_ip" rows="3" maxlength="255" placeholder="203.0.113.10, 198.51.100.7">{{ old('api_ip', $api['ips']) }}</textarea>
            @error('api_ip', 'api')<div class="err">{{ $message }}</div>@enderror
            <div class="hint" style="margin-top:4px">Separate with commas, spaces or new lines. Leave empty to allow any IP.</div>
          </div>

          <div class="actions"><button class="btn btn-primary" type="submit">Save API settings</button></div>
        </form>

        @if($api['has_key'])
          <hr style="border:0;border-top:1px solid var(--line);margin:20px 0">
          <form method="POST" action="{{ route('profile.api.regenerate') }}" id="regenForm" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
            @csrf
            <div>
              <div style="font-weight:600">Regenerate key</div>
              <div class="hint">The current key stops working immediately.</div>
            </div>
            <button class="btn btn-danger" type="submit">Regenerate</button>
          </form>
        @endif
      </div>
    </section>

    {{-- Seguridad --}}
    <section class="panel">
      <div class="panel-h"><h2>Security</h2></div>
      <div class="panel-b">
        <dl class="kv">
          <dt>Two-factor auth</dt>
          <dd><span class="tag {{ $twoFactor ? 't-ok' : 't-warn' }}">{{ $twoFactor ? 'Enabled' : 'Disabled' }}</span></dd>
          <dt>Last login</dt><dd>{{ $lastLogin?->format('M j, Y H:i') ?? '—' }}</dd>
          <dt>Sessions</dt><dd>Changing your password signs out other devices</dd>
        </dl>
      </div>
    </section>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
  var b=document.getElementById("copyKey");
  if(b){
    b.addEventListener("click",function(){
      var t=document.getElementById("newKey").textContent.trim();
      var done=function(){b.textContent="Copied";setTimeout(function(){b.textContent="Copy"},1800)};
      if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(t).then(done)}
      else{var r=document.createRange();r.selectNode(document.getElementById("newKey"));var s=getSelection();s.removeAllRanges();s.addRange(r);document.execCommand("copy");s.removeAllRanges();done()}
    });
  }
  var f=document.getElementById("regenForm");
  if(f){f.addEventListener("submit",function(e){if(!confirm("Regenerate the API key? The current one will stop working."))e.preventDefault()})}
})();
</script>
@endpush