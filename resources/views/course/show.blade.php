<x-layouts.app title="Course Details - Training Institute">
    <div class="mx-auto w-full max-w-3xl">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Courses</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Course Details</h1>
            <p class="mt-2 text-sm text-gray-500">Full information for this course.</p>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <dl class="grid grid-cols-1 gap-x-6 gap-y-5 md:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">ID</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $course->id }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Name</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->name }}</dd>
                </div>

                <div class="md:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Description</dt>
                    <dd class="mt-1 text-sm leading-6 text-gray-700">{{ $course->description }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Duration</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $course->duration }} hours</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Fee</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">Rs. {{ number_format($course->fee, 2) }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Difficulty</dt>
                    <dd class="mt-1">
                        <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700">
                            {{ $course->difficulty }}
                        </span>
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Status</dt>
                    <dd class="mt-1">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $course->is_active ? 'bg-green-50 text-green-700 ring-1 ring-inset ring-green-600/20' : 'bg-gray-100 text-gray-600 ring-1 ring-inset ring-gray-500/10' }}">
                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </dd>
                </div>
            </dl>
        </div>

        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <a class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" href="{{ route('courses.edit', $course->id) }}">
                Edit Course
            </a>
            <a class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" href="{{ route('courses.index') }}">
                Back to Courses
            </a>
        </div>
    </div>
</x-layouts.app>
