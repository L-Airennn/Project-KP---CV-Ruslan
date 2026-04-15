@extends('layouts.admin')

@section('title', 'Input Absensi')
@section('page-title', 'Input Absensi')

@section('content')

    <div class="bg-white rounded-xl shadow-sm p-6">

        <form action="{{ route('admin.attendances.store') }}" method="POST">
            @csrf

            {{-- Tanggal --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="{{ $tanggal }}"
                       class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-500
                              @error('tanggal') border-red-400 @enderror">
                @error('tanggal')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Jam Masuk & Keluar --}}
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jam Masuk</label>
                    <input type="time" name="jam_masuk" value="{{ old('jam_masuk', '08:00') }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                                focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jam Keluar</label>
                    <input type="time" name="jam_keluar" value="{{ old('jam_keluar', '17:00') }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                                focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            {{-- Tombol Tandai Semua --}}
            <div class="flex items-center gap-3 mb-4">
                <button type="button" onclick="tandaiSemua('hadir')"
                        class="bg-green-100 hover:bg-green-200 text-green-700 text-sm
                               font-medium px-4 py-2 rounded-lg transition">
                    ✓ Tandai Semua Hadir
                </button>
                <button type="button" onclick="tandaiSemua('tidak_hadir')"
                        class="bg-red-100 hover:bg-red-200 text-red-600 text-sm
                               font-medium px-4 py-2 rounded-lg transition">
                    ✗ Tandai Semua Tidak Hadir
                </button>
            </div>

            {{-- Tabel Checklist --}}
            <div class="overflow-hidden rounded-xl border border-gray-200">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4 text-left">Nama Karyawan</th>
                            <th class="px-6 py-4 text-left">Divisi</th>
                            <th class="px-6 py-4 text-center">Hadir</th>
                            <th class="px-6 py-4 text-center">Tidak Hadir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($employees as $employee)
                            <tr class="hover:bg-gray-50" id="row-{{ $employee->id }}">
                                <td class="px-6 py-4 font-medium text-gray-800">
                                    {{ $employee->nama }}
                                    @if (in_array($employee->id, $sudahAbsen))
                                        <span class="text-xs text-blue-500 ml-1">(sudah absen)</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ $employee->divisi }}</td>

                                {{-- Radio Hadir --}}
                                <td class="px-6 py-4 text-center">
                                    <input type="radio"
                                           name="kehadiran[{{ $employee->id }}]"
                                           value="hadir"
                                           class="w-4 h-4 text-green-600 cursor-pointer"
                                           {{ in_array($employee->id, $sudahAbsen) ? 'checked' : '' }}
                                           onchange="highlightRow({{ $employee->id }}, 'hadir')">
                                </td>

                                {{-- Radio Tidak Hadir --}}
                                <td class="px-6 py-4 text-center">
                                    <input type="radio"
                                           name="kehadiran[{{ $employee->id }}]"
                                           value="tidak_hadir"
                                           class="w-4 h-4 text-red-500 cursor-pointer"
                                           onchange="highlightRow({{ $employee->id }}, 'tidak_hadir')">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-gray-400">
                                    Tidak ada karyawan aktif.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Tombol Simpan --}}
            <div class="flex items-center gap-3 mt-6">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium
                               px-6 py-2.5 rounded-lg transition duration-200">
                    Simpan Absensi
                </button>
                <a href="{{ route('admin.attendances.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700">
                    Batal
                </a>
            </div>

        </form>
    </div>

    <script>
        // Tandai semua karyawan sekaligus
        function tandaiSemua(status) {
            document.querySelectorAll(`input[type="radio"][value="${status}"]`)
                    .forEach(radio => {
                        radio.checked = true;
                        const id = radio.name.match(/\d+/)[0];
                        highlightRow(id, status);
                    });
        }

        // Highlight baris sesuai status
        function highlightRow(id, status) {
            const row = document.getElementById(`row-${id}`);
            row.classList.remove('bg-green-50', 'bg-red-50');
            if (status === 'hadir') {
                row.classList.add('bg-green-50');
            } else {
                row.classList.add('bg-red-50');
            }
        }

        // Highlight baris yang sudah absen saat halaman dibuka
        document.querySelectorAll('input[type="radio"]:checked').forEach(radio => {
            const id = radio.name.match(/\d+/)[0];
            highlightRow(id, radio.value);
        });
    </script>

@endsection