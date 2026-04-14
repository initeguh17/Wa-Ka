<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Menu Terlaris</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; font-size: 11px; }

        .text-center { text-align: center; }
        .text-right  { text-align: right; }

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
        }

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

        .footer {
            margin-top: 40px;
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
            {{-- Letakkan logo di sini jika ada --}}
        </div>

        <div class="kop-text">
            <h2>WARUNG KAUM</h2>
            <p>Jl. Raya Maju Bersama No. 123, Banjarmasin, Kalimantan Selatan</p>
            <p>Telp. 0812-3456-7890 | Email: warung@kaum.com</p>
        </div>

        <div class="clear"></div>
    </div>

    {{-- JUDUL --}}
    <div class="title">LAPORAN MENU TERLARIS</div>

    {{-- PERIODE --}}
    <div class="periode">
        @php
            $periode = '-';
            if ($from && $to) {
                $periode = \Carbon\Carbon::parse($from)->format('d/m/Y').' s/d '.\Carbon\Carbon::parse($to)->format('d/m/Y');
            } elseif ($from && !$to) {
                $periode = 'Mulai '.\Carbon\Carbon::parse($from)->format('d/m/Y');
            } elseif (!$from && $to) {
                $periode = 'Sampai '.\Carbon\Carbon::parse($to)->format('d/m/Y');
            }
        @endphp

        <strong>Periode:</strong> {{ $periode }}
    </div>

    {{-- TABEL DATA --}}
    <table>
        <thead>
            <tr>
                <th style="width: 35px;">No</th>
                <th>Nama Menu</th>
                <th style="width: 100px;">Total Terjual</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $i => $row)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $row->product_name }}</td>
                    <td class="text-center">{{ $row->total_terjual }} pcs</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">Tidak ada data.</td>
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

        <div style="clear: both;"></div>
    </div>

</body>
</html>
