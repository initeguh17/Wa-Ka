<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Produk Supplier</title>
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

        /* KOP SURAT */
        .kop-wrapper {
            width: 100%;
            padding-bottom: 8px;
            border-bottom: 1px solid #000;
            margin-bottom: 10px;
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
            text-align:center;
            font-weight:bold;
            font-size:13px;
            margin-bottom:8px;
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

        .ttd-space {
            margin-top: 40px;
        }
    </style>
</head>

<body>

    {{-- KOP SURAT --}}
    <div class="kop-wrapper">
        <div class="logo-box"></div>

        <div class="kop-text">
            <h2>WARUNG KAUM</h2>
            <p>Jl. Raya Contoh No. 22, Kota Contoh</p>
            <p>Telp: 0812-3456-7890</p>
        </div>

        <div class="clear"></div>
    </div>

    {{-- JUDUL --}}
    <div class="title">LAPORAN PRODUK SUPPLIER</div>

    {{-- TABEL --}}
    <table>
        <thead>
            <tr>
                <th style="width: 25px;">#</th>
                <th>Supplier</th>
                <th>Produk</th>
                <th style="width: 90px;">Harga Awal</th>
                <th style="width: 90px;">Harga Jual</th>
                <th style="width: 45px;">Stok</th>
                <th style="width: 70px;">Status</th>
                <th style="width: 80px;">Tanggal</th>
            </tr>
        </thead>

        <tbody>
            @forelse($products as $p)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $p->user->nama }}</td>
                    <td>{{ $p->nama }}</td>

                    <td class="text-right">
                        Rp {{ number_format($p->harga_awal,0,',','.') }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format($p->harga_jual,0,',','.') }}
                    </td>

                    <td class="text-center">{{ $p->stok }}</td>
                    <td class="text-center">{{ ucfirst($p->status) }}</td>

                    <td class="text-center">
                        {{ $p->created_at->format('d-m-Y') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data.</td>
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
                <u>________________________</u>
            </div>
        </div>

        <div style="clear: both;"></div>
    </div>

</body>
</html>
