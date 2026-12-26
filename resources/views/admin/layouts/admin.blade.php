@php
    $serverTheme = in_array(auth()->user()?->theme_mode, ['light', 'dark'], true) ? auth()->user()->theme_mode : '';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(strtok(app()->getLocale(), '_-'), config('app.rtl_locales', []), true) ? 'rtl' : 'ltr' }}" data-theme="light" data-server-theme="{{ $serverTheme }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="color-scheme" content="light dark">
<meta name="theme-color" id="theme-color" content="#1f2d3d">
<title>@hasSection('title')@yield('title') · @endif{{ config('app.name') }}</title>
<link rel="icon" href="{{ asset('favicon.ico') }}">

<script>
(function () {
    var d = document.documentElement;
    var colors = { light: '#1f2d3d', dark: '#0f1720' };
    var valid = function (t) { return t === 'light' || t === 'dark' ? t : null; };
    function sync() {
        var t = d.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
        d.style.colorScheme = t;
        var m = document.getElementById('theme-color');
        if (m) m.setAttribute('content', colors[t]);
    }
    var stored = null;
    try { stored = valid(localStorage.getItem('theme')); } catch (e) {}
    var mq = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;
    var theme = stored || valid(d.getAttribute('data-server-theme')) || (mq && mq.matches ? 'dark' : 'light');
    d.setAttribute('data-theme', theme);
    sync();
    new MutationObserver(sync).observe(d, { attributes: true, attributeFilter: ['data-theme'] });

    // Si el usuario no eligió tema, seguir el del sistema en vivo
    if (mq && mq.addEventListener && !stored && !valid(d.getAttribute('data-server-theme'))) {
        mq.addEventListener('change', function (e) {
            var s = null;
            try { s = localStorage.getItem('theme'); } catch (x) {}
            if (!s) d.setAttribute('data-theme', e.matches ? 'dark' : 'light');
        });
    }
})();
</script>

@vite(['resources/css/app.scss', 'resources/js/admin.js'])
@stack('meta')
@stack('head')
@stack('styles')

<style>
/* =========================================================
   SISTEMA DE DISEÑO COMPARTIDO (sidebar + header + contenido)
   Única fuente de variables --g4-*
   ========================================================= */
:root {
    /* Estructura */
    --g4-w: 244px;
    --g4-mini-w: 72px;
    --g4-topbar-h: 60px;
    --g4-radius: 10px;
    --g4-radius-lg: 14px;

    /* Chrome oscuro (sidebar + topbar) */
    --g4-bg: #1f2d3d;
    --g4-bg-2: #172433;
    --g4-bg-dark: #121d2a;

    /* Acento: cambia solo estas 4 líneas para cambiar todo el color */
    --g4-accent: #3b82f6;
    --g4-accent-hover: #2563eb;
    --g4-accent-soft: rgba(59, 130, 246, 0.16);
    --g4-accent-line: rgba(59, 130, 246, 0.40);

    --g4-text: #dfe6ee;
    --g4-muted: #8fa1b4;
    --g4-line: #34475b;
    --g4-hover: rgba(255, 255, 255, 0.06);

    /* Contenido */
    --g4-page: #f1f4f8;
    --g4-surface: #ffffff;
    --g4-border: #e1e7ee;
    --g4-ink: #243447;
    --g4-ink-muted: #6b7c8f;
    --g4-shadow: 0 1px 2px rgba(16, 24, 40, 0.05), 0 4px 16px rgba(16, 24, 40, 0.05);
}

[data-theme="dark"] {
    --g4-bg: #0f1720;
    --g4-bg-2: #0b1119;
    --g4-bg-dark: #080d13;
    --g4-line: #243241;
    --g4-hover: rgba(255, 255, 255, 0.05);

    --g4-accent: #60a5fa;
    --g4-accent-hover: #3b82f6;
    --g4-accent-soft: rgba(96, 165, 250, 0.16);
    --g4-accent-line: rgba(96, 165, 250, 0.40);

    --g4-page: #0a1017;
    --g4-surface: #101a25;
    --g4-border: #223142;
    --g4-ink: #e3ebf2;
    --g4-ink-muted: #8fa1b4;
    --g4-shadow: 0 1px 2px rgba(0, 0, 0, 0.4), 0 4px 16px rgba(0, 0, 0, 0.3);
}

body {
    background: var(--g4-page);
    color: var(--g4-ink);
    font-family: "Inter", "Helvetica Neue", Roboto, Arial, sans-serif;
}

/* Skip link */
.skip-link {
    position: absolute;
    inset-inline-start: 12px;
    top: -60px;
    z-index: 2000;
    padding: 10px 16px;
    border-radius: var(--g4-radius);
    background: var(--g4-accent);
    color: #fff;
    font-weight: 600;
    text-decoration: none;
    transition: top 0.15s ease;
}
.skip-link:focus { top: 12px; }

/* Estructura principal */
.main {
    min-height: 100vh;
    min-height: 100dvh;
    display: flex;
    flex-direction: column;
}

.page-wrapper {
    flex: 1;
    width: 100%;
    max-width: 1600px;
    margin-inline: auto;
    padding: 24px 24px 32px;
    outline: none;
}

.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 20px;
}

