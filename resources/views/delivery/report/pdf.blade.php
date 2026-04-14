<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengiriman</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f3f3f3; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Pengiriman</h2>
    <p><strong>Periode:</strong>
        {{ $start ? date('d M Y', strtotime($start)) : '-' }}
        s/d
        {{ $end ? date('d M Y', strtotime($end)) : '-' }}
    </p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Waktu Kirim</th>
                <th>Waktu Selesai</th>
                <th>Durasi (menit)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $order->user->nama }}</td>
                    <td>Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $order->updated_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $order->created_at->diffInMinutes($order->updated_at) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
