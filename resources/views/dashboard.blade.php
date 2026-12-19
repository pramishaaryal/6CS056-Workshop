<x-layouts.app title="Dashboard - Training Institute">
    <div class="mb-6 sm:mb-8">
        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Overview</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Dashboard</h1>
        <p class="mt-2 max-w-2xl text-sm text-gray-500">A quick summary of your training institute records.</p>
    </div>

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <article class="flex items-center gap-4 rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v13.5"></path>
                    <path d="M6 4v16"></path>
                    <path d="M10 8h6"></path>
                </svg>
            </span>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $courseCount }}</p>
                <p class="text-sm text-gray-500">{{ Str::plural('Course', $courseCount) }}</p>
            </div>
        </article>

        <article class="flex items-center gap-4 rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </span>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $studentCount }}</p>
                <p class="text-sm text-gray-500">{{ Str::plural('Student', $studentCount) }}</p>
            </div>
        </article>
    </section>

    <section class="mt-6 rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:mt-8 sm:p-6">
        <h2 class="text-base font-semibold text-gray-900">Quick actions</h2>
        <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
            <a class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" href="{{ route('courses.create') }}">Add New Course</a>
            <a class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" href="{{ route('students.create') }}">Create Student</a>
            <a class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" href="{{ route('courses.index') }}">View Courses</a>
            <a class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" href="{{ route('students.index') }}">View Students</a>
        </div>
    </section>
</x-layouts.app>
