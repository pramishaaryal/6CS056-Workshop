<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
</head>
<body>

@include('components.navbar')

<h1>Edit Course</h1>

@if($errors->any())
    <div style="color:red">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form action="{{ route('courses.update', $course->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Course Name</label><br>
    <input type="text" name="name"
           value="{{ old('name', $course->name) }}" required>
    <br><br>

    <label>Description</label><br>
    <textarea name="description">{{ old('description', $course->description) }}</textarea>
    <br><br>

    <label>Duration (hours)</label><br>
    <input type="number" name="duration" min="1"
           value="{{ old('duration', $course->duration) }}" required>
    <br><br>

    <label>Fee</label><br>
    <input type="number" name="fee" step="0.01" min="0"
           value="{{ old('fee', $course->fee) }}" required>
    <br><br>

    <label>Difficulty</label><br>
    <select name="difficulty" required>
        <option value="Easy" {{ old('difficulty', $course->difficulty) === 'Easy' ? 'selected' : '' }}>Easy</option>
        <option value="Medium" {{ old('difficulty', $course->difficulty) === 'Medium' ? 'selected' : '' }}>Medium</option>
        <option value="Hard" {{ old('difficulty', $course->difficulty) === 'Hard' ? 'selected' : '' }}>Hard</option>
    </select>
    <br><br>

    <label>
        <input type="checkbox" name="is_active" value="1"
            @checked(old('is_active', $errors->any() ? false : $course->is_active))>
        Active
    </label>
    <br><br>

    <button type="submit">Update Course</button>
</form>

<a href="{{ route('courses.index') }}">Back to Courses</a>

</body>
</html>
