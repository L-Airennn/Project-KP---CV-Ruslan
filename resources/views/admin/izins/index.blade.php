@extends('layouts.admin')

@section('title', 'Pengajuan Izin')
@section('page-title', 'Pengajuan Izin / Sakit')
@section('content')

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-4 text-left">No</th>
                    <th class="px-6 py-4 text-left">Nama Karyawan</th>
                    <th class="px-6 py-4 text-left">Tanggal</th>
                    <th class="px-6 py-4 text-left">Tipe</th>
                    <th class="px-6 py-4 text-left">Keterangan</th>
                    <th class="px-6 py-4 text-left">Status</th>
                    <th class="px-6 py-4 text-left">Bukti</th>
                    <th class="px-6 py-4 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($izins as $index => $izin)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 font-medium text-gray-800">
                            {{ $izin->employee->nama }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ \Carbon\Carbon::parse($izin->tanggal)->translatedFormat('d/F/Y')}}
                        </td>
                        <td class="px-6 py-4">
                            @if ($izin->tipe === 'izin')
                                <span class="bg-blue-100 text-blue-700 text-xs
                                             font-medium px-2.5 py-1 rounded-full">
                                    Izin
                                </span>
                            @else
                                <span class="bg-orange-100 text-orange-700 text-xs
                                             font-medium px-2.5 py-1 rounded-full">
                                    Sakit
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ $izin->keterangan ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex flex-col gap-1">
                                @if ($izin->foto_surat)
                                    <a href="{{ Storage::url($izin->foto_surat) }}" target="_blank"
                                    class="text-blue-600 hover:underline text-xs">
                                        Lihat Surat
                                    </a>
                                @endif
                                @if ($izin->foto_bukti)
                                    <a href="{{ Storage::url($izin->foto_bukti) }}" target="_blank"
                                    class="text-blue-600 hover:underline text-xs">
                                        Lihat Bukti
                                    </a>
                                @endif
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            @if ($izin->status === 'pending')
                                <span class="bg-yellow-100 text-yellow-700 text-xs
                                             font-medium px-2.5 py-1 rounded-full">
                                    Menunggu
                                </span>
                            @elseif ($izin->status === 'disetujui')
                                <span class="bg-green-100 text-green-700 text-xs
                                             font-medium px-2.5 py-1 rounded-full">
                                    Disetujui
                                </span>
                            @else
                                <span class="bg-red-100 text-red-600 text-xs
                                             font-medium px-2.5 py-1 rounded-full">
                                    Ditolak
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if ($izin->status === 'pending')
                                <div class="flex items-center gap-2">
                                    {{-- Setujui --}}
                                    <form action="{{ route('admin.izins.approve', $izin->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="bg-green-100 hover:bg-green-200 text-green-700
                                                       text-xs font-medium px-3 py-1.5 rounded-lg transition">
                                            Setujui
                                        </button>
                                    </form>

                                    {{-- Tolak --}}
                                    <form action="{{ route('admin.izins.reject', $izin->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="bg-red-100 hover:bg-red-200 text-red-600
                                                       text-xs font-medium px-3 py-1.5 rounded-lg transition">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-gray-400 text-xs">Sudah diproses</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                            Belum ada pengajuan izin.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection