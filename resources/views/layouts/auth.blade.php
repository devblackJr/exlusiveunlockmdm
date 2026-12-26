@extends('layouts.app')

@push('head')
    @vite('resources/js/forms.js')
@endpush

@section('page')
    <main class="auth-page auth-split">
        {{-- Side panel: only visible on wide screens. --}}
        <aside class="auth-aside" aria-label="{{ config('app.name') }}">
            <span class="auth-aside-glow" aria-hidden="true"></span>

            <a class="auth-aside-brand" href="{{ url('/') }}">
                <span class="brand-icon" aria-hidden="true">{{ mb_substr(config('app.name'), 0, 1) }}</span>
                <span>{{ config('app.name') }}</span>
            </a>

            <div class="auth-aside-body">
                <span class="auth-aside-eyebrow">Device management</span>
                <p class="auth-aside-title">Take control of your devices with <em>{{ config('app.name') }}</em></p>
                <ul class="auth-aside-points">
                    <li>
                        <span class="auth-aside-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/></svg></span>
                        <span><strong>Everything in one place</strong><small>Devices, flashing, and secure unlocks.</small></span>
                    </li>
                    <li>
                        <span class="auth-aside-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/></svg></span>
                        <span><strong>Multi-Brand support</strong><small>New security patches supported.</small></span>
                    </li>
                    @if(config('protection.enabled'))
                        <li>
                            <span class="auth-aside-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="15" r="4"/><path d="m11 12 9-9M16 7l3 3"/></svg></span>
                            <span><strong>Plans and licenses</strong><small>Check the status of your plan.</small></span>
                        </li>
                    @endif
                </ul>
            </div>

            <p class="auth-aside-note">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                Secure connection
            </p>
        </aside>

        <div class="auth-main">
            <div class="auth-card">
                <div class="auth-brand">
                    <a href="{{ url('/') }}">
                        <span class="brand-icon" aria-hidden="true">{{ mb_substr(config('app.name'), 0, 1) }}</span>
                        <span class="brand-name">{{ config('app.name') }}</span>
                    </a>
                </div>

                <header class="auth-head">
                    <h1 class="auth-title">@yield('title')</h1>
                    @hasSection('subtitle')
                        <p class="auth-subtitle">@yield('subtitle')</p>
                    @endif
                </header>

                @if (session('status'))
                    <div class="alert alert-success mt-4" role="status">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    {{-- Not escaped: auth.notconfirmed contains a link. Messages come from the language files. --}}
                    <div class="alert alert-error mt-4" role="alert"><div class="alert-body">{!! $errors->first() !!}</div></div>
                @endif

                <div class="mt-5">
                    @yield('content')
                </div>
            </div>
            @include('partials.footer', ['class' => 'auth-footer-line'])
        </div>
    </main>
@endsection