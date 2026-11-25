<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Transaksi POS - {{ $startDate }} s/d {{ $endDate }}</title>
    <style>
        @page {
            size: A4 portrait;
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
        .stat-grid {
            width: 100%;
            margin-bottom: 14px;
        }
        .stat-card {
            border: 1px solid #e5e7eb;
            background: #fafaf9;
            padding: 8px 12px;
            border-radius: 4px;
            text-align: center;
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
        .badge {
            display: inline-block;
            padding: 2px 5px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-cash { background-color: #dcfce7; color: #166534; }
        .badge-qris { background-color: #f3e8ff; color: #6b21a8; }
        .badge-transfer { background-color: #e0f2fe; color: #075985; }
        .footer {
            margin-top: 25px;
            font-size: 9px;
            color: #666;
        }
        .signature-table {
            width: 100%;
            border: none;
            margin-top: 20px;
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
        <div class="title">REKAPITULASI PENJUALAN KASIR (POINT OF SALE)</div>
        <div class="subtitle">Yorlan Cakes Palembang &bull; Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</div>
    </div>

    <!-- Ringkasan Per Metode Pembayaran -->
    <table style="margin-bottom: 14px; border: none;">
        <tr>
            <td style="border: none; padding: 4px;">
                <div class="stat-card">
                    <div style="font-size: 9px; color: #666;">TOTAL TRANSAKSI</div>
                    <div style="font-size: 16px; font-weight: bold; color: #b45309;">{{ $transactions->count() }}</div>
                </div>
            </td>
            <td style="border: none; padding: 4px;">
                <div class="stat-card">
                    <div style="font-size: 9px; color: #666;">TOTAL PENDAPATAN</div>
                    <div style="font-size: 16px; font-weight: bold; color: #15803d;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                </div>
            </td>
            <td style="border: none; padding: 4px;">
                <div class="stat-card">
                    <div style="font-size: 9px; color: #666;">TUNAI (CASH)</div>
                    <div style="font-size: 14px; font-weight: bold; color: #374151;">Rp {{ number_format($paymentBreakdown['cash'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </td>
            <td style="border: none; padding: 4px;">
                <div class="stat-card">
                    <div style="font-size: 9px; color: #666;">QRIS</div>
                    <div style="font-size: 14px; font-weight: bold; color: #6b21a8;">Rp {{ number_format($paymentBreakdown['qris'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </td>
            <td style="border: none; padding: 4px;">
                <div class="stat-card">
                    <div style="font-size: 9px; color: #666;">TRANSFER BANK</div>
                    <div style="font-size: 14px; font-weight: bold; color: #0284c7;">Rp {{ number_format($paymentBreakdown['transfer'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Rincian Transaksi -->
    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="14%">Waktu Transaksi</th>
                <th width="16%">No. Transaksi</th>
                <th width="14%">Kasir</th>
                <th width="13%">Pelanggan</th>
                <th width="10%">Metode</th>
                <th width="14%">Item Terjual</th>
                <th width="15%">Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $index => $trx)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                <td class="font-bold">{{ $trx->transaction_number }}</td>
                <td>{{ $trx->cashier->name ?? 'Kasir' }}</td>
                <td>{{ $trx->customer_name ?: '-' }}</td>
                <td class="text-center">
                    <span class="badge badge-{{ $trx->payment_method }}">{{ $trx->payment_method }}</span>
                </td>
                <td style="font-size: 8px;">
                    @foreach($trx->items as $item)
                        <div>{{ $item->product_name }} (x{{ $item->quantity }})</div>
                    @endforeach
                </td>
                <td class="text-right font-bold">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center" style="padding: 15px; color: #888;">Tidak ada transaksi kasir pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
        @if($transactions->isNotEmpty())
        <tfoot>
            <tr style="background-color: #f9fafb; font-weight: bold;">
                <td colspan="7" class="text-right">TOTAL PENDAPATAN POS</td>
                <td class="text-right" style="color: #15803d; font-size: 11px;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">
        <div>Laporan dicetak otomatis oleh Sistem POS Kasir Yorlan Cakes pada: {{ now()->translatedFormat('d F Y H:i:s') }}</div>
        <table class="signature-table">
            <tr>
                <td>
                    Kasir yang Bertugas,<br><br><br><br>
                    ( .................................................... )
                </td>
                <td>
                    Owner / Pengelola Toko,<br><br><br><br>
                    ( .................................................... )
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
