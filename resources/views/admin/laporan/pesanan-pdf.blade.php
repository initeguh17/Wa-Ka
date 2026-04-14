<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pesanan</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; font-size: 11px; }

        .text-center { text-align:center; }
        .text-right  { text-align:right; }

        /* KOP */
        .kop-wrapper {
            width: 100%;
            border-bottom: 1px solid #000;
            padding-bottom: 8px;
            margin-bottom: 10px;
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
            margin-top: 6px;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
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

        /* Footer */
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
            {{-- <img src="logo.png"> jika ada --}}
        </div>

        <div class="kop-text">
            <h2>WARUNG KAUM</h2>
            <p>Jl. Raya Contoh No. 22, Banjarmasin</p>
            <p>Telp: 0812-3456-7890 · Email: admin@waka.com</p>
        </div>

        <div class="clear"></div>
    </div>

    {{-- JUDUL --}}
    <div class="title">LAPORAN PESANAN</div>

    {{-- PERIODE --}}
    <div class="text-center" style="margin-bottom:10px;">
        @if($from && $to)
            Periode: {{ \Carbon\Carbon::parse($from)->format('d M Y') }}
            – {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
        @else
            Semua Data
        @endif
    </div>

    {{-- TABEL --}}
    <table>
        <thead>
            <tr>
                <th style="width: 30px;">#</th>
                <th>Customer</th>
                <th style="width: 90px;">Total</th>
                <th style="width: 80px;">Metode</th>
                <th style="width: 80px;">Status</th>
                <th style="width: 95px;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $o)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $o->user->nama ?? '-' }}</td>

                <td class="text-right">
                    Rp {{ number_format($o->total,0,',','.') }}
                </td>

                <td class="text-center">
                    {{ ucfirst($o->metode_bayar) }}
                </td>

                <td class="text-center">
                    {{ ucfirst($o->status) }}
                </td>

                <td class="text-center">
                    {{ $o->created_at->format('d-m-Y') }}
                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data.</td>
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
            <div>Banjarmasin, {{ $today }}</div>
            <div class="ttd-space">
                Mengetahui,<br>
                Admin Warung Kaum
                <br><br><br>
                <u>________________________</u>
            </div>
        </div>
        <div style="clear:both;"></div>
    </div>

</body>
</html>
