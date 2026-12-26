@php
    $hu = auth()->user();
    $hName = $hu->username ?: $hu->name;
    $fallbackAvatar = 'https://ui-avatars.com/api/?name=' . urlencode($hName) . '&background=3B82F6&color=fff';
    $avatarUrl = $hu->photos ? asset('storage/' . $hu->photos) : $fallbackAvatar;
@endphp

<style>
.topbar {
    position: sticky;
    top: 0;
    z-index: 1030;
    height: var(--g4-topbar-h);
    box-sizing: content-box;
    display: flex;
    align-items: center;
    gap: 16px;
    padding: env(safe-area-inset-top, 0px) 20px 0;
    background: linear-gradient(180deg, var(--g4-bg) 0%, var(--g4-bg-2) 100%);
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    box-shadow: 0 4px 24px rgba(0, 0, 0, 0.12);
    color: var(--g4-text);
    font-family: "Inter", "Helvetica Neue", Roboto, Arial, sans-serif;
}

.topbar-left {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    flex: 1;
}

.topbar-right {
    display: flex;
    align-items: center;
    gap: 6px;
}

/* Breadcrumbs */
.topbar-left nav,
.topbar-left .breadcrumb,
.topbar-left ol {
    min-width: 0;
    margin: 0;
    padding: 0;
    list-style: none;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    font-size: 13px;
    color: var(--g4-muted);
    background: transparent;
}

