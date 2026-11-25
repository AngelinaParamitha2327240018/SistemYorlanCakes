<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Custom Cake - {{ $startDate }} s/d {{ $endDate }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm 15mm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #222;
            line-height: 1.3;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #b45309;
            padding-bottom: 6px;
            margin-bottom: 12px;
        }
        .title {
            font-size: 16px;
            font-weight: bold;
            color: #92400e;
        }
        .subtitle {
            font-size: 11px;
            color: #555;
            margin-top: 2px;
        }
        .summary-box {
            display: inline-block;
            background-color: #fef3c7;
            border: 1px solid #fde68a;
            padding: 6px 12px;
            margin-bottom: 12px;
            border-radius: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 5px 6px;
            vertical-align: middle;
        }
        th {
            background-color: #f3f4f6;
            color: #374151;
            font-size: 9px;
            text-transform: uppercase;
            text-align: center;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .footer {
            margin-top: 20px;
            font-size: 9px;
            color: #666;
        }
        .signature-table {
            width: 100%;
            border: none;
            margin-top: 15px;
        }
        .signature-table td {
            border: none;
            text-align: center;
            width: 50%;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">LAPORAN PENJUALAN CUSTOM CAKE</div>
        <div class="subtitle">Yorlan Cakes Palembang &bull; Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</div>
    </div>

    <div class="summary-box">
        <strong>Ringkasan Periode:</strong> 
        Total Pesanan: <strong>{{ $orders->count() }}</strong> &bull; 
        Total Nilai Omzet: <strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong> &bull; 
        Total DP Diterima: <strong>Rp {{ number_format($totalDp, 0, ',', '.') }}</strong>
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="11%">No. Pesanan</th>
                <th width="9%">Tgl Ambil</th>
                <th width="13%">Pelanggan</th>
                <th width="16%">Kue & Spesifikasi</th>
                <th width="7%">Metode</th>
                <th width="9%">Status</th>
                <th width="10%">Harga Kue</th>
                <th width="9%">Ornamen</th>
                <th width="12%">Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $index => $order)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="font-bold">{{ $order->order_number }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($order->pickup_date)->format('d/m/Y') }}</td>
                <td>
                    {{ $order->customer_name }}<br>
                    <span style="font-size: 8px; color: #666;">{{ $order->customer_phone }}</span>
                </td>
                <td>
                    <strong>{{ $order->cakeBase->name ?? '-' }}</strong> ({{ $order->cakeSize->size_label ?? '-' }})<br>
                    <span style="font-size: 8px; color: #555;">{{ $order->cakeHeight->label ?? '-' }}</span>
                </td>
                <td class="text-center uppercase" style="font-size: 8px;">
                    {{ $order->delivery_method }}
                </td>
                <td class="text-center" style="font-size: 8px; font-weight: bold;">
                    {{ str_replace('_', ' ', strtoupper($order->status)) }}
                </td>
                <td class="text-right">Rp {{ number_format($order->cake_price, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($order->ornament_price, 0, ',', '.') }}</td>
                <td class="text-right font-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="10" class="text-center" style="padding: 15px; color: #888;">Tidak ada data pesanan pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
        @if($orders->isNotEmpty())
        <tfoot>
            <tr style="background-color: #f9fafb; font-weight: bold;">
                <td colspan="9" class="text-right">TOTAL KESELURUHAN</td>
                <td class="text-right" style="color: #92400e;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">
        <div>Dicetak otomatis oleh Sistem Yorlan Cakes pada: {{ now()->translatedFormat('d F Y H:i:s') }}</div>
        <table class="signature-table">
            <tr>
                <td>
                    Dibuat Oleh,<br><br><br><br>
                    ( Admin Toko )
                </td>
                <td>
                    Mengetahui,<br><br><br><br>
                    ( Pemilik Yorlan Cakes )
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