.page-title {
    margin: 0;
    padding-inline-start: 12px;
    border-inline-start: 4px solid var(--g4-accent);
    font-size: 1.4rem;
    font-weight: 650;
    letter-spacing: -0.01em;
    color: var(--g4-ink);
    line-height: 1.2;
}

/* Tarjetas */
.card,
.panel,
.box {
    background: var(--g4-surface);
    border: 1px solid var(--g4-border);
    border-radius: var(--g4-radius-lg);
    box-shadow: var(--g4-shadow);
    color: var(--g4-ink);
}

.card-header,
.panel-heading {
    padding: 14px 18px;
    border-bottom: 1px solid var(--g4-border);
    font-weight: 600;
    background: transparent;
}

.card-body,
.panel-body { padding: 18px; }

/* Tablas */
.table {
    width: 100%;
    border-collapse: collapse;
    color: var(--g4-ink);
}

.table thead th {
    padding: 11px 14px;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    color: var(--g4-ink-muted);
    background: transparent;
    border-bottom: 1px solid var(--g4-border);
    text-align: start;
}

.table tbody td {
    padding: 12px 14px;
    border-bottom: 1px solid var(--g4-border);
    vertical-align: middle;
}

.table tbody tr:hover { background: var(--g4-accent-soft); }

/* Botones */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 8px 14px;
    border-radius: var(--g4-radius);
    font: inherit;
    font-size: 13.5px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
}

.btn-primary {
    background: var(--g4-accent);
    border: 1px solid var(--g4-accent);
    color: #fff;
}
.btn-primary:hover { background: var(--g4-accent-hover); border-color: var(--g4-accent-hover); }

.btn-outline {
    background: transparent;
    border: 1px solid var(--g4-border);
    color: var(--g4-ink);
}
.btn-outline:hover { border-color: var(--g4-accent); color: var(--g4-accent); }

.btn-ghost {
    background: transparent;
    border: 1px solid transparent;
    color: var(--g4-ink-muted);
}
.btn-ghost:hover { background: var(--g4-accent-soft); color: var(--g4-accent); }

.btn:focus-visible { outline: 2px solid var(--g4-accent); outline-offset: 2px; }

