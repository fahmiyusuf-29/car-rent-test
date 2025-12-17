<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $transaksi->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            border: 2px solid #4285f4;
            padding: 30px;
        }
        .header {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        .header-left {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        .header-right {
            display: table-cell;
            width: 50%;
            text-align: right;
            vertical-align: top;
        }
        h1 {
            color: #4285f4;
            margin: 0 0 10px 0;
            font-size: 32px;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #4285f4;
            margin-bottom: 5px;
        }
        .invoice-details {
            background-color: #f8f9fa;
            padding: 15px;
            margin: 20px 0;
            border-left: 4px solid #4285f4;
        }
        .invoice-details p {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th {
            background-color: #4285f4;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 10px 12px;
            border-bottom: 1px solid #ddd;
        }
        .total-section {
            margin-top: 30px;
            text-align: right;
        }
        .total-row {
            display: table;
            width: 300px;
            margin-left: auto;
            margin-bottom: 10px;
        }
        .total-label {
            display: table-cell;
            padding: 8px;
            font-weight: bold;
        }
        .total-value {
            display: table-cell;
            padding: 8px;
            text-align: right;
        }
        .grand-total {
            background-color: #4285f4;
            color: white;
            font-size: 18px;
            padding: 12px !important;
        }
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 2px solid #ddd;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-wait {
            background-color: #ffc107;
            color: #000;
        }
        .status-proses {
            background-color: #17a2b8;
            color: white;
        }
        .status-selesai {
            background-color: #28a745;
            color: white;
        }
    </style>
</head>

<body>
    <div class="invoice-container">
        <div class="header">
            <div class="header-left">
                <div class="company-name">RENT CAR</div>
                <p style="margin: 0; color: #666;">Car Rental Service</p>
            </div>
            <div class="header-right">
                <h1>INVOICE</h1>
                <p style="margin: 5px 0; font-size: 14px;"><strong>Invoice #:</strong> {{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</p>
                <p style="margin: 5px 0; font-size: 14px;"><strong>Date:</strong> {{ date('d F Y', strtotime($transaksi->created_at)) }}</p>
                <p style="margin: 5px 0;">
                    <span class="status-badge status-{{ strtolower($transaksi->status) }}">
                        {{ $transaksi->status }}
                    </span>
                </p>
            </div>
        </div>

        <div class="invoice-details">
            <h3 style="margin: 0 0 10px 0; color: #4285f4;">Customer Information</h3>
            <p><strong>Name:</strong> {{ $transaksi->nama }}</p>
            <p><strong>Phone:</strong> {{ $transaksi->ponsel }}</p>
            <p><strong>Address:</strong> {{ $transaksi->alamat }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Rental Date</th>
                    <th>Duration</th>
                    <th>Rate/Day</th>
                    <th style="text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>{{ $transaksi->mobil->merk ?? 'N/A' }} {{ $transaksi->mobil->model ?? '' }}</strong><br>
                        <small style="color: #666;">
                            Plate: {{ $transaksi->mobil->nopolisi }}<br>
                            @if($transaksi->mobil->year)
                                Year: {{ $transaksi->mobil->year }}<br>
                            @endif
                            @if($transaksi->mobil->transmission)
                                {{ $transaksi->mobil->transmission }}
                            @endif
                        </small>
                    </td>
                    <td>{{ date('d/m/Y', strtotime($transaksi->tgl_pesan)) }}</td>
                    <td>{{ $transaksi->lama }} days</td>
                    <td>Rp {{ number_format($transaksi->mobil->harga, 0, ',', '.') }}</td>
                    <td style="text-align: right;">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="total-section">
            <div class="total-row">
                <div class="total-label">Subtotal:</div>
                <div class="total-value">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</div>
            </div>
            <div class="total-row">
                <div class="total-label">Tax (0%):</div>
                <div class="total-value">Rp 0</div>
            </div>
            <div class="total-row grand-total">
                <div class="total-label">TOTAL:</div>
                <div class="total-value">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="footer">
            <p><strong>Thank you for your business!</strong></p>
            <p>This invoice was generated on {{ date('d F Y, H:i') }}</p>
        </div>
    </div>
</body>

</html>
