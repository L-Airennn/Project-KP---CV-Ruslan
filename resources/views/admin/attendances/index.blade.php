@extends('layouts.admin')

@section('title', 'Data Absensi')
@section('page-title', 'Data Absensi')

@section('content')

    {{-- Filter Tanggal --}}
    <div class="bg-white rounded-xl shadow-sm p-4 mb-4">
        <form action="{{ route('admin.attendances.index') }}" method="GET"
              class="flex items-center gap-3">
            <label class="text-sm font-medium text-gray-700">Tanggal:</label>
            <input type="date" name="tanggal" value="{{ $tanggal }}"
                   class="border border-gray-300 rounded-lg px-4 py-2 text-sm
                          focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white text-sm
                           font-medium px-4 py-2 rounded-lg transition">
                Filter
            </button>
        </form>
    </div>

    {{-- Tombol Input Absensi --}}
    <div class="flex justify-end mb-4">
        <a href="{{ route('admin.attendances.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium
                  px-4 py-2.5 rounded-lg transition duration-200">
            + Input Absensi
        </a>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-4 text-left">No</th>
                    <th class="px-6 py-4 text-left">Nama Karyawan</th>
                    <th class="px-6 py-4 text-left">Divisi</th>
                    <th class="px-6 py-4 text-left">Tanggal</th>
                    <th class="px-6 py-4 text-left">Jam Masuk</th>
                    <th class="px-6 py-4 text-left">Jam Keluar</th>
                    <th class="px-6 py-4 text-left">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($attendances as $index => $attendance)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 font-medium text-gray-800">
                            {{ $attendance->employee->nama }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ $attendance->employee->divisi }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ \Carbon\Carbon::parse($attendance->tanggal)->translatedFormat('d/F/Y') }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ $attendance->jam_masuk ? \Carbon\Carbon::parse($attendance->jam_masuk)->format('H:i') : '—' }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ $attendance->jam_keluar ? \Carbon\Carbon::parse($attendance->jam_keluar)->format('H:i') : '—' }}
                        </td>
                        <td class="px-6 py-4">
                            @if ($attendance->status === 'hadir')
                                <span class="bg-green-100 text-green-700 text-xs
                                             font-medium px-2.5 py-1 rounded-full">
                                    Hadir
                                </span>
                            @else
                                <span class="bg-red-100 text-red-600 text-xs
                                             font-medium px-2.5 py-1 rounded-full">
                                    Tidak Hadir
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-400">
                            Belum ada data absensi untuk tanggal ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection