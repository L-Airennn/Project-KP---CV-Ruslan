@extends('layouts.admin')

@section('title', 'Laporan Absensi')
@section('page-title', 'Laporan Absensi')

@section('content')

    {{-- Filter --}}
    <div class="bg-white rounded-xl shadow-sm p-5 mb-5">
        <form action="{{ route('admin.laporan.absensi') }}" method="GET"
              class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Divisi</label>
                <select name="divisi"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                               focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Divisi</option>
                    @foreach ($divisis as $d)
                        <option value="{{ $d }}" {{ $divisi === $d ? 'selected' : '' }}>
                            {{ $d }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Laporan</label>
                <select name="tipe"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                            focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="harian"  {{ $tipe === 'harian'  ? 'selected' : '' }}>Harian</option>
                    <option value="bulanan" {{ $tipe === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-sm
                               font-medium px-4 py-2.5 rounded-lg transition">
                    Tampilkan
                </button>
            </div>

        </form>
    </div>

    {{-- Tombol Export --}}
    <div class="flex justify-end mb-4">
        <a href="{{ route('admin.laporan.absensi.pdf', request()->query()) }}"
           class="flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white
                  text-sm font-medium px-4 py-2.5 rounded-lg transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Export PDF
        </a>
    </div>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-3 gap-4 mb-5">
        <div class="bg-white rounded-xl shadow-sm p-4 text-center">
            <p class="text-2xl font-bold text-gray-800">{{ $attendances->count() }}</p>
            <p class="text-sm text-gray-500 mt-1">Total Data</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 text-center">
            <p class="text-2xl font-bold text-green-600">
                {{ $attendances->where('status', 'hadir')->count() }}
            </p>
            <p class="text-sm text-gray-500 mt-1">Total Hadir</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 text-center">
            <p class="text-2xl font-bold text-red-500">
                {{ $attendances->where('status', 'tidak_hadir')->count() }}
            </p>
            <p class="text-sm text-gray-500 mt-1">Total Tidak Hadir</p>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-4 text-left">No</th>
                    <th class="px-6 py-4 text-left">Tanggal</th>
                    <th class="px-6 py-4 text-left">Nama Karyawan</th>
                    <th class="px-6 py-4 text-left">Divisi</th>
                    <th class="px-6 py-4 text-left">Jam Masuk</th>
                    <th class="px-6 py-4 text-left">Jam Keluar</th>
                    <th class="px-6 py-4 text-left">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($attendances as $index => $attendance)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ Carbon\Carbon::parse($attendance->tanggal)->translatedFormat('d/F/Y')}}
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-800">
                            {{ $attendance->employee->nama }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $attendance->employee->divisi }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $attendance->jam_masuk ? \Carbon\Carbon::parse($attendance->jam_masuk)->format('H:i') : '—' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $attendance->jam_keluar ? \Carbon\Carbon::parse($attendance->jam_keluar)->format('H:i') : '—' }}</td>
                        <td class="px-6 py-4">
                            @if ($attendance->status === 'hadir')
                                <span class="bg-green-100 text-green-700 text-xs
                                             font-medium px-2.5 py-1 rounded-full">Hadir</span>
                            @else
                                <span class="bg-red-100 text-red-600 text-xs
                                             font-medium px-2.5 py-1 rounded-full">Tidak Hadir</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                            Tidak ada data absensi pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Tabel Rekap Bulanan (hanya muncul jika tipe bulanan) --}}
        @if ($tipe === 'bulanan')
            <div class="bg-white rounded-xl shadow-sm overflow-hidden mt-5">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-700">Rekap Bulanan Per Karyawan</h3>
                </div>
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4 text-left">No</th>
                            <th class="px-6 py-4 text-left">Nama Karyawan</th>
                            <th class="px-6 py-4 text-left">Divisi</th>
                            <th class="px-6 py-4 text-left">Total Hadir</th>
                            <th class="px-6 py-4 text-left">Total Tidak Hadir</th>
                            <th class="px-6 py-4 text-left">Total Hari</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($rekapBulanan as $index => $rekap)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 font-medium text-gray-800">{{ $rekap['nama'] }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $rekap['divisi'] }}</td>
                                <td class="px-6 py-4 text-green-600 font-medium">{{ $rekap['total_hadir'] }} hari</td>
                                <td class="px-6 py-4 text-red-500 font-medium">{{ $rekap['total_tidak'] }} hari</td>
                                <td class="px-6 py-4 text-gray-600">{{ $rekap['total_hari'] }} hari</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                                    Tidak ada data.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>

        <script>
        const tipeSelect     = document.querySelector('select[name="tipe"]');
        const tanggalMulai   = document.querySelector('input[name="tanggal_mulai"]');
        const tanggalSelesai = document.querySelector('input[name="tanggal_selesai"]');

        function updateTanggalLaporan() {
            const tipe  = tipeSelect.value;
            const today = new Date();
            const pad   = n => String(n).padStart(2, '0');

            const tahun = today.getFullYear();
            const bulan = today.getMonth(); // 0-indexed

            if (tipe === 'harian') {
                // Harian: hari ini saja
                const todayStr = `${tahun}-${pad(bulan + 1)}-${pad(today.getDate())}`;
                tanggalMulai.value      = todayStr;
                tanggalSelesai.value    = todayStr;
                tanggalSelesai.readOnly = true;
                tanggalMulai.readOnly   = true;

            } else if (tipe === 'bulanan') {
                // Bulanan: tanggal 1 sampai akhir bulan ini
                const akhir = new Date(tahun, bulan + 1, 0);
                tanggalMulai.value      = `${tahun}-${pad(bulan + 1)}-01`;
                tanggalSelesai.value    = `${akhir.getFullYear()}-${pad(akhir.getMonth() + 1)}-${pad(akhir.getDate())}`;
                tanggalSelesai.readOnly = true;
                tanggalMulai.readOnly   = true;

            } else {
                // Belum dipilih: buka kembali
                tanggalMulai.readOnly   = false;
                tanggalSelesai.readOnly = false;
            }
        }

        tipeSelect.addEventListener('change', updateTanggalLaporan);

        // Jalankan saat halaman dibuka jika tipe sudah terpilih
        if (tipeSelect.value) {
            updateTanggalLaporan();
        }
    </script>

@endsection