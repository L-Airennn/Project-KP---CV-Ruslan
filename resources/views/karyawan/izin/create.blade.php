@extends('layouts.karyawan')

@section('title', 'Ajukan Izin')
@section('page-title', 'Ajukan Izin / Sakit')

@section('content')

    <div class="bg-white rounded-xl shadow-sm p-6 max-w-lg">

        <form action="{{ route('karyawan.izin.store') }}" method="POST"
              enctype="multipart/form-data" class="space-y-5">
            @csrf

            {{-- Tipe --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tipe</label>
                <div class="flex items-center gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="tipe" value="izin"
                               {{ old('tipe', 'izin') === 'izin' ? 'checked' : '' }}
                               class="text-green-600">
                        <span class="text-sm text-gray-700">Izin</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="tipe" value="sakit"
                               {{ old('tipe') === 'sakit' ? 'checked' : '' }}
                               class="text-green-600">
                        <span class="text-sm text-gray-700">Sakit</span>
                    </label>
                </div>
                @error('tipe')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tanggal --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:ring-2 focus:ring-green-500
                              @error('tanggal') border-red-400 @enderror">
                @error('tanggal')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Keterangan --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Keterangan
                    <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <textarea name="keterangan" rows="3"
                          placeholder="Tuliskan alasan izin atau keterangan sakit..."
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                                 focus:outline-none focus:ring-2 focus:ring-green-500
                                 @error('keterangan') border-red-400 @enderror">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Upload Foto Surat (Wajib) --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Foto / Scan Surat
                    <span class="text-red-500">*</span>
                </label>
                <p class="text-xs text-gray-400 mb-2">
                    Upload foto surat izin atau surat dokter. Format: JPG, PNG, PDF. Maks 2MB.
                </p>
                <input type="file" name="foto_surat" accept=".jpg,.jpeg,.png,.pdf"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:ring-2 focus:ring-green-500
                              @error('foto_surat') border-red-400 @enderror">
                @error('foto_surat')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Upload Foto Bukti Tambahan (Opsional) --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Foto Bukti Tambahan
                    <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <p class="text-xs text-gray-400 mb-2">
                    Bisa berupa foto kondisi sakit, foto acara, atau bukti lainnya.
                    Format: JPG, PNG, PDF. Maks 2MB.
                </p>
                <input type="file" name="foto_bukti" accept=".jpg,.jpeg,.png,.pdf"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:ring-2 focus:ring-green-500
                              @error('foto_bukti') border-red-400 @enderror">
                @error('foto_bukti')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white text-sm font-medium
                               px-6 py-2.5 rounded-lg transition duration-200">
                    Kirim Pengajuan
                </button>
                <a href="{{ route('karyawan.izin.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700">
                    Batal
                </a>
            </div>

        </form>
    </div>

@endsection