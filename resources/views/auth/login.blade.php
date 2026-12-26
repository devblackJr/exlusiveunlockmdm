<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Log in · {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>try{var t=localStorage.getItem("theme");if(t==="dark"||t==="light")document.documentElement.setAttribute("data-theme",t)}catch(e){}</script>

    @vite('resources/js/forms.js')
    @vite('resources/js/passkeys.js')
    @if(config('app.show_sample_users'))
        @vite('resources/js/sample-users.js')
    @endif

    <style>
        /* ── Base (antes venía de layouts.base) ── */
        :root{
  --font:'Instrument Sans',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;
  --primary:#0f7d68; --primary-dk:#0b6655; --primary-lt:rgba(15,125,104,.07);
  --body-bg:#f6f5f1; --bg-surface:#ffffff; --bg-surface-2:#faf9f6;
  --border-color:#e6e3db; --text:#17211e; --text-muted:#5c6763;
  --ok:#15803d; --warn:#b45309; --bad:#b91c1c; --btn-ink:#ffffff;
}
        @media (prefers-color-scheme:dark){
          :root:not([data-theme="light"]){
    --primary:#2cc9aa; --primary-dk:#1abb9c; --primary-lt:rgba(44,201,170,.12);
    --body-bg:#0c1513; --bg-surface:#131e1b; --bg-surface-2:#101a17;
    --border-color:rgba(255,255,255,.08); --text:#e8eeeb; --text-muted:#9aa8a3;
    --ok:#4ade80; --warn:#fbbf24; --bad:#f87171; --btn-ink:#08201b; color-scheme:dark;
  }
        }
        :root[data-theme="dark"]{
    --primary:#2cc9aa; --primary-dk:#1abb9c; --primary-lt:rgba(44,201,170,.12);
    --body-bg:#0c1513; --bg-surface:#131e1b; --bg-surface-2:#101a17;
    --border-color:rgba(255,255,255,.08); --text:#e8eeeb; --text-muted:#9aa8a3;
    --ok:#4ade80; --warn:#fbbf24; --bad:#f87171; --btn-ink:#08201b; color-scheme:dark;
  }
        *,*::before,*::after{box-sizing:border-box}
        html{height:100%}
        body{margin:0;min-height:100%;background:var(--body-bg);color:var(--text);font:14px/1.55 var(--font);-webkit-font-smoothing:antialiased}
        .chip{display:inline-flex;align-items:center;padding:1px 9px;border-radius:999px;font-size:12px;font-weight:600;line-height:1.7;white-space:nowrap;color:var(--text-muted);border:1px solid color-mix(in srgb,currentColor 35%,transparent);background:color-mix(in srgb,currentColor 9%,transparent)}

        /* Everything under .auth-page to override the layout's general styles */
        .auth-page{
            --a-primary:var(--primary,#0f7d68); --a-primary-dk:var(--primary-dk,#0b6655);
            --a-bg:var(--body-bg,#f6f5f1); --a-surface:var(--bg-surface,#fff); --a-surface-2:var(--bg-surface-2,#faf9f6);
            --a-line:var(--border-color,#e6e3db); --a-text:var(--text,#17211e);
            --a-muted:var(--text-muted,#5c6763); --a-ink:var(--btn-ink,#fff);
            --a-bad:var(--bad,#b91c1c); --a-ok:var(--ok,#15803d);
            --a-accent:#2cc9aa;
            position:relative; display:grid; grid-template-columns:minmax(0,1fr); min-height:100vh;
            background:var(--a-bg); color:var(--a-text); font-family:var(--font,system-ui,sans-serif);
            -webkit-font-smoothing:antialiased;
        }
        .auth-page *,.auth-page *::before,.auth-page *::after{box-sizing:border-box}
        .auth-page [hidden]{display:none!important}
        .auth-page a{color:var(--a-primary);text-decoration:none;font-weight:500}
        .auth-page a:hover{text-decoration:underline;text-underline-offset:3px}
        .auth-page svg{width:18px;height:18px;flex:none}
        /* ── Logo (public/resource/logo.png) ── */
        .auth-page .brand-icon{display:block;flex:none;width:130px;height:44px;border-radius:0;box-shadow:none;background:url("{{ asset('resource/logo.png') }}") left center/contain no-repeat;font-size:0;line-height:0;color:transparent;overflow:hidden}
        .auth-page .auth-brand .brand-icon{width:118px;height:38px;background-position:center}
        /* Oculta el nombre en texto junto al logo */
        .auth-page .auth-aside-brand > :not(.brand-icon),
        .auth-page .auth-brand a > :not(.brand-icon){display:none}

        /* ── Side panel ── */
        .auth-page .auth-aside{position:relative;display:none;flex-direction:column;justify-content:space-between;gap:32px;padding:44px 56px;overflow:hidden;color:#dfe9e5;
            background:
              radial-gradient(900px 500px at 0% 0%,rgba(44,201,170,.16),transparent 60%),
              radial-gradient(700px 500px at 100% 100%,rgba(15,125,104,.28),transparent 60%),
              #0b1714}
        .auth-page .auth-aside::before{content:"";position:absolute;inset:0;pointer-events:none;opacity:.5;
            background-image:radial-gradient(rgba(255,255,255,.09) 1px,transparent 1px);background-size:22px 22px;
            -webkit-mask-image:linear-gradient(180deg,#000 0%,transparent 75%);mask-image:linear-gradient(180deg,#000 0%,transparent 75%)}
        .auth-page .auth-aside-glow{position:absolute;right:-120px;top:38%;width:340px;height:340px;border-radius:50%;background:radial-gradient(circle,rgba(44,201,170,.22),transparent 65%);filter:blur(10px);pointer-events:none}
        .auth-page .auth-aside > *:not(.auth-aside-glow){position:relative}
        .auth-page .auth-aside-brand{display:flex;align-items:center;gap:12px;color:#fff;font-size:18px;font-weight:600;letter-spacing:-.01em}
        .auth-page .auth-aside-brand:hover{text-decoration:none}
        .auth-page .auth-aside-body{max-width:480px}
        .auth-page .auth-aside-eyebrow{display:inline-block;margin-bottom:18px;padding:4px 12px;border:1px solid rgba(44,201,170,.35);border-radius:999px;background:rgba(44,201,170,.1);color:var(--a-accent);font-size:12px;font-weight:600;letter-spacing:.06em;text-transform:uppercase}
        .auth-page .auth-aside-title{margin:0 0 38px;color:#fff;font-size:36px;line-height:1.15;font-weight:600;letter-spacing:-.03em;text-wrap:balance}
        .auth-page .auth-aside-title em{font-style:normal;background:linear-gradient(90deg,#5eead4,#2cc9aa);-webkit-background-clip:text;background-clip:text;color:transparent}
        .auth-page .auth-aside-points{display:grid;gap:12px;margin:0;padding:0;list-style:none}
        .auth-page .auth-aside-points li{display:flex;align-items:center;gap:14px;padding:14px 16px;border:1px solid rgba(255,255,255,.07);border-radius:12px;background:rgba(255,255,255,.03);transition:background .2s,border-color .2s}
        .auth-page .auth-aside-points li:hover{background:rgba(255,255,255,.06);border-color:rgba(44,201,170,.3)}
        .auth-page .auth-aside-points strong{display:block;color:#fff;font-weight:600}
        .auth-page .auth-aside-points small{display:block;margin-top:1px;color:#9fb1aa;font-size:13px}
        .auth-page .auth-aside-icon{display:grid;place-items:center;flex:none;width:40px;height:40px;border-radius:10px;background:rgba(44,201,170,.14);color:var(--a-accent)}
        .auth-page .auth-aside-note{display:flex;align-items:center;gap:8px;margin:0;color:#9fb1aa;font-size:13px}

        /* ── Form column ── */
        .auth-page .auth-main{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:20px;padding:32px 16px;
            background:radial-gradient(600px 300px at 50% 0%,color-mix(in srgb,var(--a-primary) 8%,transparent),transparent 70%)}
        .auth-page .auth-card{position:relative;width:100%;max-width:440px;padding:36px 32px;background:var(--a-surface);border:1px solid var(--a-line);border-radius:18px;
            box-shadow:0 1px 2px rgba(23,33,30,.04),0 24px 48px -24px rgba(23,33,30,.25);animation:authIn .45s cubic-bezier(.2,.7,.2,1) both}
        .auth-page .auth-card::before{content:"";position:absolute;inset:0 0 auto 0;height:3px;border-radius:18px 18px 0 0;background:linear-gradient(90deg,var(--a-primary),var(--a-accent))}
        @keyframes authIn{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:none}}
        @media (prefers-reduced-motion:reduce){.auth-page .auth-card{animation:none}.auth-page *{transition:none!important}}

        .auth-page .auth-brand{display:flex;justify-content:center;margin-bottom:22px}
        .auth-page .auth-brand a{display:flex;align-items:center;gap:10px;color:var(--a-text);font-weight:600;font-size:17px}
        .auth-page .auth-brand a:hover{text-decoration:none}
        .auth-page .auth-head{margin-bottom:6px}
        .auth-page .auth-title{margin:0;text-align:center;font-size:26px;font-weight:600;letter-spacing:-.025em}
        .auth-page .auth-subtitle{margin:8px 0 0;text-align:center;color:var(--a-muted);font-size:14px}
        .auth-page .mt-4{margin-top:16px}
        .auth-page .mt-5{margin-top:26px}
        .auth-page .alert{margin-bottom:0;padding:11px 14px;border:1px solid color-mix(in srgb,currentColor 35%,transparent);border-inline-start-width:4px;border-radius:10px;font-size:13px;font-weight:500}
        .auth-page .alert-success{color:var(--a-ok);background:color-mix(in srgb,var(--a-ok) 8%,var(--a-surface))}
        .auth-page .alert-error{color:var(--a-bad);background:color-mix(in srgb,var(--a-bad) 8%,var(--a-surface))}
        .auth-page .auth-footer-line{color:var(--a-muted);font-size:12px;text-align:center}

        /* ── Form ── */
        .auth-page form{margin-top:4px}
        .auth-page .form-group{margin-bottom:18px}
        .auth-page .form-label{display:block;margin-bottom:7px;font-size:13px;font-weight:600}
        .auth-page .form-control{width:100%;height:46px;padding:0 14px;border:1px solid var(--a-line);border-radius:10px;background:var(--a-surface-2);color:var(--a-text);font:inherit;transition:border-color .15s,box-shadow .15s,background .15s}
        .auth-page .form-control::placeholder{color:var(--a-muted);opacity:.7}
        .auth-page .form-control:hover{border-color:color-mix(in srgb,var(--a-text) 22%,var(--a-line))}
        .auth-page .form-control:focus{outline:none;background:var(--a-surface);border-color:var(--a-primary);box-shadow:0 0 0 4px color-mix(in srgb,var(--a-primary) 18%,transparent)}
        .auth-page .form-control[aria-invalid="true"]{border-color:var(--a-bad);box-shadow:0 0 0 4px color-mix(in srgb,var(--a-bad) 12%,transparent)}
        /* Show/Hide button created by resources/js/forms.js */
        .auth-page .password-field{display:block;position:relative;width:100%}
        .auth-page .password-field .form-control{display:block;padding-right:80px}
        .auth-page .password-reveal{position:absolute;top:50%;right:6px;bottom:auto;left:auto;transform:translateY(-50%);width:auto;min-width:0;height:34px;margin:0;padding:0 12px;border:0;border-radius:7px;background:transparent;box-shadow:none;color:var(--a-primary);font:inherit;font-size:13px;font-weight:600;line-height:34px;cursor:pointer;transition:background .15s}
        .auth-page .password-reveal:hover{background:color-mix(in srgb,var(--a-primary) 10%,transparent)}
        .auth-page .password-reveal:focus-visible{outline:2px solid var(--a-primary);outline-offset:0}
        .auth-page .auth-actions{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px 16px;margin-bottom:22px;font-size:13px}
        .auth-page .form-check{display:flex;align-items:center;gap:8px;color:var(--a-muted);cursor:pointer}
        .auth-page .form-check input{width:16px;height:16px;margin:0;accent-color:var(--a-primary);cursor:pointer}
        .auth-page .form-check input:focus-visible{outline:2px solid var(--a-primary);outline-offset:2px}
        .auth-page .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:46px;padding:0 18px;border:1px solid var(--a-line);border-radius:10px;font:inherit;font-weight:600;cursor:pointer;transition:transform .12s,box-shadow .15s,background .15s,border-color .15s,filter .15s}
        .auth-page .btn:active{transform:translateY(1px)}
        .auth-page .btn:disabled{opacity:.65;cursor:wait}
        .auth-page .btn-block{width:100%}
        .auth-page .btn-primary{background:var(--a-primary);border-color:var(--a-primary-dk);color:var(--a-ink);box-shadow:0 1px 2px rgba(0,0,0,.12),0 8px 16px -10px color-mix(in srgb,var(--a-primary) 85%,transparent)}
        .auth-page .btn-primary:hover{background:var(--a-primary-dk);text-decoration:none}
        .auth-page .btn-primary:focus-visible,.auth-page .btn-outline:focus-visible{outline:2px solid var(--a-primary);outline-offset:2px}
        .auth-page .btn-outline{background:var(--a-surface);color:var(--a-text)}
        .auth-page .btn-outline:hover{border-color:var(--a-primary);background:color-mix(in srgb,var(--a-primary) 6%,var(--a-surface));text-decoration:none}
        .auth-page .form-error{margin-top:6px;color:var(--a-bad);font-size:13px}

        /* ── Passkey, social login and sample users ── */
        .auth-page .auth-divider{display:flex;align-items:center;gap:12px;margin:22px 0;color:var(--a-muted);font-size:13px}
        .auth-page .auth-divider::before,.auth-page .auth-divider::after{content:"";flex:1;height:1px;background:var(--a-line)}
        .auth-page .auth-passkey .btn-outline svg{color:var(--a-primary)}
        .auth-page .social-buttons{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:10px}
        .auth-page .auth-footer{margin-top:26px;text-align:center;color:var(--a-muted);font-size:13px}
        .auth-page .auth-footer a{font-weight:600}
        .auth-page .sample-users{margin-top:26px;padding:16px;border:1px dashed var(--a-line);border-radius:12px;background:var(--a-surface-2)}
        .auth-page .sample-users-title{display:flex;align-items:center;gap:8px;margin:0 0 12px;font-size:13px;font-weight:600}
        .auth-page .sample-user{display:flex;flex-direction:column;gap:2px;width:100%;margin-bottom:8px;padding:10px 12px;border:1px solid var(--a-line);border-radius:10px;background:var(--a-surface);color:var(--a-text);font:inherit;font-size:13px;font-weight:600;text-align:start;cursor:pointer;transition:border-color .15s,background .15s}
        .auth-page .sample-user:last-child{margin-bottom:0}
        .auth-page .sample-user:hover{border-color:var(--a-primary);background:color-mix(in srgb,var(--a-primary) 5%,var(--a-surface))}
        .auth-page .sample-user:focus-visible{outline:2px solid var(--a-primary);outline-offset:2px}
        .auth-page .sample-user-credentials{color:var(--a-muted);font-size:12px;font-weight:400;overflow-wrap:anywhere}

        @media (min-width:992px){
            .auth-page.auth-split{grid-template-columns:minmax(0,1.05fr) minmax(0,1fr)}
            .auth-page .auth-aside{display:flex}
            .auth-page .auth-brand{display:none}
        }
        @media (max-width:991px){
            /* 16px evita el zoom automático de iOS al enfocar un campo */
            .auth-page .form-control{font-size:16px}
        }
        @media (max-width:480px){
            .auth-page .auth-card{padding:28px 20px;border-radius:14px}
            .auth-page .auth-title{font-size:23px}
        }
        .auth-page .skip-link{position:absolute;inset-inline-start:12px;top:-60px;z-index:100;padding:8px 14px;border-radius:8px;background:var(--a-primary);color:var(--a-ink);font-weight:600;transition:top .15s}
        .auth-page .skip-link:focus{top:12px;text-decoration:none}
        /* ── Tamaño uniforme de campos (independiente de las clases del componente de campo) ── */
        .auth-page .auth-card{max-width:460px}
        .auth-page .auth-card form input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]):not([type="submit"]):not([type="button"]),
        .auth-page .auth-card form select,
        .auth-page .auth-card form textarea{display:block;width:100%;height:46px;padding:0 14px;border:1px solid var(--a-line);border-radius:10px;background:var(--a-surface-2);color:var(--a-text);font:inherit;font-size:15px;line-height:1.4;transition:border-color .15s,box-shadow .15s,background .15s}
        .auth-page .auth-card form textarea{height:auto;padding:12px 14px}
        .auth-page .auth-card form input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]):focus,
        .auth-page .auth-card form select:focus,.auth-page .auth-card form textarea:focus{outline:none;background:var(--a-surface);border-color:var(--a-primary);box-shadow:0 0 0 4px color-mix(in srgb,var(--a-primary) 18%,transparent)}
        .auth-page .auth-card form label:not(.form-check){display:block;margin:0 0 7px;font-size:13px;font-weight:600;line-height:1.4}
        .auth-page .auth-card form .password-field{display:block;position:relative;width:100%}
        .auth-page .auth-card form .password-field input{padding-right:84px}
        .auth-page .auth-card form > div:not(.auth-actions){margin-bottom:18px}
        .auth-page .auth-card form .btn{height:48px;font-size:15px}
        @media (max-width:991px){
            .auth-page .auth-card form input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
            .auth-page .auth-card form select,.auth-page .auth-card form textarea{font-size:16px}
        }
        /* ── Panel lateral fijo y compacto en pantallas de poca altura ── */
        @media (min-width:992px){
            .auth-page .auth-aside{position:sticky;top:0;align-self:start;height:100vh;overflow-y:auto;scrollbar-width:none}
            .auth-page .auth-aside::-webkit-scrollbar{display:none}
        }
        @media (min-width:992px) and (max-height:820px){
            .auth-page .auth-aside{gap:18px;padding:28px 44px}
            .auth-page .auth-aside-eyebrow{margin-bottom:12px}
            .auth-page .auth-aside-title{margin-bottom:20px;font-size:30px}
            .auth-page .auth-aside-points{gap:8px}
            .auth-page .auth-aside-points li{gap:12px;padding:10px 14px}
            .auth-page .auth-aside-icon{width:34px;height:34px}
            .auth-page .auth-aside-points small{font-size:12.5px;line-height:1.4}
            .auth-page .auth-main{padding:20px 16px}
            .auth-page .auth-card{padding:28px 28px}
            .auth-page .auth-card form > div:not(.auth-actions){margin-bottom:14px}
            .auth-page .auth-card form input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]){height:44px}
            .auth-page .auth-card form .btn{height:46px}
        }
        @media (min-width:992px) and (max-height:640px){
            .auth-page .auth-aside-note{display:none}
            .auth-page .auth-aside-points small{display:none}
        }
    </style>
</head>
<body>
<div class="auth-page auth-split">
    <a class="skip-link" href="#content">Skip to content</a>

    {{-- ============ PANEL LATERAL (solo escritorio) ============ --}}
    <aside class="auth-aside" aria-label="{{ config('app.name') }}">
        <span class="auth-aside-glow" aria-hidden="true"></span>

        <a class="auth-aside-brand" href="{{ url('/') }}" aria-label="{{ config('app.name') }}">
            <span class="brand-icon" role="img" aria-label="{{ config('app.name') }}"></span>
            <span>{{ config('app.name') }}</span>
        </a>

        <div class="auth-aside-body">
            <span class="auth-aside-eyebrow">{{ __('views.auth.aside.eyebrow') }}</span>
            <h2 class="auth-aside-title">{{ __('views.auth.aside.title', ['app' => config('app.name')]) }} <em>{{ __('views.auth.aside.title_em') }}</em></h2>

            <ul class="auth-aside-points">
                <li>
                    <span class="auth-aside-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                    </span>
                    <div>
                        <strong>{{ __('views.auth.aside.areas') }}</strong>
                        <small>{{ __('views.auth.aside.areas_text') }}</small>
                    </div>
                </li>
                <li>
                    <span class="auth-aside-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 4 5v6c0 5 3.4 8.6 8 11 4.6-2.4 8-6 8-11V5z"/><path d="m9 12 2 2 4-4"/></svg>
                    </span>
                    <div>
                        <strong>{{ __('views.auth.aside.roles') }}</strong>
                        <small>{{ __('views.auth.aside.roles_text') }}</small>
                    </div>
                </li>
                <li>
                    <span class="auth-aside-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 4 14h6l-1 8 9-12h-6z"/></svg>
                    </span>
                    <div>
                        <strong>{{ __('views.auth.aside.flash') }}</strong>
                        <small>{{ __('views.auth.aside.flash_text') }}</small>
                    </div>
                </li>
                <li>
                    <span class="auth-aside-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/></svg>
                    </span>
                    <div>
                        <strong>{{ __('views.auth.aside.repair') }}</strong>
                        <small>{{ __('views.auth.aside.repair_text') }}</small>
                    </div>
                </li>
            </ul>
        </div>

        <p class="auth-aside-note">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
            {{ __('views.auth.aside.secure') }}
        </p>
    </aside>

    {{-- ============ COLUMNA DEL FORMULARIO ============ --}}
    <main class="auth-main" id="content">
        <div class="auth-card">

            {{-- Marca visible solo en móvil --}}
            <div class="auth-brand">
                <a href="{{ url('/') }}" aria-label="{{ config('app.name') }}">
                    <span class="brand-icon" role="img" aria-label="{{ config('app.name') }}"></span>
                    <span>{{ config('app.name') }}</span>
                </a>
            </div>

            <div class="auth-head">
                <h1 class="auth-title">Log in</h1>
                <p class="auth-subtitle">Enter your details to access your account</p>
            </div>

            @if(session('status'))
                <div class="alert alert-success mt-4" role="status" aria-live="polite">{{ session('status') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error mt-4" role="alert">{{ session('error') }}</div>
            @endif

            <div class="mt-5">
                    <form method="POST" action="{{ route('login') }}" data-busy="Please wait..." novalidate>
        @csrf
        <div class="form-group">
            <label class="form-label" for="email">Email</label>
            <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" inputmode="email" autocapitalize="none" spellcheck="false" required autofocus
                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <div class="form-error" id="email-error">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input class="form-control" id="password" type="password" name="password" placeholder="••••••••" autocomplete="current-password" required
                   @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
            @error('password')
                <div class="form-error" id="password-error">{{ $message }}</div>
            @enderror
        </div>
        <div class="auth-actions">
            <label class="form-check">
                <input type="checkbox" name="remember" @checked(old('remember'))> Remember me
            </label>
            <a href="{{ route('password.request') }}">Forgot your password?</a>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Log in</button>
    </form>

    {{-- Shown by resources/js/passkeys.js when the browser supports passkeys. --}}
    <div class="auth-passkey" hidden>
        <div class="auth-divider">or</div>
        <button type="button" class="btn btn-outline btn-block" data-passkey-login data-error="Could not sign in with a passkey.">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="7.5" cy="15.5" r="4.5" />
                <path d="M10.7 12.3 21 2m-5 5 3 3m-6 0 2 2" />
            </svg>
            Sign in with a passkey
        </button>
        <div class="form-error" role="alert" data-passkey-error hidden></div>
    </div>

    @php($socialProviders = \App\Http\Controllers\Auth\SocialLoginController::configuredProviders())

    @if($socialProviders)
        <div class="auth-divider">or continue with</div>
        <div class="social-buttons">
            @foreach($socialProviders as $provider)
                <a class="btn btn-outline" href="{{ route('social.redirect', [$provider]) }}">{{ ucfirst($provider) }}</a>
            @endforeach
        </div>
    @endif

    @if(config('auth.users.registration'))
        <div class="auth-footer">
            Don't have an account? <a href="{{ route('register') }}">Sign up</a>
        </div>
    @endif

    @if(config('app.show_sample_users'))
        <div class="sample-users">
            <p class="sample-users-title"><span class="chip">Demo</span> Sample users</p>
            @foreach(config('app.sample_users') as $sample)
                <button type="button" class="sample-user" data-sample-email="{{ $sample['email'] }}" data-sample-password="{{ $sample['password'] }}" data-copied="Copied">
                    <span>{{ \Illuminate\Support\Str::headline(\Illuminate\Support\Str::afterLast($sample['label'], '.')) }}</span>
                    <span class="sample-user-credentials"><code>{{ $sample['email'] }}</code> / <code>{{ $sample['password'] }}</code></span>
                </button>
            @endforeach
        </div>
    @endif
            </div>
        </div>

        <p class="auth-footer-line">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
    </main>
</div>
</body>
</html>