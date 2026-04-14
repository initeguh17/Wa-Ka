<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Ulasan Produk</title>

    <style>
        * { font-family: DejaVu Sans, sans-serif; font-size: 11px; }

        table { width:100%; border-collapse: collapse; margin-top:8px; }
        th, td { border:1px solid #000; padding:4px 6px; }
        th { background:#f0f0f0; text-align:center; }

        .text-center { text-align:center; }

        /* KOP */
        .kop-wrapper { width:100%; border-bottom:1px solid #000; padding-bottom:8px; margin-bottom:10px; }
        .logo-box { width:70px; height:70px; border:1px solid #000; float:left; }
        .kop-text { text-align:center; }
        .kop-text h2 { margin:0; font-size:14px; }
        .kop-text p { margin:2px 0; }
        .clear { clear:both; }

        .title { text-align:center; font-weight:bold; margin-top:8px; margin-bottom:8px; font-size:13px; }

        .footer { margin-top:40px; }
        .footer-right { float:right; width:250px; text-align:center; }
        .ttd-space { margin-top:40px; }
    </style>
</head>

<body>

    {{-- KOP --}}
    <div class="kop-wrapper">
        <div class="logo-box"></div>
        <div class="kop-text">
            <h2>WARUNG KAUM</h2>
            <p>Jl. Raya Contoh No. 22, Kota Contoh</p>
            <p>Telp: 0812-3456-7890</p>
        </div>
        <div class="clear"></div>
    </div>

    {{-- TITLE --}}
    <div class="title">LAPORAN ULASAN PRODUK</div>

    <table>
        <thead>
            <tr>
                <th style="width:25px;">#</th>
                <th>Customer</th>
                <th>Produk</th>
                <th style="width:60px;">Rating</th>
                <th>Komentar</th>
                <th style="width:80px;">Tanggal</th>
            </tr>
        </thead>

        <tbody>
            @forelse($reviews as $r)

                @php
                    if ($r->product_type == 'admin') {
                        $produk = \App\Models\Product::find($r->product_id);
                    } else {
                        $produk = \App\Models\SupplierProduct::find($r->product_id);
                    }
                @endphp

                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $r->user->nama }}</td>
                    <td>{{ $produk->nama ?? 'Produk tidak ditemukan' }}</td>
                    <td class="text-center">{{ $r->rating }} ⭐</td>
                    <td>{{ $r->komentar }}</td>
                    <td class="text-center">{{ $r->created_at->format('d-m-Y') }}</td>
                </tr>

            @empty
                <tr><td colspan="6" class="text-center">Tidak ada ulasan produk.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- TANDA TANGAN --}}
    <div class="footer">
        @php $today = \Carbon\Carbon::now()->format('d F Y'); @endphp
        <div class="footer-right">
            <div>Kota Contoh, {{ $today }}</div>
            <div class="ttd-space">
                Mengetahui,<br>
                Admin Warung Kaum<br><br><br>
                <u>_______________________</u>
            </div>
        </div>

        <div style="clear:both;"></div>
    </div>

</body>
</html>
