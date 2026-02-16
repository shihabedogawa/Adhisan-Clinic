<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'Adhisan Clinic') }}</title>

    {{-- WAJIB: Load Vite --}}
    

    @vite(['resources/js/app.ts'])
</head>

<style>
.input-style {
    @apply w-full rounded-xl border border-gray-200
           px-4 py-2 focus:outline-none
           focus:ring-2 focus:ring-indigo-500;
}
</style>


<body class="bg-gray-100 text-gray-900">
    <div class="min-h-screen flex flex-col">

        {{-- HEADER --}}
        <header class="bg-white border-b shadow-sm">
            <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
                <h1 class="text-lg font-bold">Adhisan Clinic</h1>

                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-600">
                        {{ auth()->user()->nama }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            class="text-sm px-3 py-1 rounded
                                   bg-red-500 text-white hover:bg-red-600">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- CONTENT --}}
        <main class="flex-1 max-w-7xl mx-auto w-full px-6 py-6">
            @yield('content')
        </main>

    </div>
</body>
</html>