@extends('layouts.admin')

@section('title', 'Detail Penggajian')
@section('page-title', 'Detail Penggajian')

@section('content')

    {{-- Info Periode --}}
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <div>
                <p class="text-xs text-gray-500 mb-1">Tipe</p>
                <p class="font-semibold text-gray-800">{{ ucfirst($payroll->tipe) }}</p>
            </div>

            <div>
                <p class="text-xs text-gray-500 mb-1">Periode</p>
                <p class="font-semibold text-gray-800">
                    {{ \Carbon\Carbon::parse($payroll->tanggal_mulai)->translatedFormat('d/F/Y') }}
                    —
                    {{ \Carbon\Carbon::parse($payroll->tanggal_selesai)->translatedFormat('d/F/Y') }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500 mb-1">Tanggal Generate</p>
                <p class="font-semibold text-gray-800">
                    {{ \Carbon\Carbon::parse($payroll->tanggal_generate)->translatedFormat('d/F/Y') }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500 mb-1">Total Pengeluaran Gaji</p>
                <p class="font-semibold text-gray-800">
                    Rp {{ number_format($details->sum('total_gaji'), 0, ',', '.') }}
                </p>
            </div>

        </div>
    </div>

    {{-- Tabel Detail --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-4 text-left">No</th>
                    <th class="px-6 py-4 text-left">Nama Karyawan</th>
                    <th class="px-6 py-4 text-left">Divisi</th>
                    <th class="px-6 py-4 text-left">Gaji Harian</th>
                    <th class="px-6 py-4 text-left">Total Hadir</th>
                    <th class="px-6 py-4 text-left">Total Lembur</th>
                    <th class="px-6 py-4 text-left">Total Gaji</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($details as $index => $detail)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 font-medium text-gray-800">
                            {{ $detail->employee->nama }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ $detail->employee->divisi }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            Rp {{ number_format($detail->employee->gaji_harian, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ $detail->total_hadir }} hari
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            Rp {{ number_format($detail->total_lembur, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 font-semibold text-gray-800">
                            Rp {{ number_format($detail->total_gaji, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                            Belum ada detail penggajian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if ($details->count() > 0)
                <tfoot class="bg-gray-50 font-semibold text-gray-700">
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-right">Total Keseluruhan:</td>
                        <td class="px-6 py-4">
                            Rp {{ number_format($details->sum('total_gaji'), 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>

    <div class="mt-4">
        <a href="{{ route('admin.payrolls.index') }}"
           class="text-sm text-gray-500 hover:text-gray-700">
            ← Kembali ke daftar penggajian
        </a>
    </div>

@endsection