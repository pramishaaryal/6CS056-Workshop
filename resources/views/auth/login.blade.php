<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    @include('components.navbar')

    <main class="container container-narrow">

    <h1>Training Institute Login</h1>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="form-card">
    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">Email:</label>
            <input class="form-control"
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">Password:</label>
            <input class="form-control"
                type="password"
                id="password"
                name="password"
                required
            >
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Login</button>
        </div>
    </form>
    </div>

    <p>
        Don't have an account?
        <a class="link-back" href="{{ route('register') }}">Register here</a>
    </p>

    </main>

</body>
</html>
