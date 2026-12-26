<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(strtok(app()->getLocale(), '_-'), config('app.rtl_locales', []), true) ? 'rtl' : 'ltr' }}" data-theme="light" data-server-theme="@yield('theme')">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>
<link rel="icon" href="{{ asset('favicon.ico') }}">
<meta name="theme-color" content="#f6f5f1" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="#0c1513" media="(prefers-color-scheme: dark)">

{{-- Aplica el tema guardado, el del usuario o el del sistema antes de pintar --}}
<script>
(function () {
    var d = document.documentElement, theme;
    try { theme = localStorage.getItem('theme'); } catch (e) {}
    theme = theme || d.getAttribute('data-server-theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    d.setAttribute('data-theme', theme === 'dark' ? 'dark' : 'light');
})();
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

{{-- Si compilas el SCSS de Gentelella, añade aquí: @vite('resources/css/app.scss') --}}
@stack('head')
@stack('styles')
</head>
<body @yield('body_attributes')>

@includeIf('partials.impersonation')

{{-- Page --}}
@yield('page')

{{-- Scripts --}}
@stack('scripts')

@includeIf('partials.ga')
</body>
</html>