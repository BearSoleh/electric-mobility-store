<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="An academic electric mobility storefront. Discover four mobility categories and create your account.">
    <meta name="theme-color" content="#000000">
    <title>@yield('title', 'Electric Mobility Store — Academic Project')</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="16x16 32x32 48x48">
    <link rel="icon" href="{{ asset('favicon.svg') }}?v=2" type="image/svg+xml" sizes="any">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>
    @include('components.site-header')
    <main id="main" tabindex="-1">
        @if (session('status'))
            <div class="status-message" role="status">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
    @include('components.site-footer')
</body>
</html>
