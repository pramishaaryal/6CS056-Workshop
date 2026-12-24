<x-layouts.app title="Edit Student - Training Institute">
    <div class="mx-auto w-full max-w-2xl">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Students</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Edit Student</h1>
            <p class="mt-2 text-sm text-gray-500">Update the details of this student.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <form action="{{ route('students.update', $student->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <x-form-input
                        label="Name"
                        name="name"
                        type="text"
                        id="name"
                        :value="old('name', $student->name)"
                    />

                    <x-form-input
                        label="Email"
                        name="email"
                        type="email"
                        id="email"
                        :value="old('email', $student->email)"
                    />

                    <x-form-input
                        label="Phone"
                        name="phone"
                        type="text"
                        id="phone"
                        :value="old('phone', $student->phone)"
                    />

                    <x-form-input
                        label="Date of Birth"
                        name="date_of_birth"
                        type="date"
                        id="date_of_birth"
                        :value="old('date_of_birth', $student->date_of_birth)"
                    />
                </div>

                <x-form-textarea
                    label="Address"
                    name="address"
                    id="address"
                    :value="old('address', $student->address)"
                />

                <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:justify-end">
                    <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                        Update Student
                    </button>
                    <a class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto" href="{{ route('students.index') }}">
                        Back to Students
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
