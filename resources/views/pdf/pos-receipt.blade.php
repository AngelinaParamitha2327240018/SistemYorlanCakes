<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk POS - {{ $transaction->transaction_number }}</title>
    <style>
        @page {
            margin: 4mm 6mm;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
            color: #111;
            margin: 0;
            padding: 0;
            line-height: 1.25;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .divider {
            border-top: 1px dashed #444;
            margin: 6px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 2px 0;
        }
        .store-title {
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    <div class="text-center">
        <div class="store-title">YORLAN CAKES</div>
        <div>Bakery & Custom Cake Palembang</div>
        <div>Jl. Jend. Sudirman No. 88, Palembang</div>
        <div>Telp / WA: 0812-7890-1234</div>
    </div>

    <div class="divider"></div>

    <table>
        <tr>
            <td class="text-left">No. Nota</td>
            <td class="text-right font-bold">{{ $transaction->transaction_number }}</td>
        </tr>
        <tr>
            <td class="text-left">Waktu</td>
            <td class="text-right">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td class="text-left">Kasir</td>
            <td class="text-right">{{ $transaction->cashier->name ?? 'Kasir' }}</td>
        </tr>
        @if($transaction->customer_name)
        <tr>
            <td class="text-left">Pelanggan</td>
            <td class="text-right">{{ $transaction->customer_name }}</td>
        </tr>
        @endif
        <tr>
            <td class="text-left">Pembayaran</td>
            <td class="text-right font-bold uppercase">{{ $transaction->payment_method }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <table>
        <thead>
            <tr>
                <th class="text-left">Item</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->items as $item)
            <tr>
                <td colspan="3" class="font-bold">{{ $item->product_name }}</td>
            </tr>
            <tr>
                <td class="text-left" style="padding-left: 8px;">@ Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                <td class="text-center">x{{ $item->quantity }}</td>
                <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="divider"></div>

    <table>
        <tr>
            <td class="text-left">Subtotal</td>
            <td class="text-right">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</td>
        </tr>
        @if($transaction->discount > 0)
        <tr>
            <td class="text-left">Diskon</td>
            <td class="text-right">- Rp {{ number_format($transaction->discount, 0, ',', '.') }}</td>
        </tr>
        @endif
        <tr class="font-bold">
            <td class="text-left" style="font-size: 13px;">TOTAL</td>
            <td class="text-right" style="font-size: 13px;">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="text-left">Bayar ({{ strtoupper($transaction->payment_method) }})</td>
            <td class="text-right">Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="text-left">Kembalian</td>
            <td class="text-right">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <div class="text-center" style="margin-top: 10px;">
        <div class="font-bold">Terima Kasih Atas Kunjungan Anda!</div>
        <div style="font-size: 9px; color: #555; margin-top: 4px;">Kue manis membawa kebahagiaan</div>
        <div style="font-size: 8px; color: #777; margin-top: 2px;">Cetak: {{ now()->format('d/m/Y H:i:s') }}</div>
    </div>
</body>
</html>
