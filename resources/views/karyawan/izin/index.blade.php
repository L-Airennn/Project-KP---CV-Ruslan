@extends('layouts.karyawan')

@section('title', 'Riwayat Izin')
@section('page-title', 'Riwayat Izin / Sakit')

@section('content')

@if (session('error'))
    <div class="bg-red-50 border border-red-200 text-red-600 text-sm
                rounded-lg px-4 py-3 mb-4">
        {{ session('error') }}
    </div>
@endif

    <div class="flex justify-end mb-4">
        <a href="{{ route('karyawan.izin.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white text-sm font-medium
                  px-4 py-2.5 rounded-lg transition duration-200">
            + Ajukan Izin
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-4 text-left">No</th>
                    <th class="px-6 py-4 text-left">Tanggal</th>
                    <th class="px-6 py-4 text-left">Tipe</th>
                    <th class="px-6 py-4 text-left">Keterangan</th>
                    <th class="px-6 py-4 text-left">Status</th>
                    <th class="px-6 py-4 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($izins as $index => $izin)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-gray-800">
                            {{ \Carbon\Carbon::parse($izin->tanggal)->translatedFormat('d/F/Y')}}
                        </td>
                        <td class="px-6 py-4">
                            @if ($izin->tipe === 'izin')
                                <span class="bg-blue-100 text-blue-700 text-xs
                                             font-medium px-2.5 py-1 rounded-full">
                                    Izin
                                </span>
                            @else
                                <span class="bg-orange-100 text-orange-700 text-xs
                                             font-medium px-2.5 py-1 rounded-full">
                                    Sakit
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ $izin->keterangan ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            @if ($izin->status === 'pending')
                                <span class="bg-yellow-100 text-yellow-700 text-xs
                                             font-medium px-2.5 py-1 rounded-full">
                                    Menunggu
                                </span>
                            @elseif ($izin->status === 'disetujui')
                                <span class="bg-green-100 text-green-700 text-xs
                                             font-medium px-2.5 py-1 rounded-full">
                                    Disetujui
                                </span>
                            @else
                                <span class="bg-red-100 text-red-600 text-xs
                                             font-medium px-2.5 py-1 rounded-full">
                                    Ditolak
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            @if ($izin->status === 'disetujui')
                                <a href="{{ route('karyawan.izin.surat', $izin->id) }}"
                                class="bg-blue-100 hover:bg-blue-200 text-blue-700
                                        text-xs font-medium px-3 py-1.5 rounded-lg transition">
                                    Cetak Surat
                                </a>
                            @else
                                <span class="text-gray-300 text-xs">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                            Belum ada pengajuan izin.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection