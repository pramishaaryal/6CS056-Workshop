<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    @include('components.navbar')

    <main class="container">

        <div class="page-header">
            <div>
                <p class="page-eyebrow">Overview</p>
                <h1 class="page-title">Dashboard</h1>
                <p class="page-subtitle">A quick summary of your training institute records.</p>
            </div>
        </div>

        <section class="stats-grid">
            <article class="stat-card">
                <span class="stat-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v13.5"></path>
                        <path d="M6 4v16"></path>
                        <path d="M10 8h6"></path>
                    </svg>
                </span>
                <div>
                    <p class="stat-value">{{ $courseCount }}</p>
                    <p class="stat-label">{{ Str::plural('Course', $courseCount) }}</p>
                </div>
            </article>

            <article class="stat-card">
                <span class="stat-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </span>
                <div>
                    <p class="stat-value">{{ $studentCount }}</p>
                    <p class="stat-label">{{ Str::plural('Student', $studentCount) }}</p>
                </div>
            </article>
        </section>

        <section class="panel">
            <div class="panel-header">
                <h2 class="panel-title">Quick actions</h2>
            </div>
            <div class="quick-actions">
                <a class="btn btn-primary" href="{{ route('courses.create') }}">Add New Course</a>
                <a class="btn btn-primary" href="{{ route('students.create') }}">Create Student</a>
                <a class="btn btn-secondary" href="{{ route('courses.index') }}">View Courses</a>
                <a class="btn btn-secondary" href="{{ route('students.index') }}">View Students</a>
            </div>
        </section>

    </main>

</body>
</html>
