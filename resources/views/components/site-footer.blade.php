<footer class="site-footer">
    <div class="container">
        <div class="footer-top">
            <a href="{{ route('home') }}" aria-label="EFORGE home">
                <img src="{{ asset('images/eforge-logo.png') }}" alt="EFORGE" width="172" height="32" loading="lazy">
            </a>
            <nav aria-label="Footer navigation">
                <a href="{{ route('shop.index') }}">Shop</a>
                <a href="{{ route('home') }}#compare">Compare</a>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('contact') }}">Contact</a>
            </nav>
        </div>
        <div class="footer-grid">
            <div>
                @include('components.opening-hours')
                <div class="footer-social">
                    <a href="https://www.youtube.com/@eforgebikes">YouTube</a>
                    <a href="https://www.tiktok.com/@eforgebikes">TikTok</a>
                </div>
            </div>
            @foreach(config('showrooms') as $branch => $store)
                <section class="footer-store">
                    @unless(request()->routeIs('contact'))
                        @include('components.showroom-photo')
                    @endunless
                    <h2><a href="{{ route('contact') }}#{{ $branch }}">{{ $store['name'] }}</a></h2>
                    @include('components.showroom-links')
                    <div class="footer-social">
                        <a href="https://www.facebook.com/{{ $store['social'] }}" aria-label="Facebook {{ strtoupper($branch) }}">Facebook</a>
                        <a href="https://instagram.com/{{ $store['social'] }}" aria-label="Instagram {{ strtoupper($branch) }}">Instagram</a>
                    </div>
                </section>
            @endforeach
            @isset($errors)
                @include('components.enquiry')
            @endisset
        </div>
        <div class="footer-bottom">
            <span>Electric Mobility Store — Academic Project</span>
            <a href="{{ route('admin.login') }}">Administrator sign in</a>
        </div>
    </div>
</footer>
