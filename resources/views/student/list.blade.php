<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>

    @include('components.navbar')

    <h1>Students</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="/students/create">Create Student</a>

    <p>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            aria-label="Search students"
        >
    </p>

    <table border="1" cellpadding="10">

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

    <div style="margin-top: 10px">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page" aria-live="polite">Page 1 of 1</span>
        <button type="button" id="student-next" disabled>Next</button>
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
                    studentTableBody.innerHTML = '<tr><td colspan="5">No students found.</td></tr>';
                    return;
                }

                studentTableBody.innerHTML = students.map(function (student) {
                    const studentId = encodeURIComponent(student.id);

                    return '<tr>'
                        + '<td>' + escapeHtml(student.id) + '</td>'
                        + '<td>' + escapeHtml(student.name) + '</td>'
                        + '<td>' + escapeHtml(student.email) + '</td>'
                        + '<td>' + escapeHtml(student.phone) + '</td>'
                        + '<td>'
                        + '<a href="' + studentsUrl + '/' + studentId + '">View</a>'
                        + ' | '
                        + '<a href="' + studentsUrl + '/' + studentId + '/edit">Edit</a>'
                        + ' <form action="' + studentsUrl + '/' + studentId + '"'
                        + ' method="POST" style="display:inline">'
                        + '<input type="hidden" name="_token" value="' + escapeHtml(csrfToken) + '">'
                        + '<input type="hidden" name="_method" value="DELETE">'
                        + '<button type="submit">Delete</button>'
                        + '</form>'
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

                    studentTableBody.innerHTML = '<tr><td colspan="5">Unable to load students. Please try again.</td></tr>';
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
