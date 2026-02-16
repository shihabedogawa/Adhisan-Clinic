<aside class="w-64 bg-white border-r min-h-screen px-4 py-6">
    <h2 class="text-lg font-bold mb-6">
        Adhisan Clinic
    </h2>

    <nav class="space-y-2 text-sm">

        {{-- DASHBOARD --}}
        <a href="/dashboard"
           class="block px-3 py-2 rounded hover:bg-gray-100">
            Dashboard
        </a>

        {{-- ANALIS --}}
        @if(auth()->user()->role === 'analis')
            <a href="/analis/order"
               class="block px-3 py-2 rounded hover:bg-gray-100">
                Hasil Pending
            </a>
        @endif

        {{-- DOKTER --}}
        @if(auth()->user()->role === 'dokter')
            <a href="/dokter/validasi"
               class="block px-3 py-2 rounded hover:bg-gray-100">
                Validasi Hasil
            </a>
        @endif

        {{-- ADMIN --}}
        @if(auth()->user()->role === 'admin')
            <a href="/pasien"
               class="block px-3 py-2 rounded hover:bg-gray-100">
                Data Pasien
            </a>
        @endif

        <form method="POST" action="{{ route('logout') }}" class="pt-4">
            @csrf
            <button class="text-red-600 text-sm">
                Logout
            </button>
        </form>

    </nav>
</aside>
