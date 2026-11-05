<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Semua Stiker Label</title>
    <style>
        .sticker {
            border: 2px solid #00923f;
            border-radius: 6px;
            font-size: 13pt;
            padding: 12px;
            max-width: 13.5cm;
            margin: 0 auto 20px auto;
            background-color: #fff;
            page-break-inside: avoid;
        }
        .sticker img {
            display: block;
            margin: 0 auto 8px auto;
        }
        .button-container {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
            margin-top: 20px;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: none !important;
                padding: 0;
                margin: 0;
            }
            .sticker {
                border: 2px solid #00923f !important;
                box-shadow: none !important;
                margin-bottom: 15px;
            }
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="button-container no-print">
    <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">
        &larr; Kembali ke Inventaris
    </a>
    <button class="btn btn-success" onclick="window.print()">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer me-1" viewBox="0 0 16 16">
            <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>
            <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/>
        </svg>
        Cetak Semua Stiker ({{ count($barangs) }} Barang)
    </button>
</div>

<div class="container">
    @foreach($barangs as $barang)
        <div class="sticker shadow-sm">
            <img src="{{ asset('assets/images/logos/logo_rs_3.png') }}" style="width: 12cm; height: 2.5cm; object-fit: contain;" alt="Logo RS Dian Husada">
            <table class="table-borderless w-100">
                <tr>
                    <td style="width: 130px;" class="ps-2 py-1"><strong>Nama Barang</strong></td>
                    <td style="width: 10px;" class="py-1"><strong>:</strong></td>
                    <td class="ps-2 py-1 fw-bold">{{ $barang->nama_barang }}</td>
                </tr>
                <tr>
                    <td class="ps-2 py-1"><strong>Kode Barang</strong></td>
                    <td class="py-1"><strong>:</strong></td>
                    <td class="ps-2 py-1 fw-bold text-success">{{ $barang->kode_barang }}</td>
                </tr>
                <tr>
                    <td class="ps-2 py-1"><strong>Unit Kerja</strong></td>
                    <td class="py-1"><strong>:</strong></td>
                    <td class="ps-2 py-1">
                        {{ $barang->unitKerja->unit_kerja ?? '-' }}
                        @if($barang->unitKerjaTurunan)
                            <span class="text-muted">({{ $barang->unitKerjaTurunan->nama_turunan }})</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    @endforeach
</div>
</body>
</html>
