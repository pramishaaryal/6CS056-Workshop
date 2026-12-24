<x-layouts.app title="Students - Training Institute">
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">People</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Students</h1>
                <p class="mt-2 text-sm text-gray-500">Search and manage everyone enrolled at the institute.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <a class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" href="{{ route('students.create') }}">Create Student</a>
            </div>
        </div>

        <x-alert />

        <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 p-4">
                <input
                    type="search"
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:w-72"
                    id="student-search"
                    placeholder="Search students..."
                    aria-label="Search students"
                >
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] border-collapse text-left">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500">ID</th>
                            <th class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500">Name</th>
                            <th class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500">Email</th>
                            <th class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500">Phone</th>
                            <th class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="student-table-body"></tbody>
                </table>
            </div>

            <div class="flex flex-col items-center gap-3 border-t border-gray-200 p-4 sm:flex-row sm:justify-between">
                <button type="button" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto" id="student-previous" disabled>Previous</button>
                <span class="text-sm text-gray-500" id="student-page" aria-live="polite">Page 1 of 1</span>
                <button type="button" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto" id="student-next" disabled>Next</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const studentSearch = document.getElementById('student-search');
            const studentTableBody = document.getElementById('student-table-body');
            const studentPrevious = document.getElementById('student-previous');
            const studentNext = document.getElementById('student-next');
            const studentPage = document.getElementById('student-page');

            if (!studentSearch || !studentTableBody || !studentPrevious || !studentNext || !studentPage) {
                return;
            }

            const studentDataUrl = @json(route('students.data'));
            const studentsUrl = @json(route('students.index'));
            const csrfToken = @json(csrf_token());

            let currentStudentPage = 1;
            let lastStudentPage = 1;
            let studentController = null;
            let studentSearchTimeout = null;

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

            function updateStudentPagination(page = currentStudentPage, total = lastStudentPage) {
                const currentPage = Number(page) || 1;
                const totalPages = Number(total) || 1;

                studentPage.textContent = 'Page ' + currentPage + ' of ' + totalPages;
                studentPrevious.disabled = currentPage <= 1;
                studentNext.disabled = currentPage >= totalPages;
            }

            function renderStudents(data) {
                const students = data && Array.isArray(data.students) ? data.students : [];

                if (students.length === 0) {
                    studentTableBody.innerHTML = '<tr class="empty-row"><td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">No students found.</td></tr>';
                    return;
                }

                studentTableBody.innerHTML = students.map(function (student) {
                    const studentId = encodeURIComponent(student.id);

                    return '<tr class="border-b border-gray-100 hover:bg-gray-50">'
                        + '<td class="whitespace-nowrap px-4 py-3 text-sm text-gray-500">' + escapeHtml(student.id) + '</td>'
                        + '<td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">' + escapeHtml(student.name) + '</td>'
                        + '<td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">' + escapeHtml(student.email) + '</td>'
                        + '<td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">' + escapeHtml(student.phone) + '</td>'
                        + '<td class="whitespace-nowrap px-4 py-3 text-sm">'
                        + '<span class="inline-flex items-center gap-2">'
                        + '<a class="rounded-md border border-blue-200 bg-blue-50 px-2.5 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-100" href="' + studentsUrl + '/' + studentId + '">View</a>'
                        + '<a class="rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-50" href="' + studentsUrl + '/' + studentId + '/edit">Edit</a>'
                        + '<form action="' + studentsUrl + '/' + studentId + '"'
                        + ' method="POST">'
                        + '<input type="hidden" name="_token" value="' + escapeHtml(csrfToken) + '">'
                        + '<input type="hidden" name="_method" value="DELETE">'
                        + '<button type="submit" class="rounded-md border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100">Delete</button>'
                        + '</form>'
                        + '</span>'
                        + '</td>'
                        + '</tr>';
                }).join('');
            }

            async function loadStudents(page = 1) {
                if (studentController) {
                    studentController.abort();
                }

                studentController = new AbortController();

                const requestedPage = Math.max(1, Number(page) || 1);
                const params = new URLSearchParams();
                const search = studentSearch.value.trim();

                if (search !== '') {
                    params.set('search', search);
                }

                params.set('page', requestedPage);

                try {
                    const response = await fetch(studentDataUrl + '?' + params.toString(), {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin',
                        signal: studentController.signal
                    });

                    if (!response.ok) {
                        throw new Error('Student request failed with status ' + response.status + '.');
                    }

                    const data = await response.json();

                    if (!data || !Array.isArray(data.students)) {
                        throw new Error('The student response was not valid.');
                    }

                    renderStudents(data);

                    currentStudentPage = Number(data.current_page) || requestedPage;
                    lastStudentPage = Number(data.last_page) || 1;

                    updateStudentPagination();
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    studentTableBody.innerHTML = '<tr class="empty-row"><td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">Unable to load students. Please try again.</td></tr>';
                    console.error('Student load error:', error);
                }
            }

            document.getElementById('student-next').addEventListener('click', function () {
                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });

            document.getElementById('student-previous').addEventListener('click', function () {
                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

            studentSearch.addEventListener('input', function () {
                clearTimeout(studentSearchTimeout);

                studentSearchTimeout = setTimeout(function () {
                    loadStudents(1);
                }, 300);
            });

            updateStudentPagination();
            loadStudents(1);
        });
    </script>
</x-layouts.app>
