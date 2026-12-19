<x-layouts.app title="Edit Course - Training Institute">
    <div class="mx-auto w-full max-w-2xl">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Courses</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Edit Course</h1>
            <p class="mt-2 text-sm text-gray-500">Update the details of this course.</p>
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
            <form action="{{ route('courses.update', $course->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <x-form-input
                    label="Course Name"
                    name="name"
                    type="text"
                    id="name"
                    :value="old('name', $course->name)"
                    required
                />

                <x-form-textarea
                    label="Description"
                    name="description"
                    id="description"
                    :value="old('description', $course->description)"
                />

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <x-form-input
                        label="Duration (hours)"
                        name="duration"
                        type="number"
                        id="duration"
                        :value="old('duration', $course->duration)"
                        min="1"
                        required
                    />

                    <x-form-input
                        label="Fee"
                        name="fee"
                        type="number"
                        id="fee"
                        :value="old('fee', $course->fee)"
                        step="0.01"
                        min="0"
                        required
                    />
                </div>

                <x-form-select label="Difficulty" name="difficulty" id="difficulty" required>
                    <option value="Easy" {{ old('difficulty', $course->difficulty) === 'Easy' ? 'selected' : '' }}>Easy</option>
                    <option value="Medium" {{ old('difficulty', $course->difficulty) === 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="Hard" {{ old('difficulty', $course->difficulty) === 'Hard' ? 'selected' : '' }}>Hard</option>
                </x-form-select>

                <div>
                    <label for="is_active" class="flex items-center gap-2 text-sm font-medium text-gray-700">
                        <input
                            type="checkbox"
                            id="is_active"
                            name="is_active"
                            value="1"
                            class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-blue-200"
                            @checked(old('is_active', $errors->any() ? false : $course->is_active))
                        >
                        Active
                    </label>
                </div>

                <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:justify-end">
                    <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                        Update Course
                    </button>
                    <a class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto" href="{{ route('courses.index') }}">
                        Back to Courses
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
