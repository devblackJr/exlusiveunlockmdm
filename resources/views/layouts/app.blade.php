@extends('layouts.base')

@section('theme', auth()->user()?->theme_mode === 'dark' ? 'dark' : 'light')

@push('head')
<style>
/* ── Identidad: verde tinta y papel cálido alrededor del teal ── */
:root{
  --font:'Instrument Sans',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;

  --primary:#0f7d68; --primary-dk:#0b6655; --primary-lt:rgba(15,125,104,.07);
  --body-bg:#f6f5f1; --bg-surface:#ffffff; --bg-surface-2:#faf9f6;
  --border-color:#e6e3db; --border-color-light:#efede7; --border-translucent:rgba(30,40,35,.08);
  --text:#17211e; --text-secondary:#4d5955; --text-muted:#5c6763;

  --sidebar-bg:#0f1d1a; --sidebar-hover:rgba(255,255,255,.05); --sidebar-active:rgba(44,201,170,.12);
  --sidebar-text:#9fb1aa; --sidebar-text-hover:#dfe9e5; --sidebar-border:rgba(255,255,255,.07);
  --side-accent:#2cc9aa;

  --ok:#15803d; --warn:#b45309; --bad:#b91c1c;
  --btn-ink:#ffffff;

  --shadow-card:0 1px 2px rgba(23,33,30,.04),0 4px 12px -6px rgba(23,33,30,.08);

  --sidebar-w:240px; --sidebar-w-mini:68px; --nav-h:56px;
  --radius-sm:4px; --radius:6px; --radius-lg:10px;
  --fs-small:12px; --fs-body:14px; --fs-card:15px; --fs-section:20px; --fs-page:26px;

  --sb-thumb:#c9c5b9; --sb-thumb-hover:#0f7d68;
  --sb-side-thumb:rgba(255,255,255,.18); --sb-side-hover:#2cc9aa;

  /* Alias que usan las vistas */
  --bg:var(--body-bg); --surface:var(--bg-surface); --ink:var(--text); --muted:var(--text-muted);
  --line:var(--border-color); --accent:var(--primary); --accent-ink:var(--btn-ink);
}
:root[data-theme="dark"]{
  --primary:#2cc9aa; --primary-dk:#1abb9c; --primary-lt:rgba(44,201,170,.12);
  --body-bg:#0c1513; --bg-surface:#131e1b; --bg-surface-2:#101a17;
  --border-color:rgba(255,255,255,.08); --border-color-light:rgba(255,255,255,.05); --border-translucent:rgba(255,255,255,.08);
  --text:#e8eeeb; --text-secondary:#b9c4c0; --text-muted:#9aa8a3;
  --sidebar-bg:#09110f;
  --ok:#4ade80; --warn:#fbbf24; --bad:#f87171;
  --btn-ink:#08201b;
  --shadow-card:0 4px 12px -6px rgba(0,0,0,.5);
  --sb-thumb:#2c3d38; --sb-thumb-hover:#2cc9aa;
  color-scheme:dark;
}

*,*::before,*::after{box-sizing:border-box}
html{height:100%;scrollbar-gutter:stable}
body{margin:0;min-height:100%;background:var(--body-bg);color:var(--text);font:var(--fs-body)/1.55 var(--font);-webkit-font-smoothing:antialiased}
a{color:inherit;text-decoration:none}
button{font:inherit;color:inherit;cursor:pointer}
[hidden]{display:none!important}
::selection{background:color-mix(in srgb,var(--primary) 28%,transparent)}
:focus-visible{outline:2px solid var(--primary);outline-offset:2px}
svg.i{width:18px;height:18px;flex:none;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
code,.mono{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace}
.visually-hidden{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%);white-space:nowrap}
.skip-link{position:absolute;inset-inline-start:12px;top:-60px;z-index:100;padding:8px 14px;border-radius:var(--radius);background:var(--primary);color:var(--btn-ink);font-weight:600;transition:top .15s}
.skip-link:focus{top:12px}
.muted{color:var(--text-muted)}
@media (prefers-reduced-motion:reduce){*{transition:none!important}}

