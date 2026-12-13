<nav class="ti-navbar" id="tiNavbar" aria-label="Main navigation">
    <div class="ti-navbar-inner">
        <a href="/" class="ti-navbar-brand" @if(request()->is('/')) aria-current="page" @endif>
            <span class="ti-navbar-brand-badge" aria-hidden="true">T</span>
            <span>Training Institute</span>
        </a>

        <button
            type="button"
            class="ti-navbar-toggle"
            id="tiNavbarToggle"
            aria-label="Toggle navigation menu"
            aria-expanded="false"
            aria-controls="tiNavbarMenu"
        >
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <line x1="4" y1="7" x2="20" y2="7"></line>
                <line x1="4" y1="12" x2="20" y2="12"></line>
                <line x1="4" y1="17" x2="20" y2="17"></line>
            </svg>
        </button>

        <div class="ti-navbar-links" id="tiNavbarMenu">
            <a
                href="/"
                class="ti-navbar-link {{ request()->is('/') ? 'is-active' : '' }}"
                @if(request()->is('/')) aria-current="page" @endif
            >Home</a>

            @guest
                <a
                    href="{{ route('register') }}"
                    class="ti-navbar-link {{ request()->routeIs('register') ? 'is-active' : '' }}"
                    @if(request()->routeIs('register')) aria-current="page" @endif
                >Register</a>

                <a
                    href="{{ route('login') }}"
                    class="ti-navbar-link {{ request()->routeIs('login') ? 'is-active' : '' }}"
                    @if(request()->routeIs('login')) aria-current="page" @endif
                >Login</a>
            @endguest

            @auth
                <a
                    href="{{ route('dashboard') }}"
                    class="ti-navbar-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}"
                    @if(request()->routeIs('dashboard')) aria-current="page" @endif
                >Dashboard</a>

                <a
                    href="{{ route('courses.index') }}"
                    class="ti-navbar-link {{ request()->routeIs('courses.*') ? 'is-active' : '' }}"
                    @if(request()->routeIs('courses.*')) aria-current="page" @endif
                >Courses</a>

                <a
                    href="{{ route('students.index') }}"
                    class="ti-navbar-link {{ request()->routeIs('students.*') ? 'is-active' : '' }}"
                    @if(request()->routeIs('students.*')) aria-current="page" @endif
                >Students</a>
            @endauth
        </div>

        @auth
            <div class="ti-navbar-right">
                <span class="ti-navbar-user">
                    <span class="ti-navbar-avatar" aria-hidden="true">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                    <span>{{ Auth::user()->name }}</span>
                </span>

                <form action="{{ route('logout') }}" method="POST" class="ti-navbar-logout-form">
                    @csrf
                    <button type="submit" class="ti-navbar-logout">Logout</button>
                </form>
            </div>
        @endauth
    </div>
</nav>

<script>
    (function () {
        var toggle = document.getElementById('tiNavbarToggle');
        var navbar = document.getElementById('tiNavbar');

        if (!toggle || !navbar) {
            return;
        }

        toggle.addEventListener('click', function () {
            var isOpen = navbar.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    })();
</script>
