@extends('layouts.admin')

@section('title', 'Edit Lembur')
@section('page-title', 'Edit Lembur')

@section('content')

    <div class="bg-white rounded-xl shadow-sm p-6 max-w-2xl">

        <form action="{{ route('admin.overtimes.update', $overtime->id) }}"
              method="POST" class="space-y-5">
            @csrf
            @method('PUT')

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
                            {{ old('employee_id', $overtime->employee_id) == $employee->id ? 'selected' : '' }}>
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
                <input type="date" name="tanggal"
                       value="{{ old('tanggal', $overtime->tanggal) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-500
                              @error('tanggal') border-red-400 @enderror">
                @error('tanggal')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Jam Lembur --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jam Lembur</label>
                <div class="relative">
                    <input type="number" name="jam_lembur"
                           value="{{ old('jam_lembur', $overtime->jam_lembur) }}"
                           step="0.5" min="0.5" max="12"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500
                                  @error('jam_lembur') border-red-400 @enderror">
                    <span class="absolute right-4 top-2.5 text-sm text-gray-400">jam</span>
                </div>
                @error('jam_lembur')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Upah Lembur --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Upah Lembur (Rp)
                </label>
                <input type="number" name="upah_lembur"
                       value="{{ old('upah_lembur', $overtime->upah_lembur) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-500
                              @error('upah_lembur') border-red-400 @enderror">
                @error('upah_lembur')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium
                               px-6 py-2.5 rounded-lg transition duration-200">
                    Perbarui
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
        const upahInput = document.getElementById('upah_lembur');
        const preview   = document.getElementById('preview_upah');

        function hitungUpah() {
            const jam  = parseFloat(jamInput.value) || 0;
            const upah = parseFloat(upahInput.value) || 0;
            const total = jam * upah;
            preview.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        jamInput.addEventListener('input', hitungUpah);
        upahInput.addEventListener('input', hitungUpah);

        // Tampilkan preview langsung saat halaman edit dibuka
        hitungUpah();
    </script>

@endsection