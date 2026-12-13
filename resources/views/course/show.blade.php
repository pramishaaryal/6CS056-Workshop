<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Details</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

@include('components.navbar')

<main class="container container-narrow">

<h1>Course Details</h1>

<dl class="detail-list">
    <div class="row"><dt>ID</dt><dd>{{ $course->id }}</dd></div>
    <div class="row"><dt>Name</dt><dd>{{ $course->name }}</dd></div>
    <div class="row"><dt>Description</dt><dd>{{ $course->description }}</dd></div>
    <div class="row"><dt>Duration</dt><dd>{{ $course->duration }}</dd></div>
    <div class="row"><dt>Fee</dt><dd>Rs. {{ number_format($course->fee, 2) }}</dd></div>
    <div class="row"><dt>Difficulty</dt><dd>{{ $course->difficulty }}</dd></div>
    <div class="row"><dt>Status</dt><dd>{{ $course->is_active ? 'Active' : 'Inactive' }}</dd></div>
</dl>

<div class="form-actions">
    <a class="btn btn-primary" href="{{ route('courses.edit', $course->id) }}">Edit Course</a>
    <a class="btn btn-secondary" href="{{ route('courses.index') }}">Back to Courses</a>
</div>

</main>

</body>
</html>