/* ── Scrollbars ── */
html,.menu,.modal .mb,textarea.input,.user-menu-panel{scrollbar-width:thin;scrollbar-color:var(--sb-thumb) transparent}
.menu{scrollbar-color:var(--sb-side-thumb) transparent;overscroll-behavior:contain}
html::-webkit-scrollbar,.modal .mb::-webkit-scrollbar,textarea.input::-webkit-scrollbar{width:10px;height:10px}
html::-webkit-scrollbar-track,.modal .mb::-webkit-scrollbar-track,textarea.input::-webkit-scrollbar-track{background:transparent}
html::-webkit-scrollbar-thumb,.modal .mb::-webkit-scrollbar-thumb,textarea.input::-webkit-scrollbar-thumb{background:var(--sb-thumb);border-radius:99px;border:2px solid var(--body-bg);background-clip:padding-box;transition:background .15s}
.modal .mb::-webkit-scrollbar-thumb,textarea.input::-webkit-scrollbar-thumb{border-color:var(--bg-surface)}
html::-webkit-scrollbar-thumb:hover,.modal .mb::-webkit-scrollbar-thumb:hover,textarea.input::-webkit-scrollbar-thumb:hover{background:var(--sb-thumb-hover);background-clip:padding-box}
html::-webkit-scrollbar-corner{background:transparent}
.menu::-webkit-scrollbar{width:6px}
.menu::-webkit-scrollbar-track{background:transparent}
.menu::-webkit-scrollbar-thumb{background:transparent;border-radius:99px}
.sidebar:hover .menu::-webkit-scrollbar-thumb{background:var(--sb-side-thumb)}
.menu::-webkit-scrollbar-thumb:hover{background:var(--sb-side-hover)}

