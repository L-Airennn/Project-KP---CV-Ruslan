{{-- resources/views/admin/dashboard.blade.php --}}

@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    {{-- Kartu Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        {{-- Total Karyawan --}}
        <div class="bg-white rounded-xl shadow-sm p-6 flex items-center gap-4">
            <div class="bg-blue-100 p-3 rounded-lg">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Karyawan</p>
                <p class="text-2xl font-bold text-gray-800">{{ $data['total_karyawan'] }}</p>
            </div>
        </div>

        {{-- Hadir Hari Ini --}}
        <div class="bg-white rounded-xl shadow-sm p-6 flex items-center gap-4">
            <div class="bg-green-100 p-3 rounded-lg">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Hadir Hari Ini</p>
                <p class="text-2xl font-bold text-gray-800">{{ $data['hadir_hari_ini'] }}</p>
            </div>
        </div>

        {{-- Total Gaji Bulan Ini --}}
        <div class="bg-white rounded-xl shadow-sm p-6 flex items-center gap-4">
            <div class="bg-yellow-100 p-3 rounded-lg">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Gaji Bulan Ini</p>
                <p class="text-2xl font-bold text-gray-800">
                    Rp {{ number_format($data['total_gaji_bulan_ini'], 0, ',', '.') }}
                </p>
            </div>
        </div>

    </div>

    {{-- Info Tanggal --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <p class="text-sm text-gray-500">Hari ini</p>
        <p class="text-lg font-semibold text-gray-800 mt-1">
            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
        </p>
    </div>

@endsection