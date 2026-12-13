<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Training Institute') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    @include('components.navbar')

    <main class="container">
        <section class="hero">
            <div>
                <p class="page-eyebrow">Training Institute Management System</p>
                <h1 class="hero-title">Manage courses and students in one place.</h1>
                <p class="hero-text">
                    A simple, reliable workspace for keeping your training programs
                    and student records organised and up to date.
                </p>

                <div class="hero-actions">
                    @auth
                        <a class="btn btn-primary" href="{{ route('dashboard') }}">Go to Dashboard</a>
                        <a class="btn btn-secondary" href="{{ route('courses.index') }}">View Courses</a>
                    @else
                        <a class="btn btn-primary" href="{{ route('login') }}">Login</a>
                        @if (Route::has('register'))
                            <a class="btn btn-secondary" href="{{ route('register') }}">Create Account</a>
                        @endif
                    @endauth
                </div>
            </div>

            <aside class="hero-panel">
                <h2 class="hero-panel-title">What you can do</h2>
                <ul class="hero-list">
                    <li>
                        <span class="dot" aria-hidden="true"></span>
                        <div>
                            <strong>Manage courses</strong>
                            <span>Create, update, and review course details.</span>
                        </div>
                    </li>
                    <li>
                        <span class="dot" aria-hidden="true"></span>
                        <div>
                            <strong>Track students</strong>
                            <span>Keep student contact information in one list.</span>
                        </div>
                    </li>
                    <li>
                        <span class="dot" aria-hidden="true"></span>
                        <div>
                            <strong>Search quickly</strong>
                            <span>Find any course or student in seconds.</span>
                        </div>
                    </li>
                </ul>
            </aside>
        </section>
    </main>

</body>
</html>
