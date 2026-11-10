<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>BAST Mutasi - {{ $mutasi->nomor_mutasi }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #333;
            margin: 20px 25px;
        }
        .header-table {
            width: 100%;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header-table td {
            vertical-align: middle;
            border: none;
        }
        .title-section {
            text-align: center;
            margin-bottom: 25px;
        }
        .title-section h3 {
            margin: 0;
            font-size: 14pt;
            text-transform: uppercase;
            text-decoration: underline;
        }
        .title-section p {
            margin: 4px 0 0 0;
            font-size: 10pt;
            font-family: monospace;
        }
        .content-table {
            width: 100%;
            margin-bottom: 15px;
        }
        .content-table td {
            vertical-align: top;
            padding: 3px 0;
        }
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0 20px 0;
        }
        .table-data th, .table-data td {
            border: 1px solid #444;
            padding: 8px 10px;
            font-size: 10pt;
        }
        .table-data th {
            background-color: #f2f2f2;
            text-align: center;
        }
        .signature-table {
            width: 100%;
            margin-top: 40px;
            page-break-inside: avoid;
        }
        .signature-table td {
            text-align: center;
            vertical-align: top;
            width: 33.3%;
            font-size: 10pt;
        }
        .signature-space {
            height: 70px;
        }
    </style>
</head>
<body>

<!-- Kop Surat -->
<table class="header-table">
    <tr>
        <td style="width: 85px;">
            <img src="{{ public_path('assets/images/logos/LOGO_RS.png') }}" width="75" height="75" alt="Logo RS">
        </td>
        <td style="text-align: center;">
            <h2 style="margin: 0; font-size: 16pt; color: #00703c;">RUMAH SAKIT DIAN HUSADA</h2>
            <p style="margin: 3px 0; font-size: 9pt;">Jl. Raya Gemekan No. 77, Sooko, Kec. Sooko, Kabupaten Mojokerto, Jawa Timur 61361</p>
            <p style="margin: 0; font-size: 9pt;">Telp: (0321) 327771 | Email: rsdianhusada@gmail.com | Website: www.rsdianhusada.co.id</p>
        </td>
    </tr>
</table>

<!-- Judul Surat -->
<div class="title-section">
    <h3>BERITA ACARA SERAH TERIMA (BAST) MUTASI BARANG</h3>
    <p>Nomor: {{ $mutasi->nomor_mutasi }}</p>
</div>

<!-- Paragraf Pengantar -->
<p style="text-align: justify; margin-bottom: 15px;">
    Pada hari ini, <strong>{{ \Carbon\Carbon::parse($mutasi->tanggal_mutasi)->translatedFormat('l') }}</strong>,
    tanggal <strong>{{ \Carbon\Carbon::parse($mutasi->tanggal_mutasi)->translatedFormat('d F Y') }}</strong>,
    telah dilaksanakan pemindahan / mutasi aset barang inventaris rumah sakit antara pihak-pihak di bawah ini:
</p>

<!-- Identitas Para Pihak -->
<table class="content-table" style="margin-left: 15px;">
    <tr>
        <td style="width: 30px;"><strong>I.</strong></td>
        <td style="width: 180px;"><strong>Nama Penyerah</strong></td>
        <td style="width: 10px;">:</td>
        <td>{{ $mutasi->nama_penyerah ?: ($mutasi->user->name ?? '-') }}</td>
    </tr>
    <tr>
        <td></td>
        <td><strong>Unit Kerja Asal</strong></td>
        <td>:</td>
        <td>
            {{ $mutasi->unitKerjaAsal->unit_kerja ?? '-' }}
            @if($mutasi->unitKerjaTurunanAsal)
                - Ruang/Kamar: {{ $mutasi->unitKerjaTurunanAsal->nama_turunan }}
            @endif
        </td>
    </tr>
    <tr>
        <td colspan="4" style="padding-top: 6px;"><i>Selanjutnya disebut sebagai <strong>PIHAK PERTAMA (Yang Menyerahkan)</strong>.</i></td>
    </tr>

    <tr>
        <td style="padding-top: 10px;"><strong>II.</strong></td>
        <td style="padding-top: 10px;"><strong>Nama Penerima</strong></td>
        <td style="padding-top: 10px;">:</td>
        <td style="padding-top: 10px;">{{ $mutasi->nama_penerima ?: 'Penanggung Jawab / Kepala Ruangan Unit Tujuan' }}</td>
    </tr>
    <tr>
        <td></td>
        <td><strong>Unit Kerja Tujuan</strong></td>
        <td>:</td>
        <td>
            {{ $mutasi->unitKerjaTujuan->unit_kerja ?? '-' }}
            @if($mutasi->unitKerjaTurunanTujuan)
                - Ruang/Kamar: {{ $mutasi->unitKerjaTurunanTujuan->nama_turunan }}
            @endif
        </td>
    </tr>
    <tr>
        <td colspan="4" style="padding-top: 6px;"><i>Selanjutnya disebut sebagai <strong>PIHAK KEDUA (Yang Menerima)</strong>.</i></td>
    </tr>
