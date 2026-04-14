<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Promo Produk Admin</title>
    <style>
        * {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }

        .text-center { text-align: center; }
        .text-right  { text-align: right; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        th, td {
            border: 1px solid #000;
            padding: 4px 6px;
        }
        th {
            background: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }

        /* KOP SERAGAM */
        .kop-wrapper {
            width: 100%;
            border-bottom: 1px solid #000;
            padding-bottom: 8px;
            margin-bottom: 8px;
        }
        .logo-box {
            width: 70px;
            height: 70px;
            border: 1px solid #000;
            float: left;
        }
        .kop-text {
            text-align: center;
        }
        .kop-text h2 {
            margin: 0;
            font-size: 14px;
        }
        .kop-text p {
            margin: 2px 0;
        }
        .clear { clear: both; }

        .title {
            text-align: center;
            margin-top: 10px;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .periode {
            margin-bottom: 10px;
            text-align: center;
        }

        .footer {
            margin-top: 40px;
            width: 100%;
        }
        .footer-right {
            width: 250px;
            float: right;
            text-align: center;
        }
        .ttd-space {
            margin-top: 40px;
        }
    </style>
</head>
<body>

    {{-- KOP SURAT --}}
    <div class="kop-wrapper">
        <div class="logo-box">
            {{-- <img src="..." style="width:70px;height:70px;"> --}}
        </div>
        <div class="kop-text">
            <h2>WARUNG KAUM</h2>
            <p>Jl. Contoh Alamat No. 22, Kota Contoh</p>
            <p>Telp: 0812-3456-7890</p>
        </div>
        <div class="clear"></div>
    </div>

    {{-- JUDUL --}}
    <div class="title">
        LAPORAN PROMO PRODUK ADMIN
    </div>

    {{-- PERIODE --}}
    <div class="periode">
        @if($from && $to)
            Periode:
            {{ \Carbon\Carbon::parse($from)->format('d M Y') }}
            -
            {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
        @else
            Semua Promo
        @endif
    </div>

    {{-- TABEL --}}
    <table>
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th style="width: 90px;">Harga Awal</th>
                <th style="width: 90px;">Harga Promo</th>
                <th>Judul Promo</th>
                <th style="width: 140px;">Tanggal Promo</th>
            </tr>
        </thead>

        <tbody>
        @forelse($promos as $promo)
            <tr>
                <td>{{ $promo->product->nama ?? '-' }}</td>
                <td class="text-right">
                    Rp {{ number_format($promo->product->harga ?? 0, 0, ',', '.') }}
                </td>
                <td class="text-right">
                    Rp {{ number_format($promo->harga_promo, 0, ',', '.') }}
                </td>
                <td>{{ $promo->judul }}</td>
                <td class="text-center">
                    {{ \Carbon\Carbon::parse($promo->mulai)->format('d M Y') }}
                    -
                    {{ \Carbon\Carbon::parse($promo->selesai)->format('d M Y') }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada data promo.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{-- TANDA TANGAN --}}
    <div class="footer">
        @php
            $today = \Carbon\Carbon::now()->format('d F Y');
        @endphp
        <div class="footer-right">
            <div>Kota Contoh, {{ $today }}</div>
            <div class="ttd-space">
                Mengetahui,<br>
                Admin WA-KA
                <br><br><br>
                <u>________________________</u>
            </div>
        </div>
        <div style="clear:both;"></div>
    </div>

</body>
</html>
