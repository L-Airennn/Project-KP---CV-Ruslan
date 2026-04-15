@extends('layouts.admin')

@section('title', 'Generate Penggajian')
@section('page-title', 'Generate Penggajian')

@section('content')

    <div class="bg-white rounded-xl shadow-sm p-6 max-w-lg">

        <div class="bg-blue-50 border border-blue-200 text-blue-700 text-sm
                    rounded-lg px-4 py-3 mb-6">
            Sistem akan otomatis menghitung gaji semua karyawan aktif berdasarkan
            data absensi dan lembur pada periode yang dipilih.
        </div>

        <form action="{{ route('admin.payrolls.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Tipe --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Tipe Penggajian
                </label>
                <select name="tipe" id="tipe"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                               focus:outline-none focus:ring-2 focus:ring-blue-500
                               @error('tipe') border-red-400 @enderror">
                    <option value="">-- Pilih Tipe --</option>
                    <option value="harian"  {{ old('tipe') === 'harian'  ? 'selected' : '' }}>Harian</option>
                    <option value="bulanan" {{ old('tipe') === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                </select>
                @error('tipe')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tanggal Mulai --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Tanggal Mulai
                </label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai"
                       value="{{ old('tanggal_mulai') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-500
                              @error('tanggal_mulai') border-red-400 @enderror">
                @error('tanggal_mulai')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tanggal Selesai --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Tanggal Selesai
                </label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai"
                       value="{{ old('tanggal_selesai') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-500
                              @error('tanggal_selesai') border-red-400 @enderror">
                @error('tanggal_selesai')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Preview --}}
            <div id="preview_periode"
                 class="hidden bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-600">
            </div>

            {{-- Tombol --}}
            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium
                               px-6 py-2.5 rounded-lg transition duration-200">
                    Generate Sekarang
                </button>
                <a href="{{ route('admin.payrolls.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700">
                    Batal
                </a>
            </div>

        </form>
    </div>

    <script>
        const tipeSelect     = document.getElementById('tipe');
        const tanggalMulai   = document.getElementById('tanggal_mulai');
        const tanggalSelesai = document.getElementById('tanggal_selesai');
        const preview        = document.getElementById('preview_periode');

        const namaBulan = [
            'Januari','Februari','Maret','April','Mei','Juni',
            'Juli','Agustus','September','Oktober','November','Desember'
        ];

        function formatTanggal(dateStr) {
            const d = new Date(dateStr + 'T00:00:00'); // ← fix timezone shift
            return d.getDate() + '/' + namaBulan[d.getMonth()] + '/' + d.getFullYear();
        }

        function updateTanggal() {
            const tipe  = tipeSelect.value;
            const today = new Date();
            const pad   = n => String(n).padStart(2, '0');
            const tahun = today.getFullYear();
            const bulan = today.getMonth(); // 0-indexed

            if (tipe === 'harian') {
                const todayStr = `${tahun}-${pad(bulan + 1)}-${pad(today.getDate())}`;
                tanggalMulai.value      = todayStr;
                tanggalSelesai.value    = todayStr;
                tanggalMulai.readOnly   = true;
                tanggalSelesai.readOnly = true;

            } else if (tipe === 'bulanan') {
                const akhir = new Date(tahun, bulan + 1, 0); // hari terakhir bulan ini
                tanggalMulai.value      = `${tahun}-${pad(bulan + 1)}-01`;
                tanggalSelesai.value    = `${tahun}-${pad(bulan + 1)}-${pad(akhir.getDate())}`;
                tanggalMulai.readOnly   = true;
                tanggalSelesai.readOnly = true;

            } else {
                tanggalMulai.value      = '';
                tanggalSelesai.value    = '';
                tanggalMulai.readOnly   = false;
                tanggalSelesai.readOnly = false;
            }

            tampilkanPreview();
        }

        function tampilkanPreview() {
            const tipe    = tipeSelect.value;
            const mulai   = tanggalMulai.value;
            const selesai = tanggalSelesai.value;

            if (tipe && mulai && selesai) {
                const label = { harian: 'Harian', bulanan: 'Bulanan' };
                preview.classList.remove('hidden');
                preview.innerHTML = `
                    <span class="font-medium">Periode ${label[tipe] ?? tipe}:</span>
                    ${formatTanggal(mulai)} s/d ${formatTanggal(selesai)}
                `;
            } else {
                preview.classList.add('hidden');
            }
        }

        // ← hanya listen ke tipeSelect, bukan tanggal (itu yang bikin bug)
        tipeSelect.addEventListener('change', updateTanggal);

        // Jalankan sekali saat page load kalau ada old value (setelah validasi gagal)
        if (tipeSelect.value) updateTanggal();
    </script>


@endsection