/* Formularios */
input[type="text"],
input[type="email"],
input[type="password"],
input[type="number"],
input[type="search"],
input[type="url"],
select,
textarea,
.form-control {
    width: 100%;
    padding: 9px 12px;
    border: 1px solid var(--g4-border);
    border-radius: var(--g4-radius);
    background: var(--g4-surface);
    color: var(--g4-ink);
    font: inherit;
    font-size: 13.5px;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

input:focus,
select:focus,
textarea:focus,
.form-control:focus {
    outline: none;
    border-color: var(--g4-accent);
    box-shadow: 0 0 0 3px var(--g4-accent-soft);
}

@media (max-width: 575px) {
    .page-wrapper { padding: 16px 14px 24px; }
    .page-title { font-size: 1.2rem; }
}

/* =========================================================
   Quita el espacio reservado para el topbar fijo de app.scss
   (la franja blanca sobre el header)
   ========================================================= */
html, body { margin: 0 !important; padding-top: 0 !important; }
.main {
    padding-top: 0 !important;
    margin-top: 0 !important;
    border-top: 0 !important;
}
.main::before { content: none !important; }
.main > header.topbar { top: 0 !important; margin-top: 0 !important; }
.page-wrapper { margin-top: 0 !important; }
</style>
</head>
<body @yield('body_attributes')>

<script>try{if(localStorage.getItem("mini")==="1"&&window.innerWidth>991)document.body.classList.add("mini")}catch(e){}</script>

@includeIf('partials.impersonation')

<a class="skip-link" href="#content">{{ __('views.backend.section.header.skip') }}</a>

@include('admin.sections.navigation')
<div class="scrim" id="scrim"></div>

<div class="main">
    @include('admin.sections.header')

    <main class="page-wrapper" id="content" tabindex="-1">
        @section('page-header')
            <div class="page-header">
                <h1 class="page-title">@yield('title')</h1>
            </div>
        @show

        @include('partials.flash')

        @yield('content')
    </main>

    @include('admin.sections.footer')
</div>

<script type="application/json" id="admin-shell">{!! json_encode([
    'pages' => app(\App\Support\Menu::class)->pages(),
    'labels' => [
        'palette' => [
            'title' => __('views.palette.title'),
            'placeholder' => __('views.palette.placeholder'),
            'empty' => __('views.palette.empty'),
            'actions' => __('views.palette.actions'),
            'theme' => __('views.backend.section.header.toggle_theme'),
            'logout' => __('views.backend.section.header.menu_0'),
        ],
        'confirm' => [
            'title' => __('views.confirm.title'),
            'action' => __('views.admin.users.index.delete'),
            'cancel' => __('views.admin.users.edit.cancel'),
        ],
        'export' => __('views.table.export'),
        'tables' => [
            'search' => __('views.table.search_placeholder'),
            'searchLabel' => __('views.table.search_label'),
            'info' => __('views.table.info'),
            'infoEmpty' => __('views.table.info_empty'),
            'infoFiltered' => __('views.table.info_filtered'),
            'zeroRecords' => __('views.table.zero_records'),
            'emptyTable' => __('views.table.empty'),
            'processing' => __('views.table.processing'),
            'actions' => __('views.admin.users.index.actions'),
        ],
    ],
], JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>

@stack('tour')

<script>
(function () {
    var body = document.body, root = document.documentElement;
    var mq = window.matchMedia('(max-width:991px)');
    var toggle = document.querySelector('.sidebar-toggle');
    var scrim = document.getElementById('scrim');
    var userMenu = document.querySelector('.user-menu');
    var themeBtn = document.querySelector('.theme-toggle');

    function expanded() {
        if (!toggle) return;
        var open = mq.matches ? body.classList.contains('open') : !body.classList.contains('mini');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    window.syncSidebarToggle = expanded;
    expanded();

    if (mq.addEventListener) mq.addEventListener('change', function () { body.classList.remove('open'); expanded(); });

    if (toggle) toggle.addEventListener('click', function () {
        if (mq.matches) body.classList.toggle('open');
        else {
            body.classList.toggle('mini');
            try { localStorage.setItem('mini', body.classList.contains('mini') ? '1' : '0'); } catch (e) {}
        }
        expanded();
    });
    if (scrim) scrim.addEventListener('click', function () { body.classList.remove('open'); expanded(); });

    document.addEventListener('click', function (e) {
        if (userMenu && userMenu.open && !userMenu.contains(e.target)) userMenu.open = false;
    });
    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        if (userMenu && userMenu.open) { userMenu.open = false; userMenu.querySelector('summary').focus(); }
        if (body.classList.contains('open')) { body.classList.remove('open'); expanded(); if (toggle) toggle.focus(); }
    });

    window.setTheme = function (t) {
        t = t === 'dark' ? 'dark' : 'light';
        root.setAttribute('data-theme', t);
        try { localStorage.setItem('theme', t); } catch (e) {}
        if (themeBtn) themeBtn.setAttribute('aria-pressed', t === 'dark' ? 'true' : 'false');
    };
    if (themeBtn) {
        themeBtn.setAttribute('aria-pressed', root.getAttribute('data-theme') === 'dark' ? 'true' : 'false');
        themeBtn.addEventListener('click', function () {
            window.setTheme(root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark');
        });
    }
})();
</script>

@stack('scripts')
</body>
</html>