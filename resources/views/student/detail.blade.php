<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details - Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    @include('components.navbar')

    <main class="container container-narrow">

    <div class="page-header">
        <div>
            <p class="page-eyebrow">Students</p>
            <h1 class="page-title">Student Details</h1>
            <p class="page-subtitle">Full information for this student.</p>
        </div>
    </div>

    <dl class="detail-list">
        <div class="row"><dt>ID</dt><dd>{{ $student->id }}</dd></div>
        <div class="row"><dt>Name</dt><dd>{{ $student->name }}</dd></div>
        <div class="row"><dt>Email</dt><dd>{{ $student->email }}</dd></div>
        <div class="row"><dt>Phone</dt><dd>{{ $student->phone }}</dd></div>
        <div class="row"><dt>Address</dt><dd>{{ $student->address }}</dd></div>
        <div class="row"><dt>Date of Birth</dt><dd>{{ $student->date_of_birth }}</dd></div>
    </dl>

    <div class="form-actions">
        <a class="btn btn-primary" href="/students/{{ $student->id }}/edit">Edit Student</a>
        <a class="btn btn-secondary" href="/students">Back to Students</a>
    </div>

    </main>

</body>
</html>
