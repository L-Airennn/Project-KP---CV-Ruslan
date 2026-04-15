@extends('layouts.karyawan')

@section('title', 'Absensi Saya')
@section('page-title', 'Absensi Saya')

@section('content')

    {{-- Filter Bulan --}}
    <div class="bg-white rounded-xl shadow-sm p-4 mb-4">
        <form action="{{ route('karyawan.attendances') }}" method="GET"
              class="flex items-center gap-3">
            <label class="text-sm font-medium text-gray-700">Bulan:</label>
            <select name="bulan"
                    class="border border-gray-300 rounded-lg px-4 py-2 text-sm
                           focus:outline-none focus:ring-2 focus:ring-green-500">
                @foreach ([1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',
                           6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',
                           10=>'Oktober',11=>'November',12=>'Desember'] as $num => $nama)
                    <option value="{{ $num }}" {{ $bulan == $num ? 'selected' : '' }}>
                        {{ $nama }}
                    </option>
                @endforeach
            </select>
            <input type="number" name="tahun" value="{{ $tahun }}"
                   min="2020" max="2099"
                   class="border border-gray-300 rounded-lg px-4 py-2 text-sm w-24
                          focus:outline-none focus:ring-2 focus:ring-green-500">
            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white text-sm
                           font-medium px-4 py-2 rounded-lg transition">
                Tampilkan
            </button>
        </form>
    </div>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-2 gap-4 mb-4">
        <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-green-700">
                {{ $attendances->where('status', 'hadir')->count() }}
            </p>
            <p class="text-sm text-green-600 mt-1">Hari Hadir</p>
        </div>
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-red-600">
                {{ $attendances->where('status', 'tidak_hadir')->count() }}
            </p>
            <p class="text-sm text-red-500 mt-1">Hari Tidak Hadir</p>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-4 text-left">No</th>
                    <th class="px-6 py-4 text-left">Tanggal</th>
                    <th class="px-6 py-4 text-left">Hari</th>
                    <th class="px-6 py-4 text-left">Jam Masuk</th>
                    <th class="px-6 py-4 text-left">Jam Keluar</th>
                    <th class="px-6 py-4 text-left">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($attendances as $index => $attendance)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-gray-800">
                            {{ \Carbon\Carbon::parse($attendance->tanggal)->translatedFormat('d/F/Y') }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ $attendance->jam_masuk ? \Carbon\Carbon::parse($attendance->jam_masuk)->format('H:i') : '—' }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ $attendance->jam_keluar ? \Carbon\Carbon::parse($attendance->jam_keluar)->format('H:i') : '—' }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ \Carbon\Carbon::parse($attendance->tanggal)->translatedFormat('d/F/Y') }}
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
                        <td colspan="4" class="px-6 py-10 text-center text-gray-400">
                            Belum ada data absensi untuk periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection