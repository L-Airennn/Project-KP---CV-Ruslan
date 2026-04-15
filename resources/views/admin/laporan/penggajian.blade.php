@extends('layouts.admin')

@section('title', 'Laporan Penggajian')
@section('page-title', 'Laporan Penggajian')

@section('content')

    {{-- Filter --}}
    <div class="bg-white rounded-xl shadow-sm p-5 mb-5">
        <form action="{{ route('admin.laporan.penggajian') }}" method="GET"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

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
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Laporan</label>
                <select name="tipe"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                            focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="harian"  {{ $tipe === 'harian'  ? 'selected' : '' }}>Harian</option>
                    <option value="bulanan" {{ $tipe === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm
                               font-medium px-4 py-2.5 rounded-lg transition">
                    Tampilkan
                </button>
            </div>

        </form>
    </div>

    {{-- Tombol Export --}}
    <div class="flex justify-end mb-4">
        <a href="{{ route('admin.laporan.penggajian.pdf', request()->query()) }}"
           class="flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white
                  text-sm font-medium px-4 py-2.5 rounded-lg transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Export PDF
        </a>
    </div>

    {{-- Tabel --}}
    @forelse ($payrolls as $payroll)
        <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-5">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="font-semibold text-gray-800">
                        {{ ucfirst($payroll->tipe) }} —
                        {{ \Carbon\Carbon::parse($payroll->tanggal_mulai)->translatedFormat('d/F/Y') }}
                        s/d
                        {{ \Carbon\Carbon::parse($payroll->tanggal_selesai)->translatedFormat('d/F/Y') }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-0.5">
                        Digenerate: {{ \Carbon\Carbon::parse($payroll->tanggal_generate)->translatedFormat('d/F/Y') }}
                    </p>
                </div>
                <p class="font-bold text-gray-800">
                    Total: Rp {{ number_format($payroll->details->sum('total_gaji'), 0, ',', '.') }}
                </p>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3 text-left">No</th>
                        <th class="px-6 py-3 text-left">Nama Karyawan</th>
                        <th class="px-6 py-3 text-left">Divisi</th>
                        <th class="px-6 py-3 text-left">Total Hadir</th>
                        <th class="px-6 py-3 text-left">Total Lembur</th>
                        <th class="px-6 py-3 text-left">Total Gaji</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($payroll->details as $index => $detail)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3 text-gray-500">{{ $index + 1 }}</td>
                            <td class="px-6 py-3 font-medium text-gray-800">{{ $detail->employee->nama }}</td>
                            <td class="px-6 py-3 text-gray-600">{{ $detail->employee->divisi }}</td>
                            <td class="px-6 py-3 text-gray-600">{{ $detail->total_hadir }} hari</td>
                            <td class="px-6 py-3 text-gray-600">
                                Rp {{ number_format($detail->total_lembur, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-3 font-semibold text-gray-800">
                                Rp {{ number_format($detail->total_gaji, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @empty
        <div class="bg-white rounded-xl shadow-sm p-10 text-center text-gray-400">
            Tidak ada data penggajian pada periode ini.
        </div>
    @endforelse

    @if ($tipe === 'bulanan')
        <div class="bg-white rounded-xl shadow-sm overflow-hidden mt-5">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-700">Rekap Bulanan Penggajian Per Karyawan</h3>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4 text-left">No</th>
                        <th class="px-6 py-4 text-left">Nama Karyawan</th>
                        <th class="px-6 py-4 text-left">Divisi</th>
                        <th class="px-6 py-4 text-left">Total Hadir</th>
                        <th class="px-6 py-4 text-left">Total Lembur</th>
                        <th class="px-6 py-4 text-left">Total Gaji</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($rekapBulanan as $index => $rekap)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 font-medium text-gray-800">{{ $rekap['nama'] }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $rekap['divisi'] }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $rekap['total_hadir'] }} hari</td>
                            <td class="px-6 py-4 text-gray-600">
                                Rp {{ number_format($rekap['total_lembur'], 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-gray-800">
                                Rp {{ number_format($rekap['total_gaji'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                                Tidak ada data penggajian pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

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