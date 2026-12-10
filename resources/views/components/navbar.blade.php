<nav style="background: #222; padding: 15px; display: flex; gap: 20px; align-items: center;">

    <a href="/" style="color: white; text-decoration: none;">
        Home
    </a>

    @guest
        <a href="{{ route('register') }}" style="color: white;">
            Register
        </a>

        <a href="{{ route('login') }}" style="color: white;">
            Login
        </a>
    @endguest

    @auth
        <a href="{{ route('courses.index') }}" style="color: white;">
            Courses
        </a>

        <a href="{{ route('students.index') }}" style="color: white;">
            Students
        </a>

        <span style="color: white;">
            Welcome, {{ Auth::user()->name }}
        </span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @endauth

</nav>