</table>

<p style="margin-top: 15px; margin-bottom: 5px;">
    Kedua belah pihak sepakat melakukan serah terima pemindahan aset barang inventaris dengan rincian sebagai berikut:
</p>

<!-- Tabel Barang -->
<table class="table-data">
    <thead>
    <tr>
        <th style="width: 30px;">No</th>
        <th>Nama Barang</th>
        <th>Kode Barang</th>
        <th>No. Seri Pabrikan</th>
        <th>Merk / Jenis</th>
        <th>Kondisi Fisik</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td style="text-align: center;">1</td>
        <td><strong>{{ $mutasi->barang->nama_barang ?? '-' }}</strong></td>
        <td style="text-align: center; font-family: monospace;">{{ $mutasi->barang->kode_barang ?? '-' }}</td>
        <td style="text-align: center;">{{ $mutasi->barang->no_seri ?: '-' }}</td>
        <td>{{ $mutasi->barang->merkBarang->merk_barang ?? '-' }} / {{ $mutasi->barang->jenisBarang->jenis_barang ?? '-' }}</td>
        <td style="text-align: center;">{{ $mutasi->barang->kondisiBarang->kondisi_barang ?? 'Normal' }}</td>
    </tr>
    </tbody>
</table>

<!-- Alasan & Keterangan -->
<table class="content-table" style="margin-top: 10px;">
    <tr>
        <td style="width: 140px;"><strong>Alasan Pemindahan</strong></td>
        <td style="width: 10px;">:</td>
        <td>{{ $mutasi->alasan_mutasi }}</td>
    </tr>
    @if($mutasi->keterangan)
        <tr>
            <td><strong>Catatan / Aksesoris</strong></td>
            <td>:</td>
            <td>{{ $mutasi->keterangan }}</td>
        </tr>
    @endif
</table>

<p style="text-align: justify; margin-top: 15px;">
    Demikian Berita Acara Serah Terima (BAST) ini dibuat dalam keadaan sadar dan tanpa paksaan dari pihak manapun untuk dipergunakan sebagaimana mestinya sebagai bukti pencatatan aset Rumah Sakit Dian Husada.
</p>

<!-- Kolom Tanda Tangan -->
<table class="signature-table">
    <tr>
        <td>
            PIHAK PERTAMA<br>
            Yang Menyerahkan,
            <div class="signature-space"></div>
            <strong><u>{{ $mutasi->nama_penyerah ?: ($mutasi->user->name ?? '...........................') }}</u></strong><br>
            <small>{{ $mutasi->unitKerjaAsal->unit_kerja ?? 'Unit Asal' }}</small>
        </td>
        <td>
            Mengetahui,<br>
            IPSRS / Pengelola Inventaris,
            <div class="signature-space"></div>
            <strong><u>( .......................................... )</u></strong><br>
            <small>RS Dian Husada</small>
        </td>
        <td>
            PIHAK KEDUA<br>
            Yang Menerima,
            <div class="signature-space"></div>
            <strong><u>{{ $mutasi->nama_penerima ?: '( .......................................... )' }}</u></strong><br>
            <small>{{ $mutasi->unitKerjaTujuan->unit_kerja ?? 'Unit Tujuan' }}</small>
        </td>
    </tr>
</table>

</body>
</html>