.topbar-left a {
    color: var(--g4-muted);
    text-decoration: none;
    transition: color 0.15s ease;
}
.topbar-left a:hover { color: var(--g4-strong, #fff); }
.topbar-left .active,
.topbar-left li:last-child { color: var(--g4-strong, #fff); font-weight: 500; }

/* Botones icono */
.topbar .sidebar-toggle,
.topbar .tb-btn {
    width: 38px;
    height: 38px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 0;
    border-radius: var(--g4-radius);
    background: transparent;
    color: var(--g4-muted);
    cursor: pointer;
    transition: background 0.15s ease, color 0.15s ease;
}

.topbar .sidebar-toggle:hover,
.topbar .tb-btn:hover {
    background: rgba(255, 255, 255, 0.08);
    color: var(--g4-strong, #fff);
}

.topbar .sidebar-toggle:focus-visible,
.topbar .tb-btn:focus-visible,
.topbar .palette-button:focus-visible,
.topbar .guided-tour:focus-visible,
.topbar .repo-badge:focus-visible,
.topbar .user-menu summary:focus-visible,
.topbar .menu-item:focus-visible {
    outline: 2px solid var(--g4-accent);
    outline-offset: 2px;
}

/* Paleta de comandos */
.topbar .palette-button {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    min-width: 240px;
    height: 38px;
    padding: 0 10px 0 12px;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: var(--g4-radius);
    background: rgba(255, 255, 255, 0.04);
    color: var(--g4-muted);
    font: inherit;
    font-size: 13px;
    cursor: pointer;
    transition: border-color 0.15s ease, background 0.15s ease, color 0.15s ease;
}

.topbar .palette-button:hover {
    border-color: var(--g4-accent);
    background: var(--g4-accent-soft);
    color: var(--g4-strong, #fff);
}

.topbar .palette-label { flex: 1; text-align: start; }

.topbar .palette-button kbd {
    font: inherit;
    font-size: 11px;
    padding: 2px 6px;
    border-radius: 6px;
    border: 1px solid rgba(255, 255, 255, 0.12);
    background: rgba(0, 0, 0, 0.2);
    color: var(--g4-muted);
}

/* Repo badge */
.topbar .repo-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 34px;
    padding: 0 12px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 999px;
    color: var(--g4-text);
    text-decoration: none;
    font-size: 12.5px;
    font-weight: 600;
    transition: background 0.15s ease, border-color 0.15s ease;
}

.topbar .repo-badge:hover {
    background: var(--g4-accent-soft);
    border-color: var(--g4-accent-line);
    color: var(--g4-strong, #fff);
}

.topbar .repo-badge-count {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    padding-inline-start: 8px;
    border-inline-start: 1px solid rgba(255, 255, 255, 0.12);
    color: #f0c75e;
}

/* Tour */
.topbar .guided-tour {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 34px;
    padding: 0 12px;
    border: 0;
    border-radius: var(--g4-radius);
    background: transparent;
    color: var(--g4-muted);
    font: inherit;
    font-size: 13px;
    cursor: pointer;
    transition: background 0.15s ease, color 0.15s ease;
}
.topbar .guided-tour:hover { background: rgba(255, 255, 255, 0.08); color: var(--g4-strong, #fff); }

/* Icono de tema */
.topbar .theme-icon-dark { display: none; }
[data-theme="dark"] .topbar .theme-icon-light { display: none; }
[data-theme="dark"] .topbar .theme-icon-dark { display: block; }

/* Menú de usuario */
.topbar .user-menu { position: relative; }

.topbar .user-menu summary {
    list-style: none;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 4px 12px 4px 4px;
    border: 1px solid rgba(255, 255, 255, 0.05);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.04);
    color: var(--g4-strong, #fff);
    cursor: pointer;
    transition: background 0.15s ease;
}

.topbar .user-menu summary::-webkit-details-marker { display: none; }
.topbar .user-menu summary:hover,
.topbar .user-menu[open] summary { background: rgba(255, 255, 255, 0.09); }

.topbar .user-menu summary img {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid rgba(255, 255, 255, 0.9);
}

.topbar .user-name {
    font-size: 13px;
    font-weight: 600;
    max-width: 140px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.topbar .user-menu summary::after {
    content: "";
    width: 6px;
    height: 6px;
    border-inline-end: 2px solid var(--g4-muted);
    border-bottom: 2px solid var(--g4-muted);
    transform: rotate(45deg) translateY(-2px);
    transition: transform 0.2s ease;
}
.topbar .user-menu[open] summary::after { transform: rotate(225deg); }

.topbar .user-menu-panel {
    position: absolute;
    inset-inline-end: 0;
    top: calc(100% + 10px);
    min-width: 230px;
    padding: 6px;
    background: var(--g4-bg);
    border: 1px solid var(--g4-line);
    border-radius: 12px;
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.35);
    animation: g4-pop 0.15s ease;
    z-index: 1050;
}

@keyframes g4-pop {
    from { opacity: 0; transform: translateY(-6px) scale(0.98); }
    to   { opacity: 1; transform: none; }
}

.topbar .menu-item {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 12px;
    border: 0;
    border-radius: var(--g4-radius);
    background: transparent;
    color: var(--g4-text);
    font: inherit;
    font-size: 13.5px;
    font-weight: 500;
    text-align: start;
    text-decoration: none;
    cursor: pointer;
    transition: background 0.15s ease, color 0.15s ease;
}

.topbar .menu-item svg { color: var(--g4-muted); }
.topbar .menu-item:hover { background: var(--g4-hover); color: var(--g4-strong, #fff); }
.topbar .menu-item:hover svg { color: var(--g4-accent); }

.topbar #logout-form {
    margin: 4px 0 0;
    padding-top: 4px;
    border-top: 1px solid var(--g4-line);
}
.topbar #logout-form .menu-item:hover { background: rgba(231, 76, 60, 0.18); color: #ff7b6b; }
.topbar #logout-form .menu-item:hover svg { color: #ff7b6b; }

/* Responsive */
@media (max-width: 991px) {
    .topbar { padding-inline: 12px; gap: 8px; }
    .topbar .palette-button { min-width: 0; width: 38px; padding: 0; justify-content: center; }
    .topbar .palette-label,
    .topbar .palette-button kbd,
    .topbar .tour-label,
    .topbar .repo-badge-label,
    .topbar .user-name { display: none; }
    .topbar .user-menu summary { padding-inline-end: 8px; }
}

@media (max-width: 575px) {
    .topbar .repo-badge { display: none; }
}

@media (prefers-reduced-motion: reduce) {
    .topbar .user-menu-panel { animation: none; }
    .topbar * { transition: none !important; }
}

/* Gana a las reglas de app.scss (fondo claro, margen superior) solo en la cabecera.
   Los botones ya no llevan .btn, así que no hacen falta más !important. */
.main > header.topbar {
    position: sticky;
    top: 0 !important;
    margin: 0 !important;
    height: var(--g4-topbar-h);
    background: linear-gradient(180deg, var(--g4-bg) 0%, var(--g4-bg-2) 100%) !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
    box-shadow: 0 4px 24px rgba(0, 0, 0, 0.12) !important;
    color: var(--g4-text) !important;
}
</style>

<header class="topbar">
    <div class="topbar-left">
        <button class="sidebar-toggle" type="button" aria-label="{{ __('views.backend.section.header.toggle_menu') }}" aria-controls="sidebar" aria-expanded="false">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        @if(Breadcrumbs::exists())
            {!! Breadcrumbs::render() !!}
        @endif
    </div>

    <button class="palette-button" type="button" data-open-palette aria-keyshortcuts="Control+K Meta+K">
        <x-icon name="search" />
        <span class="palette-label">{{ __('views.palette.title') }}</span>
        <kbd data-kbd>Ctrl K</kbd>
    </button>

    <div class="topbar-right">
        @if(config('app.repository_badge') && config('app.repository'))
            @php($stars = app(\App\Support\RepositoryStars::class)->count())
            <a class="repo-badge" href="{{ config('app.repository') }}" target="_blank" rel="noopener noreferrer"
               aria-label="{{ $stars === null ? __('views.backend.section.header.repository') : trans_choice('views.backend.section.header.repository_stars', $stars, ['count' => $stars]) }} {{ __('views.common.opens_new_tab') }}">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.013 8.013 0 0016 8c0-4.42-3.58-8-8-8z"/></svg>
                <span class="repo-badge-label" aria-hidden="true">GitHub</span>
                @if($stars !== null)
                    <span class="repo-badge-count" aria-hidden="true"><svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.5l2.9 6.1 6.6.8-4.9 4.6 1.3 6.6L12 17.3l-5.9 3.3 1.3-6.6L2.5 9.4l6.6-.8z"/></svg>{{ \App\Support\RepositoryStars::short($stars) }}</span>
                @endif
            </a>
        @endif

        @hasstack('tour')
            <button class="guided-tour" type="button">
                <x-icon name="tour" />
                <span class="tour-label">{{ __('views.welcome.guide') }}</span>
            </button>
        @endif

        <button class="tb-btn theme-toggle" type="button" aria-label="{{ __('views.backend.section.header.toggle_theme') }}" title="{{ __('views.backend.section.header.toggle_theme') }}" aria-pressed="false">
            <svg class="theme-icon-light" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
            <svg class="theme-icon-dark" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </button>

        <details class="user-menu">
            <summary>
                <img src="{{ $avatarUrl }}" alt="" width="32" height="32" onerror="this.onerror=null;this.src='{{ $fallbackAvatar }}'">
                <span class="user-name" title="{{ $hName }}">{{ $hName }}</span>
                <span class="visually-hidden">, {{ __('views.backend.section.header.account') }}</span>
            </summary>
            <div class="user-menu-panel">
                <a class="menu-item" href="{{ route('account') }}">
                    <x-icon name="users" width="14" height="14" />
                    {{ __('views.account.nav') }}
                </a>
                @if(config('protection.enabled'))
                    <a class="menu-item" href="{{ route('protection.membership') }}">
                        <x-icon name="star" width="14" height="14" />
                        {{ __('views.membership.title') }}
                    </a>
                @endif
                <form method="POST" action="{{ route('logout') }}" id="logout-form">
                    @csrf
                    <button type="submit" class="menu-item">
                        <x-icon name="logout" width="14" height="14" />
                        {{ __('views.backend.section.header.menu_0') }}
                    </button>
                </form>
            </div>
        </details>
    </div>
</header>

@push('scripts')
<script>
(function () {
    // Atajo según plataforma
    var k = document.querySelector('[data-kbd]');
    if (k && /Mac|iPhone|iPad/i.test(navigator.userAgent)) k.textContent = '⌘K';

    // Menú de usuario: cerrar con clic fuera o Esc
    var menu = document.querySelector('.topbar .user-menu');
    if (menu) {
        document.addEventListener('click', function (e) {
            if (menu.open && !menu.contains(e.target)) menu.open = false;
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && menu.open) {
                menu.open = false;
                menu.querySelector('summary').focus();
            }
        });
    }

    // Botón del sidebar: sincronizar aria-expanded
    var toggle = document.querySelector('.topbar .sidebar-toggle');
    var sidebar = document.getElementById('sidebar');
    if (toggle && sidebar) {
        toggle.addEventListener('click', function () {
            setTimeout(function () {
                toggle.setAttribute('aria-expanded', sidebar.classList.contains('open') ? 'true' : 'false');
            }, 0);
        });
    }

    // Botón de tema: sincronizar aria-pressed
    var theme = document.querySelector('.topbar .theme-toggle');
    if (theme) {
        var sync = function () {
            theme.setAttribute('aria-pressed', document.documentElement.dataset.theme === 'dark' ? 'true' : 'false');
        };
        sync();
        theme.addEventListener('click', function () { setTimeout(sync, 0); });
    }
})();
</script>
@endpush