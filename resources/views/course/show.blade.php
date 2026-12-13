<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Details - Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

@include('components.navbar')

<main class="container container-narrow">

<div class="page-header">
    <div>
        <p class="page-eyebrow">Courses</p>
        <h1 class="page-title">Course Details</h1>
        <p class="page-subtitle">Full information for this course.</p>
    </div>
</div>

<dl class="detail-list">
    <div class="row"><dt>ID</dt><dd>{{ $course->id }}</dd></div>
    <div class="row"><dt>Name</dt><dd>{{ $course->name }}</dd></div>
    <div class="row"><dt>Description</dt><dd>{{ $course->description }}</dd></div>
    <div class="row"><dt>Duration</dt><dd>{{ $course->duration }} hours</dd></div>
    <div class="row"><dt>Fee</dt><dd>Rs. {{ number_format($course->fee, 2) }}</dd></div>
    <div class="row"><dt>Difficulty</dt><dd><span class="badge">{{ $course->difficulty }}</span></dd></div>
    <div class="row">
        <dt>Status</dt>
        <dd>
            <span class="badge {{ $course->is_active ? 'badge-active' : 'badge-inactive' }}">
                {{ $course->is_active ? 'Active' : 'Inactive' }}
            </span>
        </dd>
    </div>
</dl>

<div class="form-actions">
    <a class="btn btn-primary" href="{{ route('courses.edit', $course->id) }}">Edit Course</a>
    <a class="btn btn-secondary" href="{{ route('courses.index') }}">Back to Courses</a>
</div>

</main>

</body>
</html>
