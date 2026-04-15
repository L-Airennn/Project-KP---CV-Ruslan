@extends('layouts.admin')

@section('title', 'Tambah Lembur')
@section('page-title', 'Tambah Lembur')

@section('content')

    <div class="bg-white rounded-xl shadow-sm p-6 max-w-2xl">

        <form action="{{ route('admin.overtimes.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Karyawan --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Karyawan</label>
                <select name="employee_id"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                               focus:outline-none focus:ring-2 focus:ring-blue-500
                               @error('employee_id') border-red-400 @enderror">
                    <option value="">-- Pilih Karyawan --</option>
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}"
                            {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                            {{ $employee->nama }} — {{ $employee->divisi }}
                        </option>
                    @endforeach
                </select>
                @error('employee_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tanggal --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-500
                              @error('tanggal') border-red-400 @enderror">
                @error('tanggal')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Jam Lembur --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Jam Lembur
                </label>
                <div class="relative">
                    <input type="number" name="jam_lembur" id="jam_lembur"
                        value="{{ old('jam_lembur') }}"
                        step="0.5" min="0.5" max="12"
                        placeholder="cth: 2.5"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                                focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <span class="absolute right-4 top-2.5 text-sm text-gray-400">jam</span>
                </div>
                @error('jam_lembur')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Upah Lembur --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Upah Lembur/Jam (Rp)
                </label>
                <input type="number" name="upah_lembur" id="upah_per_jam"
                    value="{{ old('upah_lembur') }}"
                    placeholder="cth: 5000"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                            focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('upah_lembur')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Preview Hasil --}}
            <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 text-sm">
                <p class="text-gray-600">Total Upah Lembur:</p>
                <p class="text-lg font-bold text-blue-700 mt-1" id="preview_upah">Rp 0</p>
            </div>

            {{-- Tombol --}}
            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium
                               px-6 py-2.5 rounded-lg transition duration-200">
                    Simpan
                </button>
                <a href="{{ route('admin.overtimes.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700">
                    Batal
                </a>
            </div>

        </form>
    </div>

    <script>
        const jamInput  = document.getElementById('jam_lembur');
        const upahInput = document.getElementById('upah_per_jam');
        const preview   = document.getElementById('preview_upah');

        function hitungUpah() {
            const jam  = parseFloat(jamInput.value) || 0;
            const upah = parseFloat(upahInput.value) || 0;
            const total = jam * upah;
            preview.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        jamInput.addEventListener('input', hitungUpah);
        upahInput.addEventListener('input', hitungUpah);
    </script>

@endsection