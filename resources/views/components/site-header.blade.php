@php
    $user = auth()->user();
    $accountLabel = $user ? ($user->isAdmin() ? 'Workspace' : 'My account') : 'Sign in';
    $accountRoute = $user ? ($user->isAdmin() ? 'admin.dashboard' : 'account') : 'login';
    $cartCount = app(App\Services\Cart\SessionCart::class)->unitCount();
@endphp
<header class="site-header" data-header>
    <div class="header-inner">
        <a class="header-logo" href="{{ route('home') }}" aria-label="EFORGE — Electric Mobility Store, home">
            <img src="{{ asset('images/eforge-logo.png') }}" alt="EFORGE" width="484" height="90">
        </a>
        <button class="menu-toggle" type="button" data-menu-toggle aria-controls="primary-navigation" aria-expanded="false" aria-label="Open navigation">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </button>
        <nav id="primary-navigation" class="site-nav" aria-label="Primary navigation" data-navigation>
            <a href="{{ route('shop.index') }}" @if(request()->routeIs('shop.*','products.show')) aria-current="page" @endif>Shop</a>
            <a href="{{ route('home') }}#compare">Compare</a>
            <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>About</a>
            <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
        </nav>
        <div class="header-actions">
            <a class="header-icon" href="{{ route($accountRoute) }}" aria-label="{{ $accountLabel }}" title="{{ $accountLabel }}">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true">
                    <circle cx="12" cy="6.5" r="4.5"/>
                    <path d="M4 22c.6-5.2 3.6-8 8-8s7.4 2.8 8 8"/>
                </svg>
            </a>
            <a class="header-icon" href="{{ route('cart.index') }}" aria-label="Cart ({{ $cartCount }})" title="Cart ({{ $cartCount }})"
               @if(request()->routeIs('cart.*')) aria-current="page" @endif>
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true">
                    <path d="M5.6 7.5h12.8a2 2 0 0 1 2 1.8l.9 10.4a2 2 0 0 1-2 2.2H4.7a2 2 0 0 1-2-2.2l.9-10.4a2 2 0 0 1 2-1.8Z"/>
                    <path d="M8 10V6a4 4 0 0 1 8 0v4"/>
                </svg>
                @if($cartCount > 0)
                    <span class="header-count" aria-hidden="true">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
                @endif
            </a>
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="header-cta" type="submit">Sign out</button>
                </form>
            @else
                <a class="header-cta" href="{{ route('register') }}">Create account</a>
            @endauth
        </div>
    </div>
</header>