/* ── Sidebar ── */
.sidebar{
  position:fixed;inset-block:0;inset-inline-start:0;width:var(--sidebar-w);
  display:flex;flex-direction:column;z-index:30;
  color:var(--sidebar-text);
  background:
    radial-gradient(120% 60% at 0% 0%,rgba(44,201,170,.10),transparent 60%),
    linear-gradient(180deg,var(--sidebar-bg) 0%,color-mix(in srgb,var(--sidebar-bg) 88%,#000) 100%);
  border-inline-end:1px solid var(--sidebar-border);
  padding-top:env(safe-area-inset-top,0px);
  transition:width .2s,transform .2s;
}

/* Brand */
.sidebar .brand{display:flex;align-items:center;height:var(--nav-h);padding:0 18px;flex:none;color:#fff;position:relative}
.sidebar .brand::after{content:"";position:absolute;inset-inline:18px;bottom:0;height:1px;background:linear-gradient(90deg,var(--sidebar-border),transparent)}
.sidebar .brand img{display:block;height:38px;width:auto;max-width:150px;object-fit:contain}

/* Workspace chip */
.workspace-label{
  display:flex;align-items:center;gap:8px;margin:14px 14px 4px;padding:7px 10px;
  font-size:11px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;white-space:nowrap;
  color:var(--sidebar-text-hover);background:rgba(255,255,255,.04);
  border:1px solid var(--sidebar-border);border-radius:var(--radius);
}
.tiny-square{width:7px;height:7px;border-radius:2px;background:var(--side-accent);box-shadow:0 0 8px var(--side-accent);flex:none}

/* Nav */
.menu{flex:1;overflow-y:auto;padding:6px 10px 12px}
.nav-label{display:block;margin:20px 12px 6px;font-size:10.5px;font-weight:600;color:color-mix(in srgb,var(--sidebar-text) 70%,transparent);letter-spacing:.1em;text-transform:uppercase;white-space:nowrap}
.nav-label:first-child{margin-top:12px}

.nav-link{
  position:relative;display:flex;align-items:center;gap:12px;height:40px;padding:0 12px;margin-bottom:2px;
  border-radius:var(--radius);color:var(--sidebar-text);font-weight:500;white-space:nowrap;
  transition:background .15s,color .15s;
}
.nav-link .icon{width:19px;height:19px;flex:none;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;transition:transform .18s,color .15s}
.nav-link:hover{background:var(--sidebar-hover);color:var(--sidebar-text-hover)}
.nav-link:hover .icon{transform:translateX(2px)}
.nav-link:focus-visible{outline:2px solid var(--side-accent);outline-offset:-2px}

.nav-link.active{
  color:#fff;
  background:linear-gradient(90deg,rgba(44,201,170,.18),rgba(44,201,170,.04));
}
.nav-link.active .icon{color:var(--side-accent)}
.nav-link.active::before{
  content:"";position:absolute;inset-inline-start:-10px;top:8px;bottom:8px;width:3px;
  border-radius:0 3px 3px 0;background:var(--side-accent);box-shadow:0 0 12px var(--side-accent);
}
[dir="rtl"] .nav-link.active::before{border-radius:3px 0 0 3px}

/* Items aún no disponibles */
.nav-link.is-soon{opacity:.55;cursor:not-allowed}
.nav-link.is-soon:hover{background:transparent;color:var(--sidebar-text)}
.nav-link.is-soon:hover .icon{transform:none}
.nav-badge{
  margin-inline-start:auto;padding:1px 7px;border-radius:999px;font-size:10px;font-weight:600;letter-spacing:.04em;text-transform:uppercase;
  color:var(--side-accent);background:rgba(44,201,170,.10);border:1px solid rgba(44,201,170,.25);
}

/* Bottom */
.sidebar-bottom{margin-top:auto;padding:12px 14px;border-top:1px solid var(--sidebar-border);font-size:12px;display:flex;flex-direction:column;gap:8px;flex:none}
.sidebar-bottom a{
  display:flex;align-items:center;gap:8px;padding:8px 10px;border-radius:var(--radius);
  color:var(--sidebar-text-hover);font-weight:500;white-space:nowrap;transition:background .15s,color .15s;
}
.sidebar-bottom a:hover{background:var(--sidebar-hover);color:#fff}
.sidebar-bottom .icon{width:17px;height:17px;flex:none;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.sidebar-bottom .small-icon{width:14px;height:14px;margin-inline-start:auto;opacity:.6}
.api-status{display:flex;align-items:center;gap:8px;padding:0 10px;color:var(--sidebar-text);white-space:nowrap}
.connection-dot{position:relative;width:7px;height:7px;border-radius:50%;background:var(--side-accent);flex:none}
.connection-dot::after{content:"";position:absolute;inset:-3px;border-radius:50%;border:1px solid var(--side-accent);opacity:.5;animation:pulse 2s ease-out infinite}
@keyframes pulse{from{transform:scale(.6);opacity:.6}to{transform:scale(1.6);opacity:0}}
@media (prefers-reduced-motion:reduce){.connection-dot::after{animation:none}}

/* Tarjeta de usuario */
.sidebar-user{
  display:flex;align-items:center;gap:6px;margin:0 10px 12px;padding:8px;flex:none;
  border:1px solid var(--sidebar-border);border-radius:var(--radius-lg);background:rgba(255,255,255,.03);
  color:var(--sidebar-text-hover);white-space:nowrap;
}
.sidebar-user:hover{background:var(--sidebar-hover)}
.su-link{display:flex;align-items:center;gap:10px;min-width:0;flex:1;padding:2px;border-radius:var(--radius)}
.sidebar-user .avatar{background:var(--side-accent);color:#08201b;box-shadow:0 0 0 2px rgba(44,201,170,.25)}
.su-info{min-width:0;line-height:1.25}
.su-info b{display:block;font-weight:600;font-size:13px;overflow:hidden;text-overflow:ellipsis}
.su-info small{display:block;font-size:11.5px;color:var(--sidebar-text)}
.su-logout{display:grid;place-items:center;width:30px;height:30px;border:0;border-radius:var(--radius);background:transparent;color:var(--sidebar-text);flex:none}
.su-logout:hover{background:rgba(248,113,113,.14);color:#f87171}
.sidebar-user form{display:contents}

.main{margin-inline-start:var(--sidebar-w);transition:margin .2s;min-height:100vh;display:flex;flex-direction:column}

/* Modo mini (escritorio) */
body.mini .sidebar{width:var(--sidebar-w-mini)}
body.mini .main{margin-inline-start:var(--sidebar-w-mini)}
body.mini .nav-link span,body.mini .nav-badge,body.mini .su-info,body.mini .su-logout,
body.mini .workspace-label span:last-child,body.mini .sidebar-bottom a span,body.mini .api-status span:last-child,
body.mini .sidebar-bottom .small-icon{display:none}
body.mini .sidebar .brand{justify-content:center;padding-inline:0}
body.mini .sidebar .brand img{height:30px}
body.mini .workspace-label{justify-content:center;margin-inline:10px;padding-inline:0}
body.mini .sidebar-user{justify-content:center;margin-inline:10px;padding:6px 0}
body.mini .su-link{justify-content:center;flex:none}
body.mini .nav-link{justify-content:center;padding:0}
body.mini .nav-link.active::before{inset-inline-start:-10px}
body.mini .nav-label{height:1px;margin:12px 14px;background:var(--sidebar-border);font-size:0;overflow:hidden}
body.mini .sidebar-bottom{align-items:center;padding-inline:10px}
body.mini .sidebar-bottom a,body.mini .api-status{justify-content:center;padding-inline:0}
.scrim{display:none}

/* ── Topbar ── */
.topbar{position:sticky;top:0;z-index:20;height:calc(var(--nav-h) + env(safe-area-inset-top,0px));padding:env(safe-area-inset-top,0px) 20px 0;display:flex;align-items:center;gap:10px;background:color-mix(in srgb,var(--bg-surface) 85%,transparent);backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);border-bottom:1px solid var(--border-color)}
.icon-btn{display:grid;place-items:center;width:36px;height:36px;border:0;border-radius:var(--radius);background:transparent;color:var(--text-secondary)}
.icon-btn:hover{background:var(--primary-lt);color:var(--text)}
.topbar-left{display:flex;align-items:center;gap:8px;min-width:0;flex:1}
.breadcrumb{display:flex;align-items:center;gap:8px;margin:0;padding:0;list-style:none;overflow:hidden;white-space:nowrap;font-size:13px;color:var(--text-muted)}
.breadcrumb li+li::before{content:"/";margin-inline-end:8px;opacity:.5}
.breadcrumb li[aria-current]{color:var(--text);font-weight:600;overflow:hidden;text-overflow:ellipsis}

.avatar{width:30px;height:30px;border-radius:50%;background:var(--primary);color:var(--btn-ink);display:grid;place-items:center;font-weight:700;font-size:12px;overflow:hidden;flex:none}
.avatar img{width:100%;height:100%;object-fit:cover}

.user-menu{position:relative}
.user-menu summary{display:flex;align-items:center;gap:8px;cursor:pointer;list-style:none;font-size:13px;font-weight:500;color:var(--text);padding:4px 8px;border-radius:var(--radius)}
.user-menu summary::-webkit-details-marker{display:none}
.user-menu summary:hover{background:var(--primary-lt)}
.user-menu-panel{position:absolute;inset-inline-end:0;top:calc(100% + 8px);min-width:190px;padding:4px;background:var(--bg-surface);border:1px solid var(--border-color);border-radius:var(--radius-lg);box-shadow:0 8px 24px rgba(15,22,35,.14);z-index:60;display:flex;flex-direction:column}
.menu-item{display:flex;align-items:center;gap:8px;width:100%;padding:8px 10px;border:0;border-radius:var(--radius);background:transparent;white-space:nowrap;text-align:start;color:var(--text)}
.menu-item:hover{background:var(--primary-lt)}
.user-menu-panel form{display:contents}
.user-menu-panel hr{border:0;border-top:1px solid var(--border-color);margin:4px 0}

/* ── Contenido ── */
.content{flex:1;width:100%;padding:24px 24px 32px;max-width:1360px;margin:0 auto}
h1{margin:0;font-size:var(--fs-page);line-height:1.2;font-weight:600;letter-spacing:-.02em;color:var(--text)}
h2{margin:0;font-size:var(--fs-card);line-height:1.3;font-weight:600;color:var(--text)}
.page-head{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:22px}
.page-head p,.page-subtitle{margin:4px 0 0;color:var(--text-muted);max-width:68ch}

.panel,.card{background:var(--bg-surface);border:1px solid var(--border-color);border-radius:var(--radius-lg);box-shadow:var(--shadow-card);min-width:0}
.panel-h{padding:14px 20px;border-bottom:1px solid var(--border-color-light);display:flex;align-items:center;justify-content:space-between;gap:12px}
.panel-h h2{font-size:var(--fs-card);font-weight:600}
.panel-b{padding:20px}

.tag,.chip{display:inline-flex;align-items:center;padding:1px 9px;border-radius:999px;font-size:var(--fs-small);font-weight:600;line-height:1.7;white-space:nowrap;border:1px solid color-mix(in srgb,currentColor 35%,transparent);background:color-mix(in srgb,currentColor 9%,transparent)}
.chip{color:var(--text-secondary);font-weight:500}
.t-ok{color:var(--ok)} .t-warn{color:var(--warn)} .t-bad{color:var(--bad)} .t-muted{color:var(--text-muted)}
.hint{color:var(--text-muted);font-size:var(--fs-small)}

/* ── Botones y formularios ── */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:36px;padding:0 14px;border-radius:var(--radius);border:1px solid var(--border-color);background:var(--bg-surface);color:var(--text);font-weight:500;white-space:nowrap;transition:background .15s,border-color .15s,filter .15s}
.btn:hover{background:var(--bg-surface-2);border-color:color-mix(in srgb,var(--text) 18%,var(--border-color))}
.btn-primary{background:var(--primary);border-color:var(--primary);color:var(--btn-ink)}
.btn-primary:hover{background:var(--primary-dk);border-color:var(--primary-dk)}
.btn-danger{color:var(--bad);border-color:color-mix(in srgb,var(--bad) 55%,var(--border-color))}
.btn-danger:hover{background:var(--bad);border-color:var(--bad);color:#fff}
.btn-sm{height:30px;padding:0 10px;font-size:13px}
.btn:disabled{opacity:.6;cursor:not-allowed}
.field{margin-bottom:16px}
.lbl{display:block;margin-bottom:6px;font-size:13px;font-weight:600;color:var(--text)}
.input{width:100%;height:40px;padding:0 12px;border:1px solid var(--border-color);border-radius:var(--radius);background:var(--bg-surface);color:var(--text);font:inherit}
:root[data-theme="dark"] .input{background:var(--bg-surface-2)}
textarea.input{height:auto;padding:10px 12px;resize:vertical}
.input::placeholder{color:var(--text-muted);opacity:.85}
.input:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px color-mix(in srgb,var(--primary) 22%,transparent)}
.input[readonly],.input:disabled{opacity:.7;cursor:not-allowed;background:var(--bg-surface-2)}
.input.is-bad{border-color:var(--bad)}
.err{color:var(--bad);font-size:var(--fs-small);margin-top:4px}
.alert{padding:11px 16px;border-radius:var(--radius);border:1px solid color-mix(in srgb,currentColor 40%,transparent);border-inline-start-width:4px;margin-bottom:16px;font-weight:500}
.alert-ok{color:var(--ok);background:color-mix(in srgb,var(--ok) 8%,var(--bg-surface))}
.alert-bad{color:var(--bad);background:color-mix(in srgb,var(--bad) 8%,var(--bg-surface))}

/* ── Footer ── */
.footer{display:flex;flex-wrap:wrap;gap:8px 24px;justify-content:space-between;padding:14px 24px;border-top:1px solid var(--border-color);color:var(--text-muted);font-size:var(--fs-small)}

@media (max-width:991px){
  .sidebar{transform:translateX(-100%);width:var(--sidebar-w)!important}
  [dir="rtl"] .sidebar{transform:translateX(100%)}
  body.open .sidebar{transform:none}
  body.open .scrim{display:block;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:25}
  .main,body.mini .main{margin-inline-start:0}

  /* Restaura el sidebar completo en móvil aunque esté en modo mini */
  body.mini .nav-link span,body.mini .su-info,body.mini .workspace-label span:last-child,
  body.mini .sidebar-bottom a span,body.mini .api-status span:last-child{display:revert}
  body.mini .nav-badge{display:inline-flex}
  body.mini .su-logout{display:grid}
  body.mini .sidebar-bottom .small-icon{display:block}
  body.mini .sidebar .brand{justify-content:flex-start;padding-inline:18px}
  body.mini .sidebar .brand img{height:38px}
  body.mini .workspace-label{justify-content:flex-start;margin-inline:14px;padding-inline:10px}
  body.mini .sidebar-user{justify-content:flex-start;margin-inline:10px;padding:8px}
  body.mini .su-link{justify-content:flex-start;flex:1}
  body.mini .nav-link{justify-content:flex-start;padding:0 12px}
  body.mini .nav-label{height:auto;margin:20px 12px 6px;background:none;font-size:10.5px;overflow:visible}
  body.mini .sidebar-bottom{align-items:stretch;padding-inline:14px}
  body.mini .sidebar-bottom a,body.mini .api-status{justify-content:flex-start;padding-inline:10px}

  .content{padding:18px 14px 28px}
  .user-menu .user-name{display:none}
}
</style>
@endpush

@section('page')
@auth
@php($navName = auth()->user()->username ?: (auth()->user()->name ?: auth()->user()->email))
@php($roleName = ucfirst(str_replace('_', ' ', auth()->user()->role)))

<script>try{if(localStorage.getItem("mini")==="1"&&window.innerWidth>991)document.body.classList.add("mini")}catch(e){}</script>

<a class="skip-link" href="#content">Skip to content</a>

{{-- Sprite SVG de iconos --}}
<svg xmlns="http://www.w3.org/2000/svg" style="display:none" aria-hidden="true">
  <symbol id="i-grid" viewBox="0 0 24 24"><path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z"/></symbol>
  <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
  <symbol id="i-bolt" viewBox="0 0 24 24"><path d="M13 2 4 14h6l-1 8 9-12h-6z"/></symbol>
  <symbol id="i-credit" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></symbol>
  <symbol id="i-key" viewBox="0 0 24 24"><circle cx="8" cy="15" r="4"/><path d="m11 12 9-9M17 6l3 3"/></symbol>
  <symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c.8-4 4-6 8-6s7.2 2 8 6"/></symbol>
  <symbol id="i-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/></symbol>
  <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
  <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 2 4 5v6c0 5 3.4 8.6 8 11 4.6-2.4 8-6 8-11V5z"/></symbol>
  <symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></symbol>
  <symbol id="i-moon" viewBox="0 0 24 24"><path d="M21 13A9 9 0 1 1 11 3a7 7 0 0 0 10 10z"/></symbol>
  <symbol id="i-logout" viewBox="0 0 24 24"><path d="M15 4h4a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-4M10 8l-4 4 4 4M6 12h11"/></symbol>
  <symbol id="i-history" viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l3 2"/></symbol>
  <symbol id="i-login" viewBox="0 0 24 24"><path d="M15 4h4a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-4M10 8l4 4-4 4M14 12H4"/></symbol>
  <symbol id="i-id" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="11" r="2.5"/><path d="M5.5 17c.6-2 2.1-3 3.5-3s2.9 1 3.5 3M15 9h3M15 13h3"/></symbol>
  <symbol id="i-device" viewBox="0 0 24 24"><rect x="2" y="4" width="14" height="10" rx="2"/><path d="M6 18h6M9 14v4"/><rect x="17" y="9" width="5" height="11" rx="1.5"/><path d="M19.5 17h.01"/></symbol>
</svg>

{{-- ============ SIDEBAR ============ --}}
<aside class="sidebar" id="panel-sidebar" aria-label="Main navigation">

  <a class="brand" href="{{ route('user.dashboard') }}">
    <img src="{{ asset('resource/logo.png') }}" width="118" height="58" alt="{{ config('app.name') }}">
  </a>

  <div class="workspace-label"><span class="tiny-square"></span><span>User workspace</span></div>

  <nav class="menu" aria-label="Panel menu">
    <span class="nav-label">Workspace</span>

    <a href="{{ route('user.dashboard') }}" title="Overview"
       class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}"
       @if(request()->routeIs('user.dashboard')) aria-current="page" @endif>
      <svg class="icon" aria-hidden="true"><use href="#i-grid"></use></svg><span>Overview</span>
    </a>

    <a href="{{ route('user.history') }}" title="Operation history"
       class="nav-link {{ request()->routeIs('user.history*') ? 'active' : '' }}"
       @if(request()->routeIs('user.history*')) aria-current="page" @endif>
      <svg class="icon" aria-hidden="true"><use href="#i-history"></use></svg><span>Operation history</span>
    </a>

    <a href="{{ route('user.lastlogin') }}" title="Last login"
       class="nav-link {{ request()->routeIs('user.lastlogin*') ? 'active' : '' }}"
       @if(request()->routeIs('user.lastlogin*')) aria-current="page" @endif>
      <svg class="icon" aria-hidden="true"><use href="#i-login"></use></svg><span>Last Login</span>
    </a>

    <a href="{{ route('user.devices') }}" title="Device history"
       class="nav-link {{ request()->routeIs('user.devices*') ? 'active' : '' }}"
       @if(request()->routeIs('user.devices*')) aria-current="page" @endif>
      <svg class="icon" aria-hidden="true"><use href="#i-device"></use></svg><span>Device History</span>
    </a>

    <span class="nav-label">Access</span>

  <a href="{{ route('user.enrollment') }}" title="Enrollment"
   class="nav-link {{ request()->routeIs('user.enrollment*') ? 'active' : '' }}"
   @if(request()->routeIs('user.enrollment*')) aria-current="page" @endif>
  <svg class="icon" aria-hidden="true"><use href="#i-shield"></use></svg><span>Enrollment</span>
</a>

<a href="#" title="API keys" class="nav-link">
  <svg class="icon" aria-hidden="true"><use href="#i-key"></use></svg><span>API keys</span>
</a>
    <span class="nav-label">Account</span>

    <a href="{{ route('user.profile') }}" title="My account"
       class="nav-link {{ request()->routeIs('profile*') ? 'active' : '' }}"
       @if(request()->routeIs('profile*')) aria-current="page" @endif>
      <svg class="icon" aria-hidden="true"><use href="#i-id"></use></svg><span>My account</span>
    </a>
  </nav>

  <div class="sidebar-bottom">
    <a href="{{ url('/') }}" title="View site">
      <svg class="icon" aria-hidden="true"><use href="#i-globe"></use></svg><span>View site</span>
      <svg class="icon small-icon" aria-hidden="true"><use href="#i-arrow"></use></svg>
    </a>
    <div class="api-status" title="JSON API · v1"><span class="connection-dot"></span><span>JSON API · v1</span></div>
  </div>

  <div class="sidebar-user">
    <a class="su-link" href="{{ route('user.profile') }}" title="{{ $navName }}">
      <span class="avatar">
        @if(auth()->user()->photos)
          <img src="{{ asset('storage/' . auth()->user()->photos) }}" alt="">
        @else
          {{ strtoupper(mb_substr($navName, 0, 2)) }}
        @endif
      </span>
      <span class="su-info"><b>{{ $navName }}</b><small>{{ $roleName }}</small></span>
    </a>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button class="su-logout" type="submit" aria-label="Log out" title="Log out">
        <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-logout"></use></svg>
      </button>
    </form>
  </div>
</aside>
<div class="scrim" id="scrim"></div>

<div class="main">

  {{-- ============ TOPBAR ============ --}}
  <header class="topbar">
    <div class="topbar-left">
      <button class="icon-btn" id="toggle" aria-label="Toggle menu"><svg class="i" viewBox="0 0 24 24"><use href="#i-menu"></use></svg></button>
      <ol class="breadcrumb">
        <li>{{ config('app.name') }}</li>
        <li aria-current="page">@yield('title', 'Dashboard')</li>
      </ol>
    </div>

    <button class="icon-btn" id="theme" aria-label="Toggle theme"><svg class="i" viewBox="0 0 24 24"><use href="#i-moon"></use></svg></button>

    <details class="user-menu" id="userMenu">
      <summary>
        <span class="avatar">
          @if(auth()->user()->photos)
            <img src="{{ asset('storage/' . auth()->user()->photos) }}" alt="">
          @else
            {{ strtoupper(mb_substr($navName, 0, 2)) }}
          @endif
        </span>
        <span class="user-name">{{ $navName }}</span>
      </summary>
      <div class="user-menu-panel">
        <a class="menu-item" href="{{ route('user.profile') }}">
          <svg class="i" viewBox="0 0 24 24"><use href="#i-user"></use></svg> My profile
        </a>
        <hr>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="menu-item" type="submit">
            <svg class="i" viewBox="0 0 24 24"><use href="#i-logout"></use></svg> Log out
          </button>
        </form>
      </div>
    </details>
  </header>

  <main class="content" id="content">
    @if(session('status'))
      <div class="alert alert-ok" role="status">{{ session('status') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-bad" role="alert">{{ session('error') }}</div>
    @endif

    @yield('content')
  </main>

  <footer class="footer">
    <span>{{ config('app.name') }}</span>
    <span>&copy; {{ date('Y') }} All rights reserved</span>
  </footer>
</div>

<script>
(function(){
  var body=document.body,mq=window.matchMedia("(max-width:991px)");
  document.getElementById("toggle").addEventListener("click",function(){
    if(mq.matches){body.classList.toggle("open")}
    else{body.classList.toggle("mini");try{localStorage.setItem("mini",body.classList.contains("mini")?"1":"0")}catch(e){}}
  });
  document.getElementById("scrim").addEventListener("click",function(){body.classList.remove("open")});

  var um=document.getElementById("userMenu");
  document.addEventListener("click",function(e){if(!um.contains(e.target))um.removeAttribute("open")});
  document.addEventListener("keydown",function(e){if(e.key==="Escape"){um.removeAttribute("open");body.classList.remove("open")}});

  var root=document.documentElement;
  window.setTheme=function(n){
    root.setAttribute("data-theme",n);
    try{localStorage.setItem("theme",n)}catch(e){}
    var r=document.querySelector('input[name="theme_mode"][value="'+n+'"]');
    if(r)r.checked=true;
  };
  document.getElementById("theme").addEventListener("click",function(){
    window.setTheme(root.getAttribute("data-theme")==="dark"?"light":"dark");
  });
})();
</script>
@endauth
@endsection