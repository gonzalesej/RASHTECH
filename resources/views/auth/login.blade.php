
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login | RashTech Gadget Repair</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

    <body class="min-h-screen bg-gray-100 flex items-center justify-center p-4">

        <!-- Main Login Container -->
        <div class="w-full max-w-5xl bg-white rounded-2xl shadow-xl overflow-hidden
                    grid grid-cols-1 md:grid-cols-2 min-h-[600px]">

            <!-- LEFT PANEL: BRANDING -->
            <div class="bg-slate-800 text-white flex flex-col
                        items-center justify-center px-8 py-12 text-center">

                <!-- Circular Blank Logo -->
                <div class="w-32 h-32 rounded-full bg-white mb-8
                            shadow-lg flex items-center justify-center">
                    <!-- Add your logo here later -->
                </div>

                <!-- Brand Name -->
                <h1 class="text-4xl font-bold tracking-wide text-white">
                    RashTech
                </h1>

                <p class="text-xl font-semibold text-gray-200 mt-2">
                    Gadget Repair
                </p>

                <!-- Decorative Line -->
                <div class="w-20 h-1 bg-blue-400 rounded-full mt-6 mb-6"></div>

                <!-- Description -->
                <p class="text-gray-300 text-sm leading-relaxed max-w-xs">
                    Your trusted gadget repair management system.
                    Manage repairs, customers, inventory, and transactions
                    in one place.
                </p>

            </div>


            <!-- RIGHT PANEL: LOGIN FORM -->
            <div class="flex flex-col justify-center px-8 sm:px-12 py-12">

                <div class="w-full max-w-md mx-auto">

                    <!-- Login Heading -->
                    <div class="mb-8">
                        <h2 class="text-3xl font-bold text-gray-900">
                            Welcome Back!
                        </h2>

                        <p class="text-gray-500 mt-2 text-sm">
                            Please log in to your account to continue.
                        </p>
                    </div>

                    <!-- Session Status -->
                    <x-auth-session-status
                        class="mb-4"
                        :status="session('status')"
                    />

                    <!-- Login Form -->
                    <form method="POST"
                        action="{{ route('login') }}"
                        autocomplete="off">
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
                            value=""
                            required
                            autofocus
                            autocomplete="off"
                            placeholder="Enter your email"
                        />

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-2"
                        />
                    </div>



                        <!-- Password -->
                    <div class="mt-5">

                        <x-input-label
                            for="password"
                            :value="__('Password:')"
                            class="text-gray-700 font-medium"
                        />

                        <div class="relative mt-2">

                                <!-- Password Input -->
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="off"
                                    placeholder="Enter your password"
                                    class="block w-full h-11 pr-12 rounded-lg
                                        border-gray-300 focus:border-blue-500
                                        focus:ring-blue-500"
                                />

                                <!-- Show / Hide Password Button -->
                                <button
                                    type="button"
                                    id="togglePassword"
                                    class="absolute inset-y-0 right-0 flex items-center
                                        justify-center w-11 text-gray-500
                                        hover:text-blue-600 rounded-r-lg
                                        focus:outline-none focus:ring-2
                                        focus:ring-blue-500"
                                    aria-label="Show password"
                                >
                                    <svg
                                        id="eyeIcon"
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="w-5 h-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                        />

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M2.458 12C3.732 7.943 7.523 5
                                            12 5c4.478 0 8.268 2.943
                                            9.542 7-1.274 4.057-5.064
                                            7-9.542 7-4.477 0-8.268-2.943
                                            -9.542-7z"
                                        />
                                    </svg>
                                </button>

                            </div>

                            <x-input-error
                                :messages="$errors->get('password')"
                                class="mt-2"
                            />

                        </div>


                        <!-- Remember Me and Forgot Password -->
                        <div class="flex flex-wrap items-center justify-between
                                    gap-3 mt-5">

                            <label for="remember_me"
                                class="inline-flex items-center">

                                <input
                                    id="remember_me"
                                    type="checkbox"
                                    name="remember"
                                    class="rounded border-gray-300
                                        text-blue-600 shadow-sm
                                        focus:ring-blue-500"
                                />

                                <span class="ms-2 text-sm text-gray-600">
                                    Remember me
                                </span>

                            </label>

                            @if (Route::has('password.request'))
                                <a
                                    href="{{ route('password.request') }}"
                                    class="text-sm text-blue-600
                                        hover:text-blue-800 hover:underline"
                                >
                                    Forgot password?
                                </a>
                            @endif

                        </div>


                        <!-- Login Button -->
                        <div class="mt-7">

                            <x-primary-button
                                class="w-full justify-center py-3
                                    bg-slate-800 hover:bg-slate-700
                                    active:bg-slate-900 focus:bg-slate-700"
                            >
                                Log in
                            </x-primary-button>

                        </div>

                    </form>


                    <!-- Register Link -->
                    @if (Route::has('register'))
                        <div class="mt-7 text-center border-t
                                    border-gray-200 pt-6">

                            <span class="text-sm text-gray-600">
                                Don't have an account?
                            </span>

                            <a
                                href="{{ route('register') }}"
                                class="text-sm font-semibold text-blue-600
                                    hover:text-blue-800 hover:underline ml-1"
                            >
                                Register
                            </a>

                        </div>
                    @endif

                </div>

            </div>

        </div>


        <!-- Password Visibility JavaScript -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const passwordInput = document.getElementById('password');
                const togglePassword = document.getElementById('togglePassword');
                const eyeIcon = document.getElementById('eyeIcon');

                togglePassword.addEventListener('click', function () {

                    const isPasswordHidden = passwordInput.type === 'password';

                    passwordInput.type = isPasswordHidden ? 'text' : 'password';

                    togglePassword.setAttribute(
                        'aria-label',
                        isPasswordHidden ? 'Hide password' : 'Show password'
                    );

                    if (isPasswordHidden) {

                        // Eye with slash
                        eyeIcon.innerHTML = `
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M3 3l18 18M10.584 10.587
                                    a2 2 0 002.829 2.829" />

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M9.88 5.09A10.94 10.94
                                    0 0112 5c4.478 0 8.268
                                    2.943 9.542 7
                                    a11.96 11.96 0 01-4.042
                                    5.368" />

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6.61 6.61A11.96 11.96
                                    0 002.458 12c1.274
                                    4.057 5.065 7 9.542 7
                                    1.61 0 3.13-.39
                                    4.47-1.08" />
                        `;

                    } else {

                        // Normal Eye
                        eyeIcon.innerHTML = `
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M15 12a3 3 0 11-6 0
                                    3 3 0 016 0z" />

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M2.458 12C3.732 7.943
                                    7.523 5 12 5
                                    c4.478 0 8.268 2.943
                                    9.542 7
                                    -1.274 4.057-5.064
                                    7-9.542 7
                                    -4.477 0-8.268-2.943
                                    -9.542-7z" />
                        `;

                    }

                });

            });
        </script>

    </body>
    </html>
