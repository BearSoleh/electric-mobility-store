<header class="site-header" data-header>
    <div class="header-inner container">
        <a class="wordmark" href="{{ route('home') }}" aria-label="Electric Mobility Store — Academic Demo, home">
            <span>Electric Mobility</span>
            <small>Academic Demo</small>
        </a>
        <button class="menu-toggle" type="button" data-menu-toggle aria-controls="primary-navigation" aria-expanded="false" aria-label="Open navigation">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </button>
        <nav id="primary-navigation" class="site-nav" aria-label="Primary navigation" data-navigation>
            <a href="{{ route('shop.index') }}" @if(request()->routeIs('shop.*','products.show')) aria-current="page" @endif>Shop</a>
            <a href="{{ url('/about') }}" @if(request()->is('about')) aria-current="page" @endif>About</a>
            <a href="{{ route('cart.index') }}" @if(request()->routeIs('cart.*')) aria-current="page" @endif>Cart ({{ app(App\Services\Cart\SessionCart::class)->unitCount() }})</a>
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('account') }}">{{ auth()->user()->isAdmin() ? 'Workspace' : 'My account' }}</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="button button-small button-lime" type="submit">Sign out</button></form>
            @else
                <a href="{{ route('login') }}" @if(request()->routeIs('login')) aria-current="page" @endif>Sign in</a>
                <a class="button button-small button-lime" href="{{ route('register') }}">Create account</a>
            @endauth
        </nav>
    </div>
</header>
