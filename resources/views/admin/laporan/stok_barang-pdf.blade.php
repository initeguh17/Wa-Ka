<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Barang</title>
    <style>
        * {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }

        .text-center { text-align: center; }
        .text-right  { text-align: right; }

        .mt-2 { margin-top: 8px; }
        .mt-4 { margin-top: 16px; }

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
            font-weight: bold;
            text-align: center;
            background: #f0f0f0;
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
        .kop-text { text-align:center; }
        .kop-text h2 {
            margin: 0;
            font-size: 14px;
        }
        .kop-text p {
            margin: 2px 0;
        }
        .clear { clear: both; }

        .title {
            text-align:center;
            margin-top: 10px;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight:bold;
            text-transform: uppercase;
        }

        /* FOOTER */
        .footer {
            margin-top: 40px;
            width: 100%;
        }
        .footer-right {
            width: 250px;
            float: right;
            text-align: center;
        }
        .ttd-space { margin-top: 40px; }
    </style>
</head>

<body>

    {{-- KOP SURAT --}}
    <div class="kop-wrapper">
        <div class="logo-box">
            {{-- <img src="..." alt=""> --}}
        </div>
        <div class="kop-text">
            <h2>WARUNG KAUM</h2>
            <p>Jl. Raya Contoh No. 22, Kota Contoh</p>
            <p>Telp: 0812-3456-7890</p>
        </div>
        <div class="clear"></div>
    </div>

    {{-- JUDUL --}}
    <div class="title">LAPORAN STOK BARANG</div>

    {{-- INFORMASI --}}
    <div class="mt-2">
        <strong>Jenis Produk:</strong>
        @if($jenis == 'all')
            Semua (Admin & Supplier)
        @elseif($jenis == 'admin')
            Produk Admin
        @else
            Produk Supplier
        @endif
        <br>
        <strong>Total Produk:</strong> {{ $totalProduk }} |
        <strong>Total Stok:</strong> {{ $totalStok }}
    </div>

    {{-- TABEL --}}
    <table>
        <thead>
            <tr>
                <th style="width: 25px;">No</th>
                <th>Nama Barang</th>
                <th style="width: 60px;">Sumber</th>
                <th style="width: 90px;">Kategori</th>
                <th style="width: 50px;">Stok</th>
                <th style="width: 70px;">Status</th>
                <th style="width: 90px;">Harga Jual</th>
            </tr>
        </thead>

        <tbody>
            @forelse($items as $i => $item)
                @php
                    $status =
                        $item->stok <= 0 ? 'Habis' :
                        ($item->stok <= 5 ? 'Menipis' : 'Aman');
                @endphp

                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $item->nama }}</td>
                    <td class="text-center">{{ $item->sumber }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td class="text-center">{{ $item->stok }}</td>
                    <td class="text-center">{{ $status }}</td>
                    <td class="text-right">
                        {{ 'Rp '.number_format($item->harga, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data.</td>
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
                Admin Warung Kaum
                <br><br><br>
                <u>_______________________</u>
            </div>
        </div>

        <div style="clear:both;"></div>
    </div>

</body>
</html>
