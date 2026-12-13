<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student - Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    @include('components.navbar')

    <main class="container container-narrow">

    <div class="page-header">
        <div>
            <p class="page-eyebrow">Students</p>
            <h1 class="page-title">Edit Student</h1>
            <p class="page-subtitle">Update the details of this student.</p>
        </div>
    </div>

    @if($errors->any())
        <div class="alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">
    <form action="/students/{{ $student->id }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group">
                <label for="name">Name</label>
                <input class="form-control" type="text" id="name" name="name"
                       value="{{ old('name', $student->name) }}">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input class="form-control" type="email" id="email" name="email"
                       value="{{ old('email', $student->email) }}">
            </div>

            <div class="form-group">
                <label for="phone">Phone</label>
                <input class="form-control" type="text" id="phone" name="phone"
                       value="{{ old('phone', $student->phone) }}">
            </div>

            <div class="form-group">
                <label for="date_of_birth">Date of Birth</label>
                <input class="form-control" type="date" id="date_of_birth" name="date_of_birth"
                       value="{{ old('date_of_birth', $student->date_of_birth) }}">
            </div>

            <div class="form-group span-2">
                <label for="address">Address</label>
                <textarea class="form-control" id="address" name="address">{{ old('address', $student->address) }}</textarea>
            </div>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Update Student</button>
            <a class="btn btn-secondary" href="/students">Back to Students</a>
        </div>
    </form>
    </div>

    </main>

</body>
</html>
