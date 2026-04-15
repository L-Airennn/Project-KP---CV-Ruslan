@extends('layouts.karyawan')

@section('title', 'Slip Gaji')
@section('page-title', 'Slip Gaji')

@section('content')

    @forelse ($payrolls as $detail)

        <div class="bg-white rounded-xl shadow-sm p-6 mb-4">

            {{-- Header Slip --}}
            <div class="flex items-center justify-between border-b pb-4 mb-4">
                <div>
                    <h3 class="font-bold text-gray-800">
                        {{ $detail->payroll->nama_bulan }} {{ $detail->payroll->tahun }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-0.5">
                        Digenerate:
                        {{ \Carbon\Carbon::parse($detail->payroll->tanggal)->translatedFormat('d/F/Y')}}
                    </p>
                </div>
                <span class="bg-green-100 text-green-700 text-xs font-medium px-3 py-1 rounded-full">
                    Selesai
                </span>
            </div>

            {{-- Info Karyawan --}}
            <div class="grid grid-cols-2 gap-4 mb-4 text-sm">
                <div>
                    <p class="text-gray-500">Nama</p>
                    <p class="font-medium text-gray-800 mt-0.5">{{ $employee->nama }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Divisi</p>
                    <p class="font-medium text-gray-800 mt-0.5">{{ $employee->divisi }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Gaji Harian</p>
                    <p class="font-medium text-gray-800 mt-0.5">
                        Rp {{ number_format($employee->gaji_harian, 0, ',', '.') }}
                    </p>
                </div>
                <div>
                    <p class="text-gray-500">Total Hadir</p>
                    <p class="font-medium text-gray-800 mt-0.5">{{ $detail->total_hadir }} hari</p>
                </div>
            </div>

            {{-- Rincian Gaji --}}
            <div class="bg-gray-50 rounded-lg p-4 text-sm space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-600">
                        Gaji Pokok ({{ $detail->total_hadir }} hari ×
                        Rp {{ number_format($employee->gaji_harian, 0, ',', '.') }})
                    </span>
                    <span class="text-gray-800">
                        Rp {{ number_format($detail->total_hadir * $employee->gaji_harian, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Upah Lembur</span>
                    <span class="text-gray-800">
                        Rp {{ number_format($detail->total_lembur, 0, ',', '.') }}
                    </span>
                </div>
                <div class="border-t pt-2 flex justify-between font-semibold">
                    <span class="text-gray-700">Total Gaji</span>
                    <span class="text-green-700 text-base">
                        Rp {{ number_format($detail->total_gaji, 0, ',', '.') }}
                    </span>
                </div>
            </div>

        </div>

    @empty
        <div class="bg-white rounded-xl shadow-sm p-10 text-center text-gray-400">
            Belum ada slip gaji tersedia.
        </div>
    @endforelse

@endsection