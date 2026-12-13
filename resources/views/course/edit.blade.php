<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course - Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

@include('components.navbar')

<main class="container container-narrow">

<div class="page-header">
    <div>
        <p class="page-eyebrow">Courses</p>
        <h1 class="page-title">Edit Course</h1>
        <p class="page-subtitle">Update the details of this course.</p>
    </div>
</div>

@if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="form-card">
<form action="{{ route('courses.update', $course->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-grid">
        <div class="form-group span-2">
            <label for="name">Course Name</label>
            <input class="form-control" type="text" id="name" name="name"
                   value="{{ old('name', $course->name) }}" required>
        </div>

        <div class="form-group span-2">
            <label for="description">Description</label>
            <textarea class="form-control" id="description" name="description">{{ old('description', $course->description) }}</textarea>
        </div>

        <div class="form-group">
            <label for="duration">Duration (hours)</label>
            <input class="form-control" type="number" id="duration" name="duration" min="1"
                   value="{{ old('duration', $course->duration) }}" required>
        </div>

        <div class="form-group">
            <label for="fee">Fee</label>
            <input class="form-control" type="number" id="fee" name="fee" step="0.01" min="0"
                   value="{{ old('fee', $course->fee) }}" required>
        </div>

        <div class="form-group">
            <label for="difficulty">Difficulty</label>
            <select class="form-control" id="difficulty" name="difficulty" required>
                <option value="Easy" {{ old('difficulty', $course->difficulty) === 'Easy' ? 'selected' : '' }}>Easy</option>
                <option value="Medium" {{ old('difficulty', $course->difficulty) === 'Medium' ? 'selected' : '' }}>Medium</option>
                <option value="Hard" {{ old('difficulty', $course->difficulty) === 'Hard' ? 'selected' : '' }}>Hard</option>
            </select>
        </div>

        <div class="form-group span-2">
            <label class="form-check">
                <input type="checkbox" name="is_active" value="1"
                    @checked(old('is_active', $errors->any() ? false : $course->is_active))>
                Active
            </label>
        </div>
    </div>

    <div class="form-actions">
        <button class="btn btn-primary" type="submit">Update Course</button>
        <a class="btn btn-secondary" href="{{ route('courses.index') }}">Back to Courses</a>
    </div>
</form>
</div>

</main>

</body>
</html>
