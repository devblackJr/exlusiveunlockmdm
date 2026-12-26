<style>
.sidebar {
    --sb-bg: var(--surface, #ffffff);
    --sb-text: var(--text, #1f2937);
    --sb-muted: var(--text-muted, #6b7280);
    --sb-border: var(--border, #e5e7eb);
    --sb-hover: var(--hover, #f3f4f6);
    --sb-accent: var(--primary, #4f46e5);
    --sb-accent-soft: var(--primary-soft, #eef2ff);

    position: fixed;
    inset: 0 auto 0 0;
    z-index: 40;
    display: flex;
    flex-direction: column;
    width: 260px;
    background: var(--sb-bg);
    color: var(--sb-text);
    border-right: 1px solid var(--sb-border);
    transition: transform .25s ease;
}

@media (prefers-color-scheme: dark) {
    .sidebar {
        --sb-bg: var(--surface, #111827);
        --sb-text: var(--text, #e5e7eb);
        --sb-muted: var(--text-muted, #9ca3af);
        --sb-border: var(--border, #1f2937);
        --sb-hover: var(--hover, #1f2937);
        --sb-accent-soft: var(--primary-soft, #312e81);
    }
}

/* Marca */
.sidebar-brand { padding: 18px 16px; border-bottom: 1px solid var(--sb-border); }
.sidebar-brand a { display: flex; align-items: center; gap: 12px; color: inherit; text-decoration: none; }
.brand-icon {
    display: grid; place-items: center; flex: none;
    width: 36px; height: 36px; border-radius: 10px;
    background: var(--sb-accent); color: #fff; font-weight: 700; font-size: 1.1rem;
}
.brand-name { font-weight: 600; font-size: 1rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

/* Navegación */
.sidebar-nav { flex: 1; overflow-y: auto; padding: 12px 10px; scrollbar-width: thin; }
.nav-group + .nav-group { margin-top: 18px; }
.nav-label {
    padding: 0 12px 6px; font-size: .7rem; font-weight: 600;
    letter-spacing: .08em; text-transform: uppercase; color: var(--sb-muted);
}
.nav-link {
    position: relative; display: flex; align-items: center; gap: 12px;
    padding: 9px 12px; border-radius: 8px; color: var(--sb-muted);
    text-decoration: none; font-size: .925rem; transition: background .15s, color .15s;
}
.nav-link svg { flex: none; width: 18px; height: 18px; }
.nav-link:hover { background: var(--sb-hover); color: var(--sb-text); }
.nav-link:focus-visible { outline: 2px solid var(--sb-accent); outline-offset: 2px; }
.nav-link.active { background: var(--sb-accent-soft); color: var(--sb-accent); font-weight: 600; }
.nav-link.active::before {
    content: ""; position: absolute; left: -10px; top: 8px; bottom: 8px;
    width: 3px; border-radius: 0 3px 3px 0; background: var(--sb-accent);
}
.nav-text { flex: 1; min-width: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.nav-badge {
    min-width: 20px; padding: 1px 7px; border-radius: 999px; text-align: center;
    background: var(--sb-accent); color: #fff; font-size: .7rem; font-weight: 600;
}

/* Usuario */
.sidebar-footer { padding: 12px; border-top: 1px solid var(--sb-border); }
.sidebar-user { display: flex; align-items: center; gap: 10px; }
.avatar { flex: none; width: 36px; height: 36px; border-radius: 50%; object-fit: cover; }
.avatar-initial { display: grid; place-items: center; background: var(--sb-accent-soft); color: var(--sb-accent); font-weight: 600; }
.sidebar-user-info { flex: 1; min-width: 0; line-height: 1.3; }
.sidebar-user-info .name { font-size: .875rem; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.sidebar-user-info .role { font-size: .75rem; color: var(--sb-muted); text-transform: capitalize; }
.sidebar-logout {
    display: grid; place-items: center; width: 34px; height: 34px; border: 0; border-radius: 8px;
    background: transparent; color: var(--sb-muted); cursor: pointer; transition: background .15s, color .15s;
}
.sidebar-logout:hover { background: var(--sb-hover); color: #dc2626; }
.sidebar-logout:focus-visible { outline: 2px solid var(--sb-accent); }

/* Móvil: panel deslizable (añade la clase .open con tu botón de menú) */
@media (max-width: 991px) {
    .sidebar { transform: translateX(-100%); box-shadow: none; }
    .sidebar.open { transform: translateX(0); box-shadow: 0 0 40px rgba(0, 0, 0, .25); }
}

@media (prefers-reduced-motion: reduce) {
    .sidebar, .nav-link, .sidebar-logout { transition: none; }
}
</style>

@php
    $authUser = auth()->user();
    $displayName = $authUser->name ?: $authUser->username;
    $avatarUrl = $authUser->photos ? asset('storage/'.$authUser->photos) : null;
    $appName = config('app.name');
@endphp

<aside class="sidebar" id="sidebar" aria-label="{{ __('views.backend.section.navigation.label') }}">
    <div class="sidebar-brand">
        <a href="{{ url('/') }}" aria-label="{{ $appName }}">
            <span class="brand-icon" aria-hidden="true">{{ mb_strtoupper(mb_substr($appName, 0, 1)) }}</span>
            <span class="brand-name" title="{{ $appName }}">{{ $appName }}</span>
        </a>
    </div>

    {{-- Entries come from config/menu.php --}}
    <nav class="sidebar-nav">
        @foreach(app(\App\Support\Menu::class)->groups() as $group)
            <div class="nav-group" role="group" aria-labelledby="nav-group-{{ $loop->index }}">
                <div class="nav-label" id="nav-group-{{ $loop->index }}">{{ $group['label'] }}</div>
                @foreach($group['items'] as $item)
                    @php($isActive = $item['active'] ?? false)
                    @php($isExternal = $item['external'] ?? false)
                    <a class="nav-link{{ $isActive ? ' active' : '' }}" href="{{ $item['href'] }}"
                       @if($isActive) aria-current="page" @endif
                       @if($isExternal) target="_blank" rel="noopener noreferrer" @endif
                       @if(! empty($item['title'])) title="{{ $item['title'] }}" @endif>
                        <x-icon :name="$item['icon']" />
                        <span class="nav-text">{{ $item['label'] }}</span>
                        @if(! empty($item['badge']))
                            <span class="nav-badge">{{ $item['badge'] }}</span>
                        @endif
                        @if($isExternal)
                            <span class="visually-hidden">{{ __('views.backend.section.navigation.external') }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            @if($avatarUrl)
                <img class="avatar" src="{{ $avatarUrl }}" alt="" width="36" height="36" loading="lazy">
            @else
                <span class="avatar avatar-initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($displayName, 0, 1)) }}</span>
            @endif
            <div class="sidebar-user-info">
                <div class="name" title="{{ $displayName }}">{{ $displayName }}</div>
                <div class="role">{{ $authUser->role }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-logout" title="{{ __('views.backend.section.navigation.logout') }}" aria-label="{{ __('views.backend.section.navigation.logout') }}">
                    <x-icon name="logout" />
                </button>
            </form>
        </div>
    </div>
</aside>