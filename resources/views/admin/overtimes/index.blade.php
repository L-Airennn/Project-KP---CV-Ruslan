@extends('layouts.admin')

@section('title', 'Data Lembur')
@section('page-title', 'Data Lembur')

@section('content')

    {{-- Tombol Tambah --}}
    <div class="flex justify-end mb-4">
        <a href="{{ route('admin.overtimes.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium
                  px-4 py-2.5 rounded-lg transition duration-200">
            + Tambah Lembur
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
                    <th class="px-6 py-4 text-left">Jam Lembur</th>
                    <th class="px-6 py-4 text-left">Upah/Jam</th>
                    <th class="px-6 py-4 text-left">Total Upah</th>
                    <th class="px-6 py-4 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($overtimes as $index => $overtime)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 font-medium text-gray-800">
                            {{ $overtime->employee->nama }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ $overtime->employee->divisi }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ \Carbon\Carbon::parse($overtime->tanggal)->translatedFormat('d/F/Y') }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ $overtime->jam_lembur }} jam
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            Rp {{ number_format($overtime->upah_lembur, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            Rp {{ number_format($overtime->total_upah, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('admin.overtimes.edit', $overtime->id) }}"
                                   class="bg-yellow-100 hover:bg-yellow-200 text-yellow-700
                                          text-xs font-medium px-3 py-1.5 rounded-lg transition">
                                    Edit
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('admin.overtimes.destroy', $overtime->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data lembur ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-100 hover:bg-red-200 text-red-600
                                                   text-xs font-medium px-3 py-1.5 rounded-lg transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                            Belum ada data lembur.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection