<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Laba Rugi</title>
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
            margin-bottom: 4px;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .info {
            margin-top: 6px;
            margin-bottom: 10px;
        }

        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #000; padding: 4px 6px; }
        th { font-weight: bold; text-align: left; background: #f0f0f0; }

        .mt-4 { margin-top: 16px; }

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
            {{-- bisa diganti <img src="..." style="width:70px;height:70px;"> --}}
        </div>
        <div class="kop-text">
            <h2>WARUNG KAUM</h2>
            <p>Jl. Raya Maju Bersama No. 123, Banjarmasin, Kalimantan Selatan</p>
            <p>Telp. 0812-3456-7890 | Email: warung@kaum.com</p>
        </div>
        <div class="clear"></div>
    </div>

    {{-- JUDUL --}}
    <div class="title">LAPORAN LABA RUGI</div>

    {{-- INFORMASI PERIODE & RINGKASAN --}}
    <div class="info">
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
        <strong>Omzet (Total Penjualan):</strong>
        {{ 'Rp '.number_format($omzetTotal, 0, ',', '.') }} <br>
        <strong>Pendapatan Admin:</strong>
        {{ 'Rp '.number_format($pendapatanAdmin, 0, ',', '.') }}
    </div>

    {{-- TABEL LABA RUGI --}}
    <table>
        <tbody>
            {{-- Pendapatan --}}
            <tr>
                <th colspan="2">Pendapatan</th>
            </tr>
            <tr>
                <td style="padding-left: 20px;">Pendapatan dari Penjualan (bagian Admin)</td>
                <td class="text-right">
                    {{ 'Rp '.number_format($pendapatanAdmin, 0, ',', '.') }}
                </td>
            </tr>
            <tr>
                <td style="font-weight:bold;">Total Pendapatan</td>
                <td class="text-right" style="font-weight:bold;">
                    {{ 'Rp '.number_format($pendapatanAdmin, 0, ',', '.') }}
                </td>
            </tr>

            {{-- Beban --}}
            <tr>
                <th colspan="2">Beban</th>
            </tr>

            @foreach($pengeluaranPerKategori as $p)
                <tr>
                    <td style="padding-left: 20px;">
                        Beban {{ ucfirst($p->kategori) }}
                    </td>
                    <td class="text-right">
                        {{ 'Rp '.number_format($p->total, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach

            <tr>
                <td style="padding-left: 10px; font-weight:bold;">
                    Total Pengeluaran Operasional
                </td>
                <td class="text-right" style="font-weight:bold;">
                    {{ 'Rp '.number_format($pengeluaranTotal, 0, ',', '.') }}
                </td>
            </tr>

            <tr>
                <td style="padding-left: 20px;">Beban Gaji Karyawan & Delivery</td>
                <td class="text-right">
                    {{ 'Rp '.number_format($gajiTotal, 0, ',', '.') }}
                </td>
            </tr>

            <tr>
                <td style="font-weight:bold;">Total Beban</td>
                <td class="text-right" style="font-weight:bold;">
                    {{ 'Rp '.number_format($totalBeban, 0, ',', '.') }}
                </td>
            </tr>

            {{-- Laba Bersih --}}
            <tr>
                <td style="font-weight:bold;">Laba / (Rugi) Bersih</td>
                <td class="text-right" style="font-weight:bold;">
                    {{ 'Rp '.number_format($labaBersih, 0, ',', '.') }}
                </td>
            </tr>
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
