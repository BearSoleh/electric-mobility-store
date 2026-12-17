<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="An academic electric mobility storefront. Discover four mobility categories and create your demo account.">
    <meta name="theme-color" content="#000000">
    <title>@yield('title', 'Electric Mobility Store — Academic Demo')</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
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
