{{-- resources/views/layouts/admin.blade.php --}}

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — CV. Ruslan Jaya Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        <aside class="w-64 bg-blue-800 text-white flex flex-col fixed h-full">

            {{-- Logo --}}
            <div class="px-6 py-5 border-b border-blue-700">
                <h1 class="text-lg font-bold leading-tight">CV. Ruslan Jaya</h1>
                <p class="text-xs text-blue-300 mt-0.5">Panel Admin</p>
            </div>

            {{-- Menu --}}
            <nav class="flex-1 px-4 py-4 space-y-1">

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                          {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 font-medium' : 'hover:bg-blue-700' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('admin.employees.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                          {{ request()->routeIs('admin.employees.*') ? 'bg-blue-600 font-medium' : 'hover:bg-blue-700' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Karyawan
                </a>

                <a href="{{ route('admin.attendances.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                          {{ request()->routeIs('admin.attendances.*') ? 'bg-blue-600 font-medium' : 'hover:bg-blue-700' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    Absensi
                </a>

                <a href="{{ route('admin.izins.index') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                        {{ request()->routeIs('admin.izins.*') ? 'bg-blue-600 font-medium' : 'hover:bg-blue-700' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Pengajuan Izin
                </a>

                <a href="{{ route('admin.overtimes.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                          {{ request()->routeIs('admin.overtimes.*') ? 'bg-blue-600 font-medium' : 'hover:bg-blue-700' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Lembur
                </a>

                <a href="{{ route('admin.payrolls.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                          {{ request()->routeIs('admin.payrolls.*') ? 'bg-blue-600 font-medium' : 'hover:bg-blue-700' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Penggajian
                </a>
                
                {{-- Laporan Absensi --}}
                <a href="{{ route('admin.laporan.absensi') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                        {{ request()->routeIs('admin.laporan.absensi') ? 'bg-blue-600 font-medium' : 'hover:bg-blue-700' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Laporan Absensi
                </a>

                {{-- Laporan Penggajian --}}
                <a href="{{ route('admin.laporan.penggajian') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                        {{ request()->routeIs('admin.laporan.penggajian') ? 'bg-blue-600 font-medium' : 'hover:bg-blue-700' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Laporan Penggajian
                </a>
                
                <a href="{{ route('admin.settings.index') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                        {{ request()->routeIs('admin.settings.*') ? 'bg-blue-600 font-medium' : 'hover:bg-blue-700' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Pengaturan
                </a>

            </nav>

            {{-- User Info + Logout --}}
            <div class="px-4 py-4 border-t border-blue-700">
                <p class="text-sm font-medium truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-blue-300 mb-3">Administrator</p>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full text-left text-sm text-blue-200 hover:text-white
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

            {{-- Alert Success --}}
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 text-sm
                            rounded-lg px-4 py-3 mb-6">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Alert Error --}}
            @if (session('error'))
                <div class="bg-red-50 border border-red-200 text-red-600 text-sm
                            rounded-lg px-4 py-3 mb-6">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Content --}}
            @yield('content')

        </main>

    </div>

</body>
</html>