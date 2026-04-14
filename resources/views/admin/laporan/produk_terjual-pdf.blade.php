<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Produk Terjual</title>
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
            <p>Jl. Raya Contoh No. 22, Banjarmasin</p>
            <p>Telp: 0812-3456-7890</p>
        </div>
        <div class="clear"></div>
    </div>

    {{-- JUDUL --}}
    <div class="title">LAPORAN PRODUK TERJUAL</div>

    {{-- PERIODE --}}
    <div class="mt-2">
        @php
            use Carbon\Carbon;
            $periode = '-';
            if ($from && $to) {
                $periode = Carbon::parse($from)->format('d/m/Y').' s/d '.Carbon::parse($to)->format('d/m/Y');
            } elseif ($from && !$to) {
                $periode = 'Mulai '.Carbon::parse($from)->format('d/m/Y');
            } elseif (!$from && $to) {
                $periode = 'Sampai '.Carbon::parse($to)->format('d/m/Y');
            }
        @endphp

        <strong>Periode:</strong> {{ $periode }}
    </div>

    {{-- TABEL --}}
    <table>
        <thead>
            <tr>
                <th style="width: 25px;">No</th>
                <th style="width: 70px;">Tgl</th>
                <th>Nama Produk</th>
                <th style="width: 60px;">Asal</th>
                <th style="width: 40px;">Qty</th>
                <th style="width: 80px;">Harga</th>
                <th style="width: 90px;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php $totalSemua = 0; @endphp

            @forelse($items as $i => $item)
                @php
                    $orderDate = optional($item->order)->created_at;

                    $namaProduk = $item->product_type === 'admin'
                        ? optional($item->productAdmin)->nama
                        : optional($item->productSupplier)->nama;

                    $asal = $item->product_type === 'admin' ? 'Admin' : 'Supplier';

                    $subtotal = $item->harga * $item->quantity;
                    $totalSemua += $subtotal;
                @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td class="text-center">
                        {{ $orderDate ? $orderDate->format('d/m/Y') : '-' }}
                    </td>
                    <td>{{ $namaProduk ?? 'Produk sudah dihapus' }}</td>
                    <td class="text-center">{{ $asal }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">
                        {{ 'Rp '.number_format($item->harga, 0, ',', '.') }}
                    </td>
                    <td class="text-right">
                        {{ 'Rp '.number_format($subtotal, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6" class="text-right"><strong>Total Pendapatan</strong></td>
                <td class="text-right">
                    <strong>{{ 'Rp '.number_format($totalSemua, 0, ',', '.') }}</strong>
                </td>
            </tr>
        </tfoot>
    </table>

    {{-- TANDA TANGAN --}}
    <div class="footer">
        @php
            $today = \Carbon\Carbon::now()->format('d F Y');
        @endphp

        <div class="footer-right">
            <div>Banjarmasin, {{ $today }}</div>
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
