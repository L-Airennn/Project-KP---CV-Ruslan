@extends('layouts.admin')

@section('title', 'Data Penggajian')
@section('page-title', 'Data Penggajian')

@section('content')

    {{-- Tombol Generate --}}
    <div class="flex justify-end mb-4">
        <a href="{{ route('admin.payrolls.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium
                  px-4 py-2.5 rounded-lg transition duration-200">
            + Generate Penggajian
        </a>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-4 text-left">No</th>
                    <th class="px-6 py-4 text-left">Tipe</th>
                    <th class="px-6 py-4 text-left">Periode</th>
                    <th class="px-6 py-4 text-left">Tanggal Generate</th>
                    <th class="px-6 py-4 text-left">Total Karyawan</th>
                    <th class="px-6 py-4 text-left">Total Gaji</th>
                    <th class="px-6 py-4 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($payrolls as $index => $payroll)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-6 py-4">
                            @php
                                $badge = [
                                    'harian'  => 'bg-blue-100 text-blue-700',
                                    'mingguan' => 'bg-purple-100 text-purple-700',
                                    'bulanan' => 'bg-green-100 text-green-700',
                                ];
                            @endphp
                            <span class="text-xs font-medium px-2.5 py-1 rounded-full
                                        {{ $badge[$payroll->tipe] ?? '' }}">
                                {{ ucfirst($payroll->tipe) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ \Carbon\Carbon::parse($payroll->tanggal_mulai)->translatedFormat('d/F/Y')}}
                            —
                            {{ \Carbon\Carbon::parse($payroll->tanggal_selesai)->translatedFormat('d/F/Y')}}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ \Carbon\Carbon::parse($payroll->tanggal_generate)->translatedFormat('d/F/Y') }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ $payroll->details->count() }} karyawan
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            Rp {{ number_format($payroll->details->sum('total_gaji'), 0, ',', '.') }}
                        </td>
                        
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.payrolls.show', $payroll->id) }}"
                                class="bg-blue-100 hover:bg-blue-200 text-blue-700
                                        text-xs font-medium px-3 py-1.5 rounded-lg transition">
                                    Detail
                                </a>

                                <form action="{{ route('admin.payrolls.destroy', $payroll->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data penggajian ini? Data tidak bisa dikembalikan.')">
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
                        <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                            Belum ada data penggajian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection