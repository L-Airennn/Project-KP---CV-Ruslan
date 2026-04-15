@extends('layouts.admin')

@section('title', 'Data Karyawan')
@section('page-title', 'Data Karyawan')

@section('content')

    {{-- Tombol Tambah --}}
    <div class="flex justify-end mb-4">
        <a href="{{ route('admin.employees.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium
                  px-4 py-2.5 rounded-lg transition duration-200">
            + Tambah Karyawan
        </a>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-4 text-left">No</th>
                    <th class="px-6 py-4 text-left">Nama</th>
                    <th class="px-6 py-4 text-left">Divisi</th>
                    <th class="px-6 py-4 text-left">Gaji Harian</th>
                    <th class="px-6 py-4 text-left">No. HP</th>
                    <th class="px-6 py-4 text-left">Status</th>
                    <th class="px-6 py-4 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($employees as $index => $employee)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-6 py-4">
                            <p class="font-medium text-gray-800">{{ $employee->nama }}</p>
                            <p class="text-xs text-gray-400">{{ $employee->user->email }}</p>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $employee->divisi }}</td>
                        <td class="px-6 py-4 text-gray-600">
                            Rp {{ number_format($employee->gaji_harian, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $employee->no_hp ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @if ($employee->status === 'aktif')
                                <span class="bg-green-100 text-green-700 text-xs
                                             font-medium px-2.5 py-1 rounded-full">
                                    Aktif
                                </span>
                            @else
                                <span class="bg-red-100 text-red-600 text-xs
                                             font-medium px-2.5 py-1 rounded-full">
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('admin.employees.edit', $employee->id) }}"
                                   class="bg-yellow-100 hover:bg-yellow-200 text-yellow-700
                                          text-xs font-medium px-3 py-1.5 rounded-lg transition">
                                    Edit
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('admin.employees.destroy', $employee->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus karyawan ini?')">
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
                            Belum ada data karyawan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection