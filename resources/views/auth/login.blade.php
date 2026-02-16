<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Adhisan Laboratory System – Login</title>
    @vite('resources/css/app.css')
</head>

<body class="min-h-screen bg-gray-50">

<div class="min-h-screen grid grid-cols-1 lg:grid-cols-2 p-6 gap-6">

    <!-- LEFT : BRANDING -->
    <div class="hidden lg:flex flex-col justify-between p-12
            bg-indigo-600 text-white rounded-3xl
            relative overflow-hidden">

        <img
            src="{{ asset('images/login-image.png') }}"
            class="absolute inset-0 w-full h-full object-cover opacity-15"
            alt="">


        <!-- BACKGROUND IMAGE -->
        <img
            src="{{ asset('images/login-image.png') }}"
            alt=""
            class="absolute inset-0 w-full h-full object-cover opacity-50">

        <div class="relative z-10">
            <h1 class="text-4xl font-semibold leading-tight">
                Adhisan Laboratory System
            </h1>
            <p class="mt-3 text-lg text-white/90">
                Your Gateway to Effortless Management.
            </p>
        </div>

        <div class="relative z-10">
            <h2 class="text-3xl font-semibold">
                Seamless Collaboration
            </h2>
            <p class="mt-2 text-white/80 max-w-sm">
                Effortlessly work together with your team in real-time.
            </p>
        </div>
    </div>

    <!-- RIGHT : LOGIN FORM -->
    <div class="flex items-center justify-center">
        <div class="w-full max-w-md">

            <!-- Logo & Title -->
            <div class="mb-10">
                <div class="flex items-center justify-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-indigo-500"></div>
                    <h2 class="text-2xl font-semibold text-gray-900">
                        Adhisan-Clinic
                    </h2>
                </div>
            </div>

            <!-- FORM -->
            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Username
                    </label>
                    <input
                        type="email"
                        name="email"
                        required
                        placeholder="Enter Username"
                        autofocus
                        class="mt-2 w-full rounded-lg border border-gray-300
                               px-4 py-3 text-sm
                               focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    {{-- <div class="flex justify-between items-center">
                        <label class="block text-sm font-medium text-gray-700">
                            Password
                        </label>
                        <a href="#" class="text-sm text-indigo-500 hover:underline">
                            Forgot Password?
                        </a>
                    </div> --}}

                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="Enter Password"
                        class="mt-2 w-full rounded-lg border border-gray-300
                               px-4 py-3 text-sm
                               focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-indigo-500 py-3
                           text-white font-medium
                           hover:bg-indigo-600 transition">
                    Log In
                </button>
            </form>

            <!-- FOOTER -->
            <p class="mt-10 text-xs text-gray-400 text-center">
                By signing up to create an account I accept Company's
                <a href="#" class="underline">Terms of use</a> &
                <a href="#" class="underline">Privacy Policy</a>.
            </p>

        </div>
    </div>

</div>

</body>
</html>
