<aside
  class="w-64 bg-indigo-600 text-white
         flex flex-col justify-between
         h-screen
         rounded-r-3xl
         rounded-l-none
         overflow-hidden">
    <link
        rel="stylesheet"
        href="https://cdn-uicons.flaticon.com/2.5.0/uicons-regular-rounded/css/uicons-regular-rounded.css">


    {{-- LOGO --}}
    <div>
        <div class="p-6 text-xl font-bold tracking-wide">
            Adhisan Medika
        </div>

        <nav class="px-4 space-y-2">

            {{-- DASHBOARD (ALL ROLE) --}}
            <a href="/dashboard"
            class="group flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-500">
                <i class="fi fi-rr-home text-lg group-hover:text-white"></i>
                <span class="group-hover:text-white">Dashboard</span>
            </a>



            {{-- ADMIN --}}
            @if(auth()->user()->role === 'admin')
                <a href="/pasien"
                class="group flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-500">
                    <i class="fi fi-rr-users-alt text-lg group-hover:text-white"></i>
                    <span class="group-hover:text-white">Pasien</span>
                </a>


                <a href="/laporan"
                class="group flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-500">
                    <i class="fi fi-rr-document text-lg group-hover:text-white"></i>
                    <span class="group-hover:text-white">Laporan</span>
                </a>


                <a href="/setting"
                class="group flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-500">
                    <i class="fi fi-rr-settings text-lg group-hover:text-white"></i>
                    <span class="group-hover:text-white">Setting</span>
                </a>
            @endif

            {{-- ANALIS --}}
            @if(auth()->user()->role === 'analis')
                <a href="/analis/order"
                class="group flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-500">
                    <i class="fi fi-rr-file-medical-alt text-lg group-hover:text-white"></i>
                    <span class="group-hover:text-white">Input Hasil</span>
                </a>
            @endif

            {{-- DOKTER --}}
            @if(auth()->user()->role === 'dokter')
                <a href="/dokter/validasi"
                class="group flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-500">
                    <i class="fi fi-rr-registration-paper text-lg group-hover:text-white"></i>
                    <span class="group-hover:text-white">Validasi Hasil</span>
                </a>
            @endif

        </nav>
    </div>

    {{-- LOGOUT --}}
    <form method="POST" action="{{ route('logout') }}" class="p-4">
        @csrf
        <button
        class="group w-full flex items-center gap-3 px-4 py-3
                rounded-lg hover:bg-indigo-500 text-left">
            <i class="fi fi-rr-leave text-lg group-hover:text-white"></i>
            <span class="group-hover:text-white">Logout</span>
        </button>

    </form>

</aside>
