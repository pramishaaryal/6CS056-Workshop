<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    @include('components.navbar')

    <main class="container">

        <h1>Training Institute Management System</h1>

        <p>
            Welcome to the Training Institute Management System.
            Manage courses and students from the navigation menu above.
        </p>

        <div class="home-actions">
            @auth
                <a class="btn btn-primary" href="{{ route('courses.index') }}">View Courses</a>
                <a class="btn btn-secondary" href="{{ route('students.index') }}">View Students</a>
            @else
                <a class="btn btn-primary" href="{{ route('login') }}">Login</a>
                @if (Route::has('register'))
                    <a class="btn btn-secondary" href="{{ route('register') }}">Register</a>
                @endif
            @endauth
        </div>

    </main>

</body>
</html>
