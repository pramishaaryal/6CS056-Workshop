<style>
    .ti-navbar {
        --ti-navy-1: #0b1e3f;
        --ti-navy-2: #16294d;
        --ti-accent: #3b82f6;
        margin: 0;
        padding: 0;
        font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
        background: linear-gradient(90deg, var(--ti-navy-1), var(--ti-navy-2));
        box-shadow: 0 4px 18px rgba(2, 6, 23, 0.35);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .ti-navbar-inner {
        max-width: 1200px;
        margin: 0 auto;
        padding: 12px 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .ti-navbar-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #fff;
        text-decoration: none;
        font-size: 15px;
        font-weight: 700;
        letter-spacing: .02em;
        margin-right: 6px;
        white-space: nowrap;
    }

    .ti-navbar-brand-badge {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--ti-accent);
        color: #fff;
        font-size: 15px;
        font-weight: 800;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .35);
        flex: 0 0 auto;
    }

    .ti-navbar-links {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .ti-navbar-link {
        color: #cbd5e1;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        padding: 8px 14px;
        border-radius: 999px;
        transition: background-color .25s ease, color .25s ease, transform .25s ease;
        white-space: nowrap;
    }

    .ti-navbar-link:hover {
        background: rgba(255, 255, 255, .12);
        color: #fff;
    }

    .ti-navbar-link:focus-visible {
        outline: 2px solid var(--ti-accent);
        outline-offset: 2px;
    }

    .ti-navbar-link.is-active {
        background: #fff;
        color: var(--ti-navy-1);
        box-shadow: 0 2px 10px rgba(2, 6, 23, .25);
    }

    .ti-navbar-link.is-active:hover {
        background: #e2e8f0;
        color: var(--ti-navy-1);
    }

    .ti-navbar-right {
        margin-left: auto;
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    .ti-navbar-user {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #e2e8f0;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
    }

    .ti-navbar-avatar {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, .16);
        border: 1px solid rgba(255, 255, 255, .25);
        color: #fff;
        font-size: 13px;
        font-weight: 800;
        flex: 0 0 auto;
    }

    .ti-navbar-logout-form {
        margin: 0;
    }

    .ti-navbar-logout {
        appearance: none;
        border: 0;
        cursor: pointer;
        background: #dc2626;
        color: #fff;
        font: inherit;
        font-size: 14px;
        font-weight: 700;
        line-height: 1;
        padding: 9px 16px;
        border-radius: 999px;
        box-shadow: 0 2px 10px rgba(220, 38, 38, .35);
        transition: background-color .25s ease, transform .25s ease, box-shadow .25s ease;
        white-space: nowrap;
    }

    .ti-navbar-logout:hover {
        background: #b91c1c;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(185, 28, 28, .4);
    }

    .ti-navbar-logout:active {
        transform: translateY(0);
    }

    .ti-navbar-logout:focus-visible {
        outline: 2px solid #fca5a5;
        outline-offset: 2px;
    }

    .ti-navbar-toggle {
        display: none;
        margin-left: auto;
        appearance: none;
        border: 1px solid rgba(255, 255, 255, .25);
        background: rgba(255, 255, 255, .08);
        color: #fff;
        width: 38px;
        height: 38px;
        border-radius: 10px;
        cursor: pointer;
        align-items: center;
        justify-content: center;
        transition: background-color .25s ease;
    }

    .ti-navbar-toggle:hover {
        background: rgba(255, 255, 255, .16);
    }

    .ti-navbar-toggle:focus-visible {
        outline: 2px solid var(--ti-accent);
        outline-offset: 2px;
    }

    .ti-navbar-toggle svg {
        width: 20px;
        height: 20px;
    }

    @media (max-width: 768px) {
        .ti-navbar-inner {
            padding: 10px 14px;
            gap: 10px;
        }

        .ti-navbar-toggle {
            display: inline-flex;
        }

        .ti-navbar-links,
        .ti-navbar-right {
            display: none;
            width: 100%;
            margin-left: 0;
        }

        .ti-navbar.is-open .ti-navbar-links,
        .ti-navbar.is-open .ti-navbar-right {
            display: flex;
            flex-direction: column;
            align-items: stretch;
        }

        .ti-navbar-link {
            padding: 10px 12px;
        }

        .ti-navbar-user {
            justify-content: flex-start;
            padding-top: 4px;
        }

        .ti-navbar-logout {
            width: 100%;
        }

        .ti-navbar-logout-form {
            width: 100%;
        }
    }
</style>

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
                    <span>Welcome, {{ Auth::user()->name }}</span>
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
