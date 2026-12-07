
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard | RashTech Gadget Repair</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

    <body class="min-h-screen bg-gray-100">

        <!-- Top Navigation -->
        <header class="bg-slate-800 text-white shadow-md">
            <div class="max-w-7xl mx-auto px-6 py-5
                        flex flex-col sm:flex-row
                        sm:items-center sm:justify-between gap-4">

                <!-- Branding -->
                <div>
                    <h1 class="text-2xl font-bold tracking-wide">
                        RashTech
                    </h1>

                    <p class="text-sm text-gray-300">
                        Gadget Repair Management System
                    </p>
                </div>

                <!-- Logged-in User Information -->
                <div class="flex items-center justify-between sm:justify-end gap-5">

                    <div class="text-right">
                        <p class="font-semibold text-white">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-sm text-gray-300">
                            {{ ucfirst(auth()->user()->role) }} Account
                        </p>
                    </div>

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button
                            type="submit"
                            class="px-4 py-2 rounded-lg bg-blue-600
                                hover:bg-blue-700 text-white
                                text-sm font-semibold transition"
                        >
                            Log Out
                        </button>
                    </form>

                </div>
            </div>
        </header>


        <!-- Main Dashboard Content -->
        <main class="max-w-7xl mx-auto px-6 py-8">

            <!-- Welcome Section -->
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-900">
                    Welcome back, {{ auth()->user()->name }}!
                </h2>

                <p class="text-gray-500 mt-2">
                    Here is your RashTech dashboard overview.
                </p>
            </div>


            <!-- Account Information -->
            <div class="bg-white rounded-xl shadow-sm border
                        border-gray-200 p-6 mb-8">

                <h3 class="text-lg font-bold text-gray-900 mb-4">
                    Account Information
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                    <div>
                        <p class="text-sm text-gray-500">Full Name</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ auth()->user()->name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Email Address</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ auth()->user()->email }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Account Role</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ ucfirst(auth()->user()->role) }}
                        </p>
                    </div>

                </div>
            </div>


            <!-- Dashboard Modules -->
            <div class="mb-5">
                <h3 class="text-xl font-bold text-gray-900">
                    Management Modules
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Main sections of the RashTech management system.
                </p>
            </div>


            <div class="grid grid-cols-1 sm:grid-cols-2
                        lg:grid-cols-4 gap-6">

                <!-- Customers -->
                <div class="bg-white rounded-xl shadow-sm
                            border border-gray-200 p-6">

                    <div class="w-12 h-12 rounded-lg bg-blue-100
                                flex items-center justify-center mb-4">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-6 h-6 text-blue-700"
                            fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M17 20h5v-2a3 3 0
                                00-5.356-1.857M17 20H7
                                m10 0v-2c0-.656-.126-1.283
                                -.356-1.857M7 20H2v-2a3
                                3 0 015.356-1.857M7
                                20v-2c0-.656.126-1.283
                                .356-1.857m0 0a5.002
                                5.002 0 019.288 0M15
                                7a3 3 0 11-6 0 3 3
                                0 016 0z"/>
                        </svg>
                    </div>

                    <h4 class="font-bold text-gray-900">
                        Customers
                    </h4>

                    <p class="text-sm text-gray-500 mt-2">
                        Manage customer information and records.
                    </p>

                    <span class="inline-block mt-4 text-xs
                                font-semibold text-blue-600">
                        Coming Soon
                    </span>
                </div>


                <!-- Repair Records -->
                <div class="bg-white rounded-xl shadow-sm
                            border border-gray-200 p-6">

                    <div class="w-12 h-12 rounded-lg bg-blue-100
                                flex items-center justify-center mb-4">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-6 h-6 text-blue-700"
                            fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M11 4.5a2.5 2.5 0
                                015 0V6h1a2 2 0 012
                                2v2h1.5a2.5 2.5 0
                                010 5H19v2a2 2 0
                                01-2 2h-1v1.5a2.5
                                2.5 0 01-5 0V19h-1a2
                                2 0 01-2-2v-2H6.5
                                a2.5 2.5 0 010-5H9V8
                                a2 2 0 012-2h0V4.5z"/>
                        </svg>
                    </div>

                    <h4 class="font-bold text-gray-900">
                        Repair Records
                    </h4>

                    <p class="text-sm text-gray-500 mt-2">
                        Record gadgets and monitor repair progress.
                    </p>

                    <span class="inline-block mt-4 text-xs
                                font-semibold text-blue-600">
                        Coming Soon
                    </span>
                </div>


                <!-- Spare Parts -->
                <div class="bg-white rounded-xl shadow-sm
                            border border-gray-200 p-6">

                    <div class="w-12 h-12 rounded-lg bg-blue-100
                                flex items-center justify-center mb-4">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-6 h-6 text-blue-700"
                            fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M20 7l-8-4-8 4m16
                                0l-8 4m8-4v10l-8
                                4m0-10L4 7m8 4v10
                                M4 7v10l8 4"/>
                        </svg>
                    </div>

                    <h4 class="font-bold text-gray-900">
                        Spare Parts Inventory
                    </h4>

                    <p class="text-sm text-gray-500 mt-2">
                        Manage available stocks and suppliers.
                    </p>

                    <span class="inline-block mt-4 text-xs
                                font-semibold text-blue-600">
                        Coming Soon
                    </span>
                </div>


                <!-- Transactions -->
                <div class="bg-white rounded-xl shadow-sm
                            border border-gray-200 p-6">

                    <div class="w-12 h-12 rounded-lg bg-blue-100
                                flex items-center justify-center mb-4">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-6 h-6 text-blue-700"
                            fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 8c-1.657 0-3
                                .895-3 2s1.343 2
                                3 2 3 .895 3 2-1.343
                                2-3 2m0-8c1.11 0 2.08
                                .402 2.599 1M12 8V7m0
                                1v8m0 0v1m0-1c-1.11
                                0-2.08-.402-2.599-1
                                M21 12a9 9 0
                                11-18 0 9 9 0
                                0118 0z"/>
                        </svg>
                    </div>

                    <h4 class="font-bold text-gray-900">
                        Transactions
                    </h4>

                    <p class="text-sm text-gray-500 mt-2">
                        Manage payments and daily sales records.
                    </p>

                    <span class="inline-block mt-4 text-xs
                                font-semibold text-blue-600">
                        Coming Soon
                    </span>
                </div>

            </div>

        </main>

    </body>
    </html>
