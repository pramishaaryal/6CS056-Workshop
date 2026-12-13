<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students - Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    @include('components.navbar')

    <main class="container">

    <div class="page-header">
        <div>
            <p class="page-eyebrow">People</p>
            <h1 class="page-title">Students</h1>
            <p class="page-subtitle">Search and manage everyone enrolled at the institute.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn-primary" href="/students/create">Create Student</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="toolbar">
        <input
            type="search"
            class="search-input"
            id="student-search"
            placeholder="Search students..."
            aria-label="Search students"
        >
    </div>

    <div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body"></tbody>
    </table>
    </div>

    <div class="pagination">
        <button type="button" class="btn btn-secondary" id="student-previous" disabled>Previous</button>
        <span class="page-info" id="student-page" aria-live="polite">Page 1 of 1</span>
        <button type="button" class="btn btn-secondary" id="student-next" disabled>Next</button>
    </div>

    </main>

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
            const studentsUrl = @json(url('/students'));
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
                    studentTableBody.innerHTML = '<tr class="empty-row"><td colspan="5">No students found.</td></tr>';
                    return;
                }

                studentTableBody.innerHTML = students.map(function (student) {
                    const studentId = encodeURIComponent(student.id);

                    return '<tr>'
                        + '<td>' + escapeHtml(student.id) + '</td>'
                        + '<td>' + escapeHtml(student.name) + '</td>'
                        + '<td>' + escapeHtml(student.email) + '</td>'
                        + '<td>' + escapeHtml(student.phone) + '</td>'
                        + '<td class="actions">'
                        + '<span class="row-actions">'
                        + '<a class="btn-view" href="' + studentsUrl + '/' + studentId + '">View</a>'
                        + '<a class="btn-edit" href="' + studentsUrl + '/' + studentId + '/edit">Edit</a>'
                        + '<form action="' + studentsUrl + '/' + studentId + '"'
                        + ' method="POST">'
                        + '<input type="hidden" name="_token" value="' + escapeHtml(csrfToken) + '">'
                        + '<input type="hidden" name="_method" value="DELETE">'
                        + '<button type="submit" class="btn-delete">Delete</button>'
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

                    studentTableBody.innerHTML = '<tr class="empty-row"><td colspan="5">Unable to load students. Please try again.</td></tr>';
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

</body>
</html>
