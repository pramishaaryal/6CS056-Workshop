@php
    $linkBase = 'block rounded-md px-3 py-2 text-sm font-medium transition focus:outline-none focus:ring-2 focus:ring-blue-500';
    $linkActive = 'bg-blue-600 text-white';
    $linkInactive = 'text-gray-300 hover:bg-gray-800 hover:text-white';
@endphp

<nav class="ti-navbar sticky top-0 z-50 bg-gray-900 text-white" id="tiNavbar" aria-label="Main navigation">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
        <a href="{{ url('/') }}" class="flex min-w-0 items-center gap-2.5 rounded-md text-white" @if(request()->is('/')) aria-current="page" @endif>
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-600 text-sm font-bold text-white" aria-hidden="true">T</span>
            <span class="truncate text-base font-semibold tracking-tight">Training Institute</span>
        </a>

        <button
            type="button"
            class="ti-navbar-toggle inline-flex h-9 w-9 items-center justify-center rounded-md border border-white/20 bg-white/5 text-white transition hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-blue-500 md:hidden"
            id="tiNavbarToggle"
            aria-label="Toggle navigation menu"
            aria-expanded="false"
            aria-controls="tiNavbarMenu"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <line x1="4" y1="7" x2="20" y2="7"></line>
                <line x1="4" y1="12" x2="20" y2="12"></line>
                <line x1="4" y1="17" x2="20" y2="17"></line>
            </svg>
        </button>

        <div class="ti-navbar-links hidden w-full flex-col gap-1 border-t border-white/10 pt-3 md:flex md:w-auto md:flex-row md:items-center md:gap-1 md:border-0 md:pt-0" id="tiNavbarMenu">
            <a
                href="{{ url('/') }}"
                class="{{ $linkBase }} {{ request()->is('/') ? $linkActive : $linkInactive }}"
                @if(request()->is('/')) aria-current="page" @endif
            >Home</a>

            @guest
                <a
                    href="{{ route('register') }}"
                    class="{{ $linkBase }} {{ request()->routeIs('register') ? $linkActive : $linkInactive }}"
                    @if(request()->routeIs('register')) aria-current="page" @endif
                >Register</a>

                <a
                    href="{{ route('login') }}"
                    class="{{ $linkBase }} {{ request()->routeIs('login') ? $linkActive : $linkInactive }}"
                    @if(request()->routeIs('login')) aria-current="page" @endif
                >Login</a>
            @endguest

            @auth
                <a
                    href="{{ route('dashboard') }}"
                    class="{{ $linkBase }} {{ request()->routeIs('dashboard') ? $linkActive : $linkInactive }}"
                    @if(request()->routeIs('dashboard')) aria-current="page" @endif
                >Dashboard</a>

                <a
                    href="{{ route('courses.index') }}"
                    class="{{ $linkBase }} {{ request()->routeIs('courses.*') ? $linkActive : $linkInactive }}"
                    @if(request()->routeIs('courses.*')) aria-current="page" @endif
                >Courses</a>

                <a
                    href="{{ route('students.index') }}"
                    class="{{ $linkBase }} {{ request()->routeIs('students.*') ? $linkActive : $linkInactive }}"
                    @if(request()->routeIs('students.*')) aria-current="page" @endif
                >Students</a>
            @endauth

            @auth
                <div class="mt-2 flex flex-col gap-3 border-t border-white/10 pt-3 md:ml-3 md:mt-0 md:flex-row md:items-center md:gap-4 md:border-0 md:border-l md:pl-4 md:pt-0">
                    <span class="ti-navbar-user flex min-w-0 items-center gap-2 text-sm text-gray-300">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-white/20 bg-white/10 text-xs font-semibold text-white" aria-hidden="true">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        <span class="truncate">{{ Auth::user()->name }}</span>
                    </span>

                    <form action="{{ route('logout') }}" method="POST" class="ti-navbar-logout-form">
                        @csrf
                        <button type="submit" class="ti-navbar-logout w-full rounded-md border border-white/20 px-3 py-2 text-sm font-semibold text-white transition hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-blue-500 md:w-auto">Logout</button>
                    </form>
                </div>
            @endauth
        </div>
    </div>
</nav>

<script>
    (function () {
        var toggle = document.getElementById('tiNavbarToggle');
        var menu = document.getElementById('tiNavbarMenu');

        if (!toggle || !menu) {
            return;
        }

        toggle.addEventListener('click', function () {
            var isHidden = menu.classList.toggle('hidden');
            menu.classList.toggle('flex', !isHidden);
            toggle.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
        });
    })();
</script>
