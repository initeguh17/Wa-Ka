<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pendapatan</title>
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
            {{-- Bisa diganti <img src="..." style="width:70px;height:70px;"> --}}
        </div>
        <div class="kop-text">
            <h2>WARUNG KAUM</h2>
            <p>Jl. Raya Maju Bersama No. 123, Banjarmasin, Kalimantan Selatan</p>
            <p>Telp. 0812-3456-7890 | Email: warung@kaum.com</p>
        </div>
        <div class="clear"></div>
    </div>

    {{-- JUDUL --}}
    <div class="title">LAPORAN PENDAPATAN</div>

    {{-- Periode & Ringkasan --}}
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

        <strong>Periode:</strong> {{ $periode }} <br>
        <strong>Transaksi Selesai:</strong> {{ $totalTransaksi }} <br>
        <strong>Total Item Terjual:</strong> {{ $totalItemTerjual }} <br>
        <strong>Omzet Total:</strong> {{ 'Rp '.number_format($omzetTotal, 0, ',', '.') }} <br>
        <strong>Pendapatan Admin:</strong> {{ 'Rp '.number_format($pendapatanAdmin, 0, ',', '.') }}
    </div>

    {{-- Tabel --}}
    <table>
        <thead>
            <tr>
                <th style="width: 25px;">No</th>
                <th style="width: 70px;">Tanggal</th>
                <th>Pelanggan</th>
                <th style="width: 60px;">Item</th>
                <th style="width: 90px;">Omzet Order</th>
                <th style="width: 100px;">Pendapatan Admin</th>
            </tr>
        </thead>
        <tbody>
            @php $i = 1; @endphp
            @forelse($orders as $order)
                @php
                    $jumlahItem  = $order->items->sum('quantity');
                    $omzetOrder  = 0;
                    $pendapatanOrderAdmin = 0;

                    foreach ($order->items as $item) {
                        $subtotal = $item->harga * $item->quantity;
                        $omzetOrder += $subtotal;

                        if ($item->product_type === 'admin') {
                            $pendapatanOrderAdmin += $subtotal;
                        } else {
                            $hargaAwal = optional($item->productSupplier)->harga_awal ?? 0;
                            $margin    = ($item->harga - $hargaAwal) * $item->quantity;
                            $pendapatanOrderAdmin += $margin;
                        }
                    }
                @endphp
                <tr>
                    <td class="text-center">{{ $i++ }}</td>
                    <td class="text-center">{{ $order->created_at->format('d/m/Y') }}</td>
                    <td>{{ optional($order->user)->name ?? '-' }}</td>
                    <td class="text-center">{{ $jumlahItem }}</td>
                    <td class="text-right">
                        {{ 'Rp '.number_format($omzetOrder, 0, ',', '.') }}
                    </td>
                    <td class="text-right">
                        {{ 'Rp '.number_format($pendapatanOrderAdmin, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Tanda tangan --}}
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
        <div style="clear: both;"></div>
    </div>

</body>
</html>
