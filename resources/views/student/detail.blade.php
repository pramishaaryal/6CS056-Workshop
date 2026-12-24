<x-layouts.app title="Student Details - Training Institute">
    <div class="mx-auto w-full max-w-3xl">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Students</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Student Details</h1>
            <p class="mt-2 text-sm text-gray-500">Full information for this student.</p>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <dl class="grid grid-cols-1 gap-x-6 gap-y-5 md:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">ID</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $student->id }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Name</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->name }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Email</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900 break-words">{{ $student->email }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Phone</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $student->phone }}</dd>
                </div>

                <div class="md:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Address</dt>
                    <dd class="mt-1 text-sm leading-6 text-gray-700">{{ $student->address }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Date of Birth</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $student->date_of_birth }}</dd>
                </div>
            </dl>
        </div>

        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <a class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" href="{{ route('students.edit', $student->id) }}">
                Edit Student
            </a>
            <a class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" href="{{ route('students.index') }}">
                Back to Students
            </a>
        </div>
    </div>
</x-layouts.app>
