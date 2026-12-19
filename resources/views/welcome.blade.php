<x-layouts.app title="Training Institute">
    <section class="grid grid-cols-1 items-center gap-8 py-4 lg:grid-cols-2 lg:gap-12">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-blue-600">Training Institute Management System</p>
            <h1 class="mt-3 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl lg:text-5xl">Manage courses and students in one place.</h1>
            <p class="mt-4 max-w-xl text-base text-gray-600">
                A simple, reliable workspace for keeping your training programs
                and student records organised and up to date.
            </p>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                @auth
                    <a class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" href="{{ route('dashboard') }}">Go to Dashboard</a>
                    <a class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" href="{{ route('courses.index') }}">View Courses</a>
                @else
                    <a class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" href="{{ route('login') }}">Login</a>
                    @if (Route::has('register'))
                        <a class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" href="{{ route('register') }}">Create Account</a>
                    @endif
                @endauth
            </div>
        </div>

        <aside class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-7">
            <h2 class="text-xs font-semibold uppercase tracking-wide text-gray-500">What you can do</h2>
            <ul class="mt-4 space-y-4">
                <li class="flex items-start gap-3">
                    <span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-blue-600" aria-hidden="true"></span>
                    <div>
                        <strong class="block text-sm font-semibold text-gray-900">Manage courses</strong>
                        <span class="text-sm text-gray-500">Create, update, and review course details.</span>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-blue-600" aria-hidden="true"></span>
                    <div>
                        <strong class="block text-sm font-semibold text-gray-900">Track students</strong>
                        <span class="text-sm text-gray-500">Keep student contact information in one list.</span>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-blue-600" aria-hidden="true"></span>
                    <div>
                        <strong class="block text-sm font-semibold text-gray-900">Search quickly</strong>
                        <span class="text-sm text-gray-500">Find any course or student in seconds.</span>
                    </div>
                </li>
            </ul>
        </aside>
    </section>
</x-layouts.app>
