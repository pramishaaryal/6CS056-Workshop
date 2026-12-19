<x-layouts.app title="Login - Training Institute">
    <div class="flex flex-1 items-center justify-center py-6 sm:py-10">
        <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="text-center">
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Welcome back</h1>
                <p class="mt-1 text-sm text-gray-500">Sign in to manage your courses and students.</p>
            </div>

            <div class="mt-6 space-y-4">
                <x-alert />

                @if ($errors->any())
                    <div class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="space-y-4">
                    @csrf

                    <x-form-input
                        label="Email"
                        name="email"
                        type="email"
                        id="email"
                        :value="old('email')"
                        autocomplete="email"
                        required
                    />

                    <x-form-input
                        label="Password"
                        name="password"
                        type="password"
                        id="password"
                        autocomplete="current-password"
                        required
                    />

                    <div class="pt-1">
                        <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Login
                        </button>
                    </div>
                </form>

                <p class="text-center text-sm text-gray-500">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-800 hover:underline">Register here</a>
                </p>
            </div>
        </div>
    </div>
</x-layouts.app>
