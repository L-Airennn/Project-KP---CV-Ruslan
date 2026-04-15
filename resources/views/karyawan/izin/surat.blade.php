<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat {{ ucfirst($izin->tipe) }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: "Times New Roman", Times, serif; font-size: 12pt; color: #000; line-height: 1.6; }
        .page { padding: 2cm 2.5cm; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop h1 { font-size: 16pt; font-weight: bold; text-transform: uppercase; }
        .kop h2 { font-size: 11pt; font-weight: normal; }
        .kop p { font-size: 10pt; }
        .judul { text-align: center; margin: 24px 0 20px; }
        .judul h3 { font-size: 14pt; font-weight: bold; text-transform: uppercase; text-decoration: underline; }
        .data-table { width: 100%; margin: 16px 0; }
        .data-table tr td:first-child { width: 160px; font-weight: bold; vertical-align: top; }
        .data-table tr td:nth-child(2) { width: 10px; vertical-align: top; }
        .isi p { margin-bottom: 10px; text-align: justify; }
        .ttd { margin-top: 40px; }
        .ttd-right { text-align: center; float: right; width: 220px; }
        .ttd-right img { height: 70px; object-fit: contain; margin: 8px auto; display: block; }
        .ttd-right .nama { font-weight: bold; border-top: 1px solid #000; padding-top: 4px; margin-top: 4px; }
    </style>
</head>
<body>
<div class="page">

    {{-- Kop Surat --}}
    <div class="kop">
        <h1>{{ $setting->nama_perusahaan }}</h1>
        <h2>Usaha Produksi Mie Ayam dan Pangsit</h2>
        <p>{{ $setting->alamat }} | Telp: {{ $setting->telepon }}</p>
    </div>

    {{-- Judul --}}
    <div class="judul">
        <h3>Surat Keterangan {{ $izin->tipe === 'izin' ? 'Izin' : 'Sakit' }}</h3>
    </div>

    {{-- Nomor --}}
    <table style="margin-bottom: 16px;">
        <tr>
            <td style="width:140px; font-weight:bold">Nomor Surat</td>
            <td>:</td>
            <td>{{ str_pad($izin->id, 4, '0', STR_PAD_LEFT) }}/SK-{{ strtoupper($izin->tipe) }}/{{ date('Y') }}</td>
        </tr>
    </table>

    {{-- Isi Surat --}}
    <div class="isi">
        <p>Yang bertanda tangan di bawah ini, pihak manajemen {{ $setting->nama_perusahaan }}
           menerangkan bahwa:</p>

        <table class="data-table">
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td>{{ $employee->nama }}</td>
            </tr>
            <tr>
                <td>Divisi</td>
                <td>:</td>
                <td>{{ $employee->divisi }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td>{{ \Carbon\Carbon::parse($izin->tanggal)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td>Jenis</td>
                <td>:</td>
                <td>{{ $izin->tipe === 'izin' ? 'Izin' : 'Sakit' }}</td>
            </tr>
            @if ($izin->keterangan)
            <tr>
                <td>Keterangan</td>
                <td>:</td>
                <td>{{ $izin->keterangan }}</td>
            </tr>
            @endif
        </table>

        <>
            Karyawan yang bersangkutan telah mendapatkan persetujuan
            {{ $izin->tipe }} 
            pada tanggal tersebut di atas.</p>

        <p>Demikian surat keterangan ini dibuat untuk digunakan sebagaimana mestinya.</p>
    </div>

    {{-- Tanda Tangan --}}
    <div class="ttd">
        <div class="ttd-right">
            <p>{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p>{{ $setting->jabatan_penandatangan }},</p>

            {{-- Tanda tangan otomatis muncul jika sudah diupload --}}
            @if ($setting->tanda_tangan)
                <img src="{{ storage_path('app/public/' . $setting->tanda_tangan) }}"
                     alt="Tanda Tangan">
            @else
                <div style="height: 70px;"></div>
            @endif

            <p class="nama">{{ $setting->nama_penandatangan }}</p>
        </div>
        <div style="clear: both;"></div>
    </div>

</div>
</body>
</html>