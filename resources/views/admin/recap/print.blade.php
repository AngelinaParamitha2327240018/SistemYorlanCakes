<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lembar Kerja Dapur - {{ $selected_date }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #000;
            background: #fff;
            padding: 15px;
            font-size: 13px;
        }
        h1 { font-size: 20px; margin: 0 0 5px 0; }
        .badge-diubah {
            background-color: #000;
            color: #fff;
            font-weight: bold;
            padding: 2px 6px;
            font-size: 11px;
            display: inline-block;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 25px;
        }
        th, td {
            border: 1.5px solid #000;
            padding: 8px;
            vertical-align: top;
        }
        th { background: #f0f0f0; }
        .text-center { text-align: center; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 15px;">
        <button onclick="window.print()" style="font-size: 14px; font-weight: bold; padding: 6px 12px; cursor: pointer;">Cetak Halaman Ini</button>
        <button onclick="window.close()" style="font-size: 14px; padding: 6px 12px; cursor: pointer;">Tutup</button>
    </div>

    <div>
        <h1>LEMBAR KERJA PRODUKSI DAPUR - YORLAN CAKES</h1>
        <div>Tanggal: <strong>{{ \Carbon\Carbon::parse($selected_date)->translatedFormat('l, d F Y') }}</strong> | Versi Cetak: <strong>v{{ $print_record->version }}</strong> | Dicetak: {{ $print_record->printed_at->format('d/m/Y H:i') }}</div>
    </div>

    <h2>A. PESANAN AMBIL SENDIRI (PICKUP) &mdash; {{ $pickup_orders->count() }} Pesanan</h2>
    <table>
        <thead>
            <tr>
                <th width="8%">Jam</th>
                <th width="15%">No. Order / Pelanggan</th>
                <th width="22%">Kue Dasar & Ukuran</th>
                <th width="25%">Tulisan Kue & Lilin</th>
                <th width="30%">Ornamen Khusus</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pickup_orders as $order)
            <tr>
                <td class="text-center" style="font-size: 15px; font-weight: bold;">
                    {{ \Carbon\Carbon::parse($order->pickup_time)->format('H:i') }}
                </td>
                <td>
                    <strong>{{ $order->order_no }}</strong><br>
                    {{ $order->user->name ?? '-' }}<br>
                    @if($order->changes->isNotEmpty())
                        <span class="badge-diubah">[DIUBAH]</span>
                    @endif
                </td>
                <td>
                    <strong>{{ $order->cakeBase->name ?? '-' }}</strong><br>
                    {{ $order->cakeSize->name ?? '-' }} ({{ $order->cakeHeight->name ?? '-' }})<br>
                    <em>{{ $order->designSample ? $order->designSample->name : 'Custom Desain' }}</em>
                </td>
                <td>
                    <div style="font-weight: bold; font-size: 14px;">"{{ $order->text_on_cake }}"</div>
                    <div>Lilin: <strong>{{ $order->candle_number ?: 'Tanpa lilin' }}</strong></div>
                </td>
                <td>
                    @foreach($order->ornaments as $orn)
                        <div>&bull; {{ $orn->name }} (x{{ $orn->qty }})</div>
                    @endforeach
                    @if($order->customer_note)
                        <div style="font-size: 11px; margin-top: 4px;">Catatan: {{ $order->customer_note }}</div>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2>B. PESANAN DIANTAR (DELIVERY) &mdash; {{ $delivery_orders->count() }} Pesanan</h2>
    <table>
        <thead>
            <tr>
                <th width="8%">Jam Siap</th>
                <th width="15%">No. Order / Pelanggan</th>
                <th width="22%">Kue Dasar & Ukuran</th>
                <th width="25%">Tulisan & Alamat Kirim</th>
                <th width="30%">Ornamen Khusus</th>
            </tr>
        </thead>
        <tbody>
            @foreach($delivery_orders as $order)
            <tr>
                <td class="text-center" style="font-size: 15px; font-weight: bold;">
                    {{ \Carbon\Carbon::parse($order->pickup_time)->format('H:i') }}
                </td>
                <td>
                    <strong>{{ $order->order_no }}</strong><br>
                    {{ $order->user->name ?? '-' }}<br>
                    @if($order->changes->isNotEmpty())
                        <span class="badge-diubah">[DIUBAH]</span>
                    @endif
                </td>
                <td>
                    <strong>{{ $order->cakeBase->name ?? '-' }}</strong><br>
                    {{ $order->cakeSize->name ?? '-' }} ({{ $order->cakeHeight->name ?? '-' }})
                </td>
                <td>
                    <div style="font-weight: bold; font-size: 14px;">"{{ $order->text_on_cake }}"</div>
                    <div><strong>Alamat:</strong> {{ $order->delivery_address }}</div>
                </td>
                <td>
                    @foreach($order->ornaments as $orn)
                        <div>&bull; {{ $orn->name }} (x{{ $orn->qty }})</div>
                    @endforeach
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
