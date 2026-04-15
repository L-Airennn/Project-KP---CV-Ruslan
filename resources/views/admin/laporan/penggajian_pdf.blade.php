<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penggajian</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: "Times New Roman", Times, serif; font-size: 10pt; color: #000; }
        .page { padding: 1cm 1.5cm; }
        .kop { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 12px; }
        .kop h1 { font-size: 14pt; font-weight: bold; text-transform: uppercase; }
        .kop p { font-size: 9pt; }
        .judul { text-align: center; margin: 10px 0 16px; }
        .judul h2 { font-size: 12pt; font-weight: bold; text-transform: uppercase; text-decoration: underline; }
        .judul p { font-size: 9pt; margin-top: 2px; }
        .tipe-label { font-size: 9pt; font-weight: bold; color: #1d4ed8; margin-bottom: 4px; }
        .periode { font-size: 10pt; font-weight: bold; margin: 12px 0 4px; border-bottom: 1px solid #ddd; padding-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th { background: #f3f4f6; padding: 6px 8px; text-align: left; font-size: 9pt; border: 1px solid #ddd; }
        td { padding: 5px 8px; font-size: 9pt; border: 1px solid #ddd; }
        tr:nth-child(even) { background: #f9fafb; }
        .total-row { font-weight: bold; background: #f3f4f6 !important; }
        .ttd { margin-top: 20px; }
        .ttd img { height: 50px; display: block; margin: 6px 0; }
    </style>
</head>
<body>
<div class="page">

    <div class="kop">
        <h1>{{ $setting->nama_perusahaan }}</h1>
        <p>{{ $setting->alamat }} | Telp: {{ $setting->telepon }}</p>
    </div>

    <div class="judul">
        <h2>Laporan Penggajian Karyawan</h2>
        <p class="tipe-label">Tipe: {{ ucfirst($tipe) }}</p>
        <p>
            Periode:
            {{ \Carbon\Carbon::parse($tanggalMulai)->translatedFormat('d/F/Y') }}
            s/d
            {{ \Carbon\Carbon::parse($tanggalSelesai)->translatedFormat('d/F/Y') }}
        </p>
    </div>

    {{-- Tipe Harian: detail per periode --}}
    @if ($tipe === 'harian')
        @forelse ($payrolls as $payroll)
            <p class="periode">
                {{ ucfirst($payroll->tipe) }} —
                {{ \Carbon\Carbon::parse($payroll->tanggal_mulai)->translatedFormat('d/F/Y') }}
                s/d
                {{ \Carbon\Carbon::parse($payroll->tanggal_selesai)->translatedFormat('d/F/Y') }}
            </p>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Karyawan</th>
                        <th>Divisi</th>
                        <th>Gaji Harian</th>
                        <th>Total Hadir</th>
                        <th>Total Lembur</th>
                        <th>Total Gaji</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payroll->details as $index => $detail)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $detail->employee->nama }}</td>
                            <td>{{ $detail->employee->divisi }}</td>
                            <td>Rp {{ number_format($detail->employee->gaji_harian, 0, ',', '.') }}</td>
                            <td>{{ $detail->total_hadir }} hari</td>
                            <td>Rp {{ number_format($detail->total_lembur, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($detail->total_gaji, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <tr class="total-row">
                        <td colspan="6" style="text-align:right">Total Keseluruhan</td>
                        <td>Rp {{ number_format($payroll->details->sum('total_gaji'), 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        @empty
            <p style="text-align:center; margin-top:20px">Tidak ada data penggajian.</p>
        @endforelse

    {{-- Tipe Bulanan: rekap per karyawan --}}
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Karyawan</th>
                    <th>Divisi</th>
                    <th>Total Hadir</th>
                    <th>Total Lembur</th>
                    <th>Total Gaji</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rekapBulanan as $index => $rekap)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $rekap['nama'] }}</td>
                        <td>{{ $rekap['divisi'] }}</td>
                        <td>{{ $rekap['total_hadir'] }} hari</td>
                        <td>Rp {{ number_format($rekap['total_lembur'], 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($rekap['total_gaji'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center">Tidak ada data</td>
                    </tr>
                @endforelse
                @if ($rekapBulanan->count() > 0)
                    <tr class="total-row">
                        <td colspan="5" style="text-align:right">Total Keseluruhan</td>
                        <td>Rp {{ number_format($rekapBulanan->sum('total_gaji'), 0, ',', '.') }}</td>
                    </tr>
                @endif
            </tbody>
        </table>
    @endif

    <div class="ttd">
        <table style="border:none; width:auto; float:right;">
            <tr>
                <td style="border:none; text-align:center; padding:0;">
                    <p>{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                    <p>{{ $setting->jabatan_penandatangan }},</p>
                    @if ($setting->tanda_tangan)
                        <img src="{{ storage_path('app/public/' . $setting->tanda_tangan) }}"
                             alt="TTD">
                    @else
                        <div style="height:50px;"></div>
                    @endif
                    <p style="border-top:1px solid #000; padding-top:4px; font-weight:bold;">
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