<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Absensi</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: "Times New Roman", Times, serif; font-size: 10pt; color: #000; }
        .page { padding: 1cm 1.5cm; }
        .kop { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 12px; }
        .kop h1 { font-size: 14pt; font-weight: bold; text-transform: uppercase; }
        .kop p { font-size: 9pt; }
        .judul { text-align: center; margin: 10px 0; }
        .judul h2 { font-size: 12pt; font-weight: bold; text-transform: uppercase; text-decoration: underline; }
        .judul p { font-size: 9pt; margin-top: 2px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #f3f4f6; padding: 6px 8px; text-align: left; font-size: 9pt; border: 1px solid #ddd; }
        td { padding: 5px 8px; font-size: 9pt; border: 1px solid #ddd; }
        tr:nth-child(even) { background: #f9fafb; }
        .badge-hadir { color: #065f46; font-weight: bold; }
        .badge-tidak { color: #991b1b; font-weight: bold; }
        .ringkasan { margin: 10px 0; font-size: 9pt; }
        .ringkasan span { margin-right: 20px; }
        .ttd { margin-top: 30px; font-size: 9pt; }
        .ttd img { height: 50px; display: block; margin: 6px 0; }
        .tipe-label { font-size: 9pt; font-weight: bold; color: #1d4ed8; margin-bottom: 4px; }
    </style>
</head>
<body>
<div class="page">

    <div class="kop">
        <h1>{{ $setting->nama_perusahaan }}</h1>
        <p>{{ $setting->alamat }} | Telp: {{ $setting->telepon }}</p>
    </div>

    <div class="judul">
        <h2>Laporan Absensi Karyawan</h2>
        <p class="tipe-label">Tipe: {{ ucfirst($tipe) }}</p>
        <p>
            Periode:
            {{ \Carbon\Carbon::parse($tanggalMulai)->translatedFormat('d/F/Y') }}
            s/d
            {{ \Carbon\Carbon::parse($tanggalSelesai)->translatedFormat('d/F/Y') }}
            {{ $divisi ? '| Divisi: ' . $divisi : '' }}
        </p>
    </div>

    <div class="ringkasan">
        <span>Total Data: <strong>{{ $attendances->count() }}</strong></span>
        <span>Hadir: <strong>{{ $attendances->where('status', 'hadir')->count() }}</strong></span>
        <span>Tidak Hadir: <strong>{{ $attendances->where('status', 'tidak_hadir')->count() }}</strong></span>
    </div>

    {{-- Tipe Harian: tampilkan detail per baris --}}
    @if ($tipe === 'harian')
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Karyawan</th>
                    <th>Divisi</th>
                    <th>Jam Masuk</th>
                    <th>Jam Keluar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($attendances as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d/F/Y') }}</td>
                        <td>{{ $item->employee->nama }}</td>
                        <td>{{ $item->employee->divisi }}</td>
                        <td>{{ $item->jam_masuk ? \Carbon\Carbon::parse($item->jam_masuk)->format('H:i') : '—' }}</td>
                        <td>{{ $item->jam_keluar ? \Carbon\Carbon::parse($item->jam_keluar)->format('H:i') : '—' }}</td>
                        <td class="{{ $item->status === 'hadir' ? 'badge-hadir' : 'badge-tidak' }}">
                            {{ $item->status === 'hadir' ? 'Hadir' : 'Tidak Hadir' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    {{-- Tipe Bulanan: tampilkan rekap per karyawan --}}
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Karyawan</th>
                    <th>Divisi</th>
                    <th>Total Hadir</th>
                    <th>Total Tidak Hadir</th>
                    <th>Total Hari</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rekapBulanan as $index => $rekap)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $rekap['nama'] }}</td>
                        <td>{{ $rekap['divisi'] }}</td>
                        <td class="badge-hadir">{{ $rekap['total_hadir'] }} hari</td>
                        <td class="badge-tidak">{{ $rekap['total_tidak'] }} hari</td>
                        <td>{{ $rekap['total_hari'] }} hari</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif

    <div class="ttd">
        <table style="border: none; width: auto; float: right;">
            <tr>
                <td style="border: none; text-align: center; padding: 0;">
                    <p>{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                    <p>{{ $setting->jabatan_penandatangan }},</p>
                    @if ($setting->tanda_tangan)
                        <img src="{{ storage_path('app/public/' . $setting->tanda_tangan) }}"
                             alt="TTD">
                    @else
                        <div style="height: 50px;"></div>
                    @endif
                    <p style="border-top: 1px solid #000; padding-top: 4px; font-weight: bold;">
                        {{ $setting->nama_penandatangan }}
                    </p>
                </td>
            </tr>
        </table>
        <div style="clear:both"></div>
    </div>

</div>
</body>
</html>