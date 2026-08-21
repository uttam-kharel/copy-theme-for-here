<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    x-data="{ theme: localStorage.getItem('theme') ?? 'light' }"
    x-bind:class="theme === 'dark' ? 'dark' : ''"
    x-init="$watch('theme', value => {
        document.documentElement.classList.toggle('dark', value === 'dark');
        localStorage.setItem('theme', value);
    })"
    x-on:toggle-theme.window="theme = theme === 'dark' ? 'light' : 'dark'">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#046095" />
    <title>{{ $title ?? config('app.name') }}</title>
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}" />
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon" />
    <link rel="manifest" href="{{ asset('site.webmanifest') }}" />
    <script>
        (function () {
            var theme = localStorage.getItem('theme');
            if (theme === 'dark') document.documentElement.classList.add('dark');
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="flex min-h-dvh flex-col">
    <a href="#main-content" class="skip-link">Skip to main content</a>
    {{ $slot }}
    <x-website.notification-popup />
    <x-website.ui-kit />
    <x-website.search-modal />
    <x-website.newsletter-banner />
    <x-website.whatsapp-widget />
    @stack('scripts')
    @livewireScripts
</body>

</html>
