<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
</head>
<body>

@include('components.navbar')

<h1>Courses</h1>

@if(session('success'))
    <p style="color: green">{{ session('success') }}</p>
@endif

<a href="{{ route('courses.create') }}">Add New Course</a>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Duration</th>
            <th>Fee</th>
            <th>Difficulty</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($courses as $course)
            <tr>
                <td>{{ $course->name }}</td>
                <td>{{ $course->description }}</td>
                <td>{{ $course->duration }}</td>
                <td>{{ $course->fee }}</td>
                <td>{{ $course->difficulty }}</td>
                <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                <td>
                    <a href="{{ route('courses.show', $course->id) }}">View</a>
                    |
                    <a href="{{ route('courses.edit', $course->id) }}">Edit</a>

                    <form action="{{ route('courses.destroy', $course->id) }}"
                          method="POST"
                          style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                onclick="return confirm('Delete this course?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">No courses available.</td>
            </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>
