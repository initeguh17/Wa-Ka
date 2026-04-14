<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Gaji Karyawan & Delivery</title>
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
            text-align: left;
            background: #f0f0f0;
        }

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
            {{-- jika ada logo:
            <img src="{{ public_path('images/logo.png') }}" style="width:70px;height:70px;">
            --}}
        </div>
        <div class="kop-text">
            <h2>WARUNG KAUM</h2>
            <p>Jl. Raya Maju Bersama No. 123, Banjarmasin, Kalimantan Selatan</p>
            <p>Telp. 0812-3456-7890 | Email: warung@kaum.com</p>
        </div>
        <div class="clear"></div>
    </div>

    {{-- JUDUL --}}
    <div class="title">LAPORAN GAJI KARYAWAN & DELIVERY</div>

    {{-- INFORMASI --}}
    <div class="info">
        @php
            use Carbon\Carbon;

            $periode = '-';
            if (!empty($from) && !empty($to)) {
                $periode = Carbon::parse($from)->format('d/m/Y') . ' s/d ' . Carbon::parse($to)->format('d/m/Y');
            } elseif (!empty($from) && empty($to)) {
                $periode = 'Mulai ' . Carbon::parse($from)->format('d/m/Y');
            } elseif (empty($from) && !empty($to)) {
                $periode = 'Sampai ' . Carbon::parse($to)->format('d/m/Y');
            }

            $roleLabel = 'Semua';
            if (!empty($role) && $role === 'admin') {
                $roleLabel = 'Admin / Karyawan';
            } elseif (!empty($role) && $role === 'delivery') {
                $roleLabel = 'Delivery';
            }
        @endphp

        <strong>Periode:</strong> {{ $periode }} <br>
        <strong>Role:</strong> {{ $roleLabel }} <br>
        <strong>Total Gaji Dibayarkan:</strong>
        {{ 'Rp ' . number_format($totalGaji, 0, ',', '.') }}
    </div>

    {{-- TABEL --}}
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 20%;">Nama</th>
                <th style="width: 12%;">Role</th>
                <th style="width: 14%;">Gaji Pokok</th>
                <th style="width: 12%;">Bonus</th>
                <th style="width: 12%;">Potongan</th>
                <th style="width: 13%;">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($gajis as $index => $gaji)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $gaji->tanggal }}</td>
                    <td>{{ $gaji->user->nama ?? '-' }}</td>
                    <td>{{ ucfirst($gaji->user->role ?? '-') }}</td>
                    <td class="text-right">{{ 'Rp ' . number_format($gaji->gaji_pokok, 0, ',', '.') }}</td>
                    <td class="text-right">{{ 'Rp ' . number_format($gaji->bonus, 0, ',', '.') }}</td>
                    <td class="text-right">{{ 'Rp ' . number_format($gaji->potongan, 0, ',', '.') }}</td>
                    <td class="text-right">{{ 'Rp ' . number_format($gaji->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Belum ada data gaji.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- TOTAL --}}
    <table class="mt-4">
        <tr>
            <td style="width: 80%; font-weight: bold;">Total Gaji Dibayarkan</td>
            <td class="text-right" style="font-weight: bold;">
                {{ 'Rp ' . number_format($totalGaji, 0, ',', '.') }}
            </td>
        </tr>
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
                Super Admin Warung Kaum
                <br><br><br>
                <u>________________________</u>
            </div>
        </div>
        <div style="clear: both;"></div>
    </div>

</body>
</html>