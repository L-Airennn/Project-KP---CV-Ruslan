@extends('layouts.admin')

@section('title', 'Pengaturan Surat')
@section('page-title', 'Pengaturan Surat')

@section('content')

    <div class="bg-white rounded-xl shadow-sm p-6 max-w-2xl">

        <form action="{{ route('admin.settings.update') }}" method="POST"
              enctype="multipart/form-data" class="space-y-5">
            @csrf

            {{-- Informasi Perusahaan --}}
            <div class="border-b pb-4">
                <h3 class="text-sm font-semibold text-gray-700 mb-4">Informasi Perusahaan</h3>
                <div class="space-y-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Perusahaan
                        </label>
                        <input type="text" name="nama_perusahaan"
                               value="{{ old('nama_perusahaan', $setting->nama_perusahaan) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500
                                      @error('nama_perusahaan') border-red-400 @enderror">
                        @error('nama_perusahaan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                        <textarea name="alamat" rows="2"
                                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                                         focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('alamat', $setting->alamat) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
                        <input type="text" name="telepon"
                               value="{{ old('telepon', $setting->telepon) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                </div>
            </div>

            {{-- Informasi Penandatangan --}}
            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-4">Informasi Penandatangan</h3>
                <div class="space-y-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Penandatangan
                        </label>
                        <input type="text" name="nama_penandatangan"
                               value="{{ old('nama_penandatangan', $setting->nama_penandatangan) }}"
                               placeholder="cth: Bapak Ruslan"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500
                                      @error('nama_penandatangan') border-red-400 @enderror">
                        @error('nama_penandatangan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Jabatan Penandatangan
                        </label>
                        <input type="text" name="jabatan_penandatangan"
                               value="{{ old('jabatan_penandatangan', $setting->jabatan_penandatangan) }}"
                               placeholder="cth: Direktur / Manager"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500
                                      @error('jabatan_penandatangan') border-red-400 @enderror">
                        @error('jabatan_penandatangan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Upload Tanda Tangan --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Tanda Tangan
                            <span class="text-gray-400 font-normal">(format PNG, maks 2MB)</span>
                        </label>

                        {{-- Preview tanda tangan yang sudah ada --}}
                        @if ($setting->tanda_tangan)
                            <div class="mb-2 p-3 bg-gray-50 rounded-lg inline-block">
                                <p class="text-xs text-gray-500 mb-1">Tanda tangan saat ini:</p>
                                <img src="{{ Storage::url($setting->tanda_tangan) }}"
                                     alt="Tanda Tangan"
                                     class="h-16 object-contain">
                            </div>
                        @endif

                        <input type="file" name="tanda_tangan" accept=".png"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500
                                      @error('tanda_tangan') border-red-400 @enderror">
                        <p class="text-xs text-gray-400 mt-1">
                            Tips: gunakan foto tanda tangan dengan background transparan (PNG).
                        </p>
                        @error('tanda_tangan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- Tombol --}}
            <div class="pt-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium
                               px-6 py-2.5 rounded-lg transition duration-200">
                    Simpan Pengaturan
                </button>
            </div>

        </form>
    </div>

@endsection