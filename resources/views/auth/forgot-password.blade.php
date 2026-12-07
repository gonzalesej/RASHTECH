
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Forgot Password | RashTech Gadget Repair</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100 flex items-center justify-center p-4">

    <!-- Main Forgot Password Container -->
    <div class="w-full max-w-5xl bg-white rounded-2xl shadow-xl
                min-h-[600px] flex items-center justify-center
                px-6 py-12">

        <!-- Forgot Password Form -->
        <div class="w-full max-w-md mx-auto">

            <!-- Back to Login -->
            <div class="mb-8">
                <a href="{{ route('login') }}"
                   class="inline-flex items-center text-sm text-gray-500
                          hover:text-blue-600 transition">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-4 h-4 mr-2"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M15 19l-7-7 7-7" />
                    </svg>

                    Back to Login
                </a>
            </div>

            <!-- Heading -->
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-900">
                    Forgot Password?
                </h2>

                <p class="text-gray-500 mt-2 text-sm leading-relaxed">
                    No problem! Enter your registered email address below.
                    We will send you a password reset link.
                </p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status
                class="mb-5"
                :status="session('status')"
            />

            <!-- Forgot Password Form -->
            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <!-- Email Address -->
                <div>
                    <x-input-label
                        for="email"
                        :value="__('Email Address:')"
                        class="text-gray-700 font-medium"
                    />

                    <x-text-input
                        id="email"
                        class="block mt-2 w-full h-11 rounded-lg
                               border-gray-300 focus:border-blue-500
                               focus:ring-blue-500"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Enter your registered email"
                    />

                    <x-input-error
                        :messages="$errors->get('email')"
                        class="mt-2"
                    />
                </div>

                <!-- Send Reset Link Button -->
                <div class="mt-7">
                    <x-primary-button
                        class="w-full justify-center py-3
                               bg-slate-800 hover:bg-slate-700
                               active:bg-slate-900 focus:bg-slate-700"
                    >
                        Email Password Reset Link
                    </x-primary-button>
                </div>

            </form>

        </div>

    </div>

</body>
</html>
