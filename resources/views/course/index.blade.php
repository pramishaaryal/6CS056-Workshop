<x-layouts.app title="Courses - Training Institute">
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Catalogue</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Courses</h1>
                <p class="mt-2 text-sm text-gray-500">Browse, search, and manage all training courses.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <a class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" href="{{ route('courses.create') }}">Add New Course</a>
            </div>
        </div>

        <x-alert />

        <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 p-4">
                <input
                    type="search"
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:w-72"
                    id="course-search"
                    placeholder="Search by course name..."
                    aria-label="Search by course name"
                >
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] border-collapse text-left">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500">ID</th>
                            <th class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500">Name</th>
                            <th class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500">Description</th>
                            <th class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500">Duration</th>
                            <th class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500">Fee</th>
                            <th class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500">Difficulty</th>
                            <th class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500">Status</th>
                            <th class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="course-results">
                        @forelse($courses as $course)
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-500">{{ $course->id }}</td>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $course->name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $course->description }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $course->duration }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">Rs. {{ number_format($course->fee, 2) }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm">
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700">
                                        {{ $course->difficulty }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $course->is_active ? 'bg-green-50 text-green-700 ring-1 ring-inset ring-green-600/20' : 'bg-gray-100 text-gray-600 ring-1 ring-inset ring-gray-500/10' }}">
                                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm">
                                    <span class="inline-flex items-center gap-2">
                                        <a class="rounded-md border border-blue-200 bg-blue-50 px-2.5 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-100" href="{{ route('courses.show', $course->id) }}">View</a>
                                        <a class="rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-50" href="{{ route('courses.edit', $course->id) }}">Edit</a>

                                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="inline-flex">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-md border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100"
                                                    onclick="return confirm('Delete this course?')">
                                                Delete
                                            </button>
                                        </form>
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td colspan="8" class="px-4 py-8 text-center text-sm text-gray-500">No courses found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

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
                const statusClass = isActive
                    ? 'inline-flex items-center rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20'
                    : 'inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10';

                return '<tr class="border-b border-gray-100 hover:bg-gray-50">'
                    + '<td class="whitespace-nowrap px-4 py-3 text-sm text-gray-500">' + escapeHtml(course.id) + '</td>'
                    + '<td class="px-4 py-3 text-sm font-medium text-gray-900">' + escapeHtml(course.name) + '</td>'
                    + '<td class="px-4 py-3 text-sm text-gray-600">' + escapeHtml(course.description) + '</td>'
                    + '<td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">' + escapeHtml(course.duration) + '</td>'
                    + '<td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">Rs. ' + formattedFee + '</td>'
                    + '<td class="whitespace-nowrap px-4 py-3 text-sm"><span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700">' + escapeHtml(course.difficulty) + '</span></td>'
                    + '<td class="whitespace-nowrap px-4 py-3 text-sm"><span class="' + statusClass + '">' + (isActive ? 'Active' : 'Inactive') + '</span></td>'
                    + '<td class="whitespace-nowrap px-4 py-3 text-sm">'
                    + '<span class="inline-flex items-center gap-2">'
                    + '<a class="rounded-md border border-blue-200 bg-blue-50 px-2.5 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-100" href="' + coursesUrl + '/' + courseId + '">View</a>'
                    + '<a class="rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-50" href="' + coursesUrl + '/' + courseId + '/edit">Edit</a>'
                    + '<form action="' + coursesUrl + '/' + courseId + '"'
                    + ' method="POST"'
                    + ' onsubmit="return confirm(\'Delete this course?\')">'
                    + '<input type="hidden" name="_token" value="' + escapeHtml(csrfToken) + '">'
                    + '<input type="hidden" name="_method" value="DELETE">'
                    + '<button type="submit" class="rounded-md border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100">Delete</button>'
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
                        courseResults.innerHTML = '<tr class="empty-row"><td colspan="8" class="px-4 py-8 text-center text-sm text-gray-500">No courses found.</td></tr>';
                        return;
                    }

                    courseResults.innerHTML = courses.map(buildTableRow).join('');
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    courseResults.innerHTML = '<tr class="empty-row"><td colspan="8" class="px-4 py-8 text-center text-sm text-gray-500">Unable to load courses. Please try again.</td></tr>';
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
</x-layouts.app>
