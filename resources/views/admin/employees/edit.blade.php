@extends('layouts.admin')

@section('title', 'Edit Karyawan')
@section('page-title', 'Edit Karyawan')

@section('content')

    <div class="bg-white rounded-xl shadow-sm p-6 max-w-2xl">

        <form action="{{ route('admin.employees.update', $employee->id) }}"
              method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Informasi Akun --}}
            <div class="border-b pb-4 mb-2">
                <h3 class="text-sm font-semibold text-gray-700 mb-4">Informasi Akun Login</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Lengkap
                        </label>
                        <input type="text" name="name"
                               value="{{ old('name', $employee->user->name) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500
                                      @error('name') border-red-400 @enderror">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email"
                               value="{{ old('email', $employee->user->email) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500
                                      @error('email') border-red-400 @enderror">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Password Baru
                            <span class="text-gray-400 font-normal">(kosongkan jika tidak diubah)</span>
                        </label>
                        <input type="password" name="password"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                </div>
            </div>

            {{-- Informasi Karyawan --}}
            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-4">Informasi Karyawan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Karyawan
                        </label>
                        <input type="text" name="nama"
                               value="{{ old('nama', $employee->nama) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500
                                      @error('nama') border-red-400 @enderror">
                        @error('nama')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Divisi</label>
                        <select name="divisi"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                                    focus:outline-none focus:ring-2 focus:ring-blue-500
                                    @error('divisi') border-red-400 @enderror">
                            <option value="">-- Pilih Divisi --</option>
                            @foreach ([
                                'Produksi Mie Ayam',
                                'Supir',
                                'Juru Masak',
                                'Cleaning Service'
                            ] as $divisi)
                                <option value="{{ $divisi }}"
                                    {{ old('divisi', $employee->divisi) === $divisi ? 'selected' : '' }}>
                                    {{ $divisi }}
                                </option>
                            @endforeach
                        </select>
                        @error('divisi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Gaji Harian (Rp)
                        </label>
                        <input type="number" name="gaji_harian"
                               value="{{ old('gaji_harian', $employee->gaji_harian) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500
                                      @error('gaji_harian') border-red-400 @enderror">
                        @error('gaji_harian')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No. HP</label>
                        <input type="text" name="no_hp"
                               value="{{ old('no_hp', $employee->no_hp) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                                       focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="aktif"
                                {{ old('status', $employee->status) === 'aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="nonaktif"
                                {{ old('status', $employee->status) === 'nonaktif' ? 'selected' : '' }}>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                </div>
            </div>

            {{-- Tombol --}}
            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium
                               px-6 py-2.5 rounded-lg transition duration-200">
                    Perbarui
                </button>
                <a href="{{ route('admin.employees.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700">
                    Batal
                </a>
            </div>

        </form>
    </div>

@endsection