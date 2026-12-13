<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    @include('components.navbar')

    <main class="auth-shell">
        <div class="auth-card">
            <div class="auth-header">
                <h1 class="auth-title">Create your account</h1>
                <p class="auth-subtitle">Join the Training Institute management system.</p>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">Name</label>
                    <input class="form-control" type="text" id="name" name="name"
                        value="{{ old('name') }}" autocomplete="name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input class="form-control" type="email" id="email" name="email"
                        value="{{ old('email') }}" autocomplete="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input class="form-control" type="password" id="password" name="password"
                        autocomplete="new-password" required>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <input class="form-control" type="password" id="password_confirmation"
                        name="password_confirmation" autocomplete="new-password" required>
                </div>

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit">Register</button>
                </div>
            </form>

            <p class="auth-footer">
                Already have an account?
                <a href="{{ route('login') }}">Login</a>
            </p>
        </div>
    </main>

</body>
</html>
