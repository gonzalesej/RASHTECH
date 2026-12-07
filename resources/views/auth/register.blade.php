
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register | RashTech Gadget Repair</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100 flex items-center justify-center p-4">

    <!-- Main Register Container: Same Size as Login -->
    <div class="w-full max-w-5xl bg-white rounded-2xl shadow-xl
                min-h-[600px] flex items-center justify-center px-6 py-12">

        <!-- Register Form -->
        <div class="w-full max-w-md mx-auto">

            <!-- Back to Login -->
            <div class="mb-6">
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
            <div class="mb-7">
                <h2 class="text-3xl font-bold text-gray-900">
                    Create Account
                </h2>

                <p class="text-gray-500 mt-2 text-sm">
                    Fill in the information below to get started.
                </p>
            </div>

            <!-- Registration Form -->
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Full Name -->
                <div>
                    <x-input-label
                        for="name"
                        :value="__('Full Name')"
                        class="text-gray-700 font-medium"
                    />

                    <x-text-input
                        id="name"
                        class="block mt-2 w-full rounded-lg border-gray-300
                               focus:border-blue-500 focus:ring-blue-500"
                        type="text"
                        name="name"
                        :value="old('name')"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Enter your full name"
                    />

                    <x-input-error
                        :messages="$errors->get('name')"
                        class="mt-2"
                    />
                </div>

                <!-- Email Address -->
                <div class="mt-4">
                    <x-input-label
                        for="email"
                        :value="__('Email Address')"
                        class="text-gray-700 font-medium"
                    />

                    <x-text-input
                        id="email"
                        class="block mt-2 w-full rounded-lg border-gray-300
                               focus:border-blue-500 focus:ring-blue-500"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autocomplete="username"
                        placeholder="Enter your email"
                    />

                    <x-input-error
                        :messages="$errors->get('email')"
                        class="mt-2"
                    />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label
                        for="password"
                        :value="__('Password')"
                        class="text-gray-700 font-medium"
                    />

                    <x-text-input
                        id="password"
                        class="block mt-2 w-full rounded-lg border-gray-300
                               focus:border-blue-500 focus:ring-blue-500"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="Create a password"
                    />

                    <x-input-error
                        :messages="$errors->get('password')"
                        class="mt-2"
                    />
                </div>

                <!-- Confirm Password -->
                <div class="mt-4">
                    <x-input-label
                        for="password_confirmation"
                        :value="__('Confirm Password')"
                        class="text-gray-700 font-medium"
                    />

                    <x-text-input
                        id="password_confirmation"
                        class="block mt-2 w-full rounded-lg border-gray-300
                               focus:border-blue-500 focus:ring-blue-500"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Confirm your password"
                    />

                    <x-input-error
                        :messages="$errors->get('password_confirmation')"
                        class="mt-2"
                    />
                </div>

                <!-- Register Button -->
                <div class="mt-7">
                    <x-primary-button
                        class="w-full justify-center py-3 bg-slate-800
                               hover:bg-slate-700 active:bg-slate-900
                               focus:bg-slate-700"
                    >
                        Create Account
                    </x-primary-button>
                </div>

            </form>

            

        </div>

    </div>

</body>
</html>
