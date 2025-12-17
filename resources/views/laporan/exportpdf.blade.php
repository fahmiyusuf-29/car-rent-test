<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #4285f4;
            color: white;
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .total-row {
            font-weight: bold;
            background-color: #f0f0f0;
            font-size: 14px;
        }
        .empty-row {
            text-align: center;
            padding: 20px;
            color: #999;
        }
    </style>
</head>

<body>
    <h1>RENT CAR</h1>
    <p class="subtitle">Laporan Transaksi</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Mobil</th>
                <th>Nama Pemesan</th>
                <th>Kontak</th>
                <th>Tanggal</th>
                <th>Lama</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @forelse ($transaksi as $data)
                @php $grandTotal += $data->total; @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        {{ $data->mobil->merk ?? 'N/A' }} {{ $data->mobil->model ?? '' }}<br>
                        <small style="color: #666;">{{ $data->mobil->nopolisi }}</small>
                    </td>
                    <td>{{ $data->nama }}</td>
                    <td>{{ $data->ponsel }}</td>
                    <td>{{ date('d/m/Y', strtotime($data->tgl_pesan)) }}</td>
                    <td>{{ $data->lama }} hari</td>
                    <td>Rp {{ number_format($data->total, 0, ',', '.') }}</td>
                    <td>{{ $data->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty-row">Data Laporan Belum Ada!</td>
                </tr>
            @endforelse
            @if(count($transaksi) > 0)
            <tr class="total-row">
                <td colspan="6" style="text-align: right;">TOTAL:</td>
                <td colspan="2">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
            @endif
        </tbody>
    </table>

    <p style="margin-top: 30px; text-align: right; color: #666; font-size: 12px;">
        Dicetak pada: {{ date('d F Y, H:i') }}
    </p>
</body>

</html>
