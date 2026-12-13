<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

@include('components.navbar')

<main class="container">

<div class="page-header">
    <div>
        <p class="page-eyebrow">Catalogue</p>
        <h1 class="page-title">Courses</h1>
        <p class="page-subtitle">Browse, search, and manage all training courses.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-primary" href="{{ route('courses.create') }}">Add New Course</a>
    </div>
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<div class="toolbar">
    <input
        type="search"
        class="search-input"
        id="course-search"
        placeholder="Search by course name..."
        aria-label="Search by course name"
    >
</div>

<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Duration</th>
            <th>Fee</th>
            <th>Difficulty</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody id="course-results">
        @forelse($courses as $course)
            <tr>
                <td>{{ $course->id }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->description }}</td>
                <td>{{ $course->duration }}</td>
                <td>Rs. {{ number_format($course->fee, 2) }}</td>
                <td><span class="badge">{{ $course->difficulty }}</span></td>
                <td>
                    <span class="badge {{ $course->is_active ? 'badge-active' : 'badge-inactive' }}">
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="actions">
                    <span class="row-actions">
                        <a class="btn-view" href="{{ route('courses.show', $course->id) }}">View</a>
                        <a class="btn-edit" href="{{ route('courses.edit', $course->id) }}">Edit</a>

                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete"
                                    onclick="return confirm('Delete this course?')">
                                Delete
                            </button>
                        </form>
                    </span>
                </td>
            </tr>
        @empty
            <tr class="empty-row">
                <td colspan="8">No courses found.</td>
            </tr>
        @endforelse
    </tbody>
</table>
</div>

</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const courseSearch = document.getElementById('course-search');
        const courseResults = document.getElementById('course-results');

        if (!courseSearch || !courseResults) {
            return;
        }

        const courseSearchUrl = @json(route('courses.search'));
        const coursesUrl = @json(url('/courses'));
        const csrfToken = @json(csrf_token());

        let searchTimeout = null;
        let courseSearchController = null;

        function escapeHtml(value) {
            if (value === null || value === undefined) {
                return '';
            }

            return String(value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function buildTableRow(course) {
            const courseId = encodeURIComponent(course.id);
            const fee = Number(course.fee);
            const formattedFee = Number.isFinite(fee) ? fee.toFixed(2) : '0.00';
            const isActive = course.is_active === true
                || course.is_active === 1
                || course.is_active === '1';
            const statusClass = isActive ? 'badge badge-active' : 'badge badge-inactive';

            return '<tr>'
                + '<td>' + escapeHtml(course.id) + '</td>'
                + '<td>' + escapeHtml(course.name) + '</td>'
                + '<td>' + escapeHtml(course.description) + '</td>'
                + '<td>' + escapeHtml(course.duration) + '</td>'
                + '<td>Rs. ' + formattedFee + '</td>'
                + '<td><span class="badge">' + escapeHtml(course.difficulty) + '</span></td>'
                + '<td><span class="' + statusClass + '">' + (isActive ? 'Active' : 'Inactive') + '</span></td>'
                + '<td class="actions">'
                + '<span class="row-actions">'
                + '<a class="btn-view" href="' + coursesUrl + '/' + courseId + '">View</a>'
                + '<a class="btn-edit" href="' + coursesUrl + '/' + courseId + '/edit">Edit</a>'
                + '<form action="' + coursesUrl + '/' + courseId + '"'
                + ' method="POST"'
                + ' onsubmit="return confirm(\'Delete this course?\')">'
                + '<input type="hidden" name="_token" value="' + escapeHtml(csrfToken) + '">'
                + '<input type="hidden" name="_method" value="DELETE">'
                + '<button type="submit" class="btn-delete">Delete</button>'
                + '</form>'
                + '</span>'
                + '</td>'
                + '</tr>';
        }

        async function searchCourses(search) {
            if (courseSearchController) {
                courseSearchController.abort();
            }

            courseSearchController = new AbortController();

            try {
                const params = new URLSearchParams();

                if (search.trim() !== '') {
                    params.set('search', search.trim());
                }

                const query = params.toString();
                const url = query === '' ? courseSearchUrl : courseSearchUrl + '?' + query;

                const response = await fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    signal: courseSearchController.signal
                });

                if (!response.ok) {
                    throw new Error('Course search failed with status ' + response.status + '.');
                }

                const payload = await response.json();
                const courses = Array.isArray(payload)
                    ? payload
                    : (payload && Array.isArray(payload.courses) ? payload.courses : null);

                if (courses === null) {
                    throw new Error('The course search response was not valid.');
                }

                if (courses.length === 0) {
                    courseResults.innerHTML = '<tr class="empty-row"><td colspan="8">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.innerHTML = '<tr class="empty-row"><td colspan="8">Unable to load courses. Please try again.</td></tr>';
                console.error('Course search error:', error);
            }
        }

        courseSearch.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            const search = courseSearch.value;

            searchTimeout = setTimeout(function () {
                searchCourses(search);
            }, 300);
        });
    });
</script>

</body>
</html>
