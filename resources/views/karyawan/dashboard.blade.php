@extends('layouts.karyawan')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    {{-- Sapaan --}}
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <p class="text-gray-500 text-sm">Selamat datang,</p>
        <h3 class="text-xl font-bold text-gray-800 mt-1">{{ $employee->nama }}</h3>
        <p class="text-sm text-gray-400 mt-0.5">{{ $employee->divisi }}</p>
    </div>

    {{-- Kartu Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Total Hadir Bulan Ini --}}
        <div class="bg-white rounded-xl shadow-sm p-6 flex items-center gap-4">
            <div class="bg-green-100 p-3 rounded-lg">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Hadir Bulan Ini</p>
                <p class="text-2xl font-bold text-gray-800">{{ $data['total_hadir'] }} hari</p>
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
                <p class="text-sm text-gray-500">Gaji Bulan Ini</p>
                <p class="text-2xl font-bold text-gray-800">
                    Rp {{ number_format($data['total_gaji'], 0, ',', '.') }}
                </p>
                @if ($data['total_gaji'] == 0)
                    <p class="text-xs text-gray-400 mt-0.5">Belum digenerate</p>
                @endif
            </div>
        </div>

    </div>

@endsection