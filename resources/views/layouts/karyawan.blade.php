<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Karyawan') — CV. Ruslan Jaya Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        <aside class="w-64 bg-green-800 text-white flex flex-col fixed h-full">

            {{-- Logo --}}
            <div class="px-6 py-5 border-b border-green-700">
                <h1 class="text-lg font-bold leading-tight">CV. Ruslan Jaya</h1>
                <p class="text-xs text-green-300 mt-0.5">Portal Karyawan</p>
            </div>

            {{-- Menu --}}
            <nav class="flex-1 px-4 py-4 space-y-1">

                <a href="{{ route('karyawan.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                          {{ request()->routeIs('karyawan.dashboard') ? 'bg-green-600 font-medium' : 'hover:bg-green-700' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('karyawan.attendances') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                          {{ request()->routeIs('karyawan.attendances') ? 'bg-green-600 font-medium' : 'hover:bg-green-700' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    Absensi Saya
                </a>

                <a href="{{ route('karyawan.izin.index') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                        {{ request()->routeIs('karyawan.izin.*') ? 'bg-green-600 font-medium' : 'hover:bg-green-700' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Izin / Sakit
                </a>

                <a href="{{ route('karyawan.slip_gaji') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                          {{ request()->routeIs('karyawan.slip_gaji') ? 'bg-green-600 font-medium' : 'hover:bg-green-700' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Slip Gaji
                </a>

            </nav>

            {{-- User Info + Logout --}}
            <div class="px-4 py-4 border-t border-green-700">
                <p class="text-sm font-medium truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-green-300 mb-3">Karyawan</p>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full text-left text-sm text-green-200 hover:text-white
                                   flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>

        </aside>

        {{-- Main Content --}}
        <main class="flex-1 ml-64 p-8">

            {{-- Page Header --}}
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-gray-800">@yield('page-title')</h2>
            </div>

            {{-- Content --}}
            @yield('content')

        </main>

    </div>

</body>
</html>