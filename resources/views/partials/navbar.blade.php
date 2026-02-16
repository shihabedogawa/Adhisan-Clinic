<header class="h-16 bg-white border-b flex items-center justify-between px-6">
    <link
        rel="stylesheet"
        href="https://cdn-uicons.flaticon.com/2.5.0/uicons-regular-rounded/css/uicons-regular-rounded.css">

    {{-- DATE --}}
    <div class="text-sm text-gray-600 flex items-center gap-2">
        {{ now()->translatedFormat('l, d F Y') }}
    </div>

    {{-- USER --}}
    <div class="flex items-center gap-4">

        <button class="relative flex items-center justify-center">
            <i class="fi fi-rs-bell text-xl"></i>

            <span class="absolute -top-1 -right-1
                        w-2 h-2 bg-red-500 rounded-full">
            </span>
        </button>
        <div class="text-right">
            <p class="text-sm font-semibold">{{ auth()->user()->nama }}</p>
            <p class="text-xs text-gray-500 capitalize">
                {{ auth()->user()->role }}
            </p>
        </div>

        <img
            src="https://ui-avatars.com/api/?name={{ auth()->user()->nama }}"
            class="w-9 h-9 rounded-full"
            alt="avatar"
        >
    </div>

</header>
