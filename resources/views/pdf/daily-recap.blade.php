<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Produksi Dapur - {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 15mm 15mm 15mm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #222;
            line-height: 1.3;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #b45309;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            color: #92400e;
            text-transform: uppercase;
        }
        .subtitle {
            font-size: 12px;
            color: #666;
            margin-top: 3px;
        }
        .section-title {
            font-size: 13px;
            font-weight: bold;
            background-color: #fef3c7;
            color: #92400e;
            padding: 6px 10px;
            border-left: 4px solid #d97706;
            margin-top: 15px;
            margin-bottom: 8px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 6px;
            vertical-align: top;
        }
        th {
            background-color: #f3f4f6;
            color: #374151;
            font-size: 10px;
            text-transform: uppercase;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-pickup { background-color: #dbeafe; color: #1e40af; }
        .badge-delivery { background-color: #fce7f3; color: #9d174d; }
        .text-center { text-align: center; }
        .check-box {
            width: 14px;
            height: 14px;
            border: 1.5px solid #6b7280;
            display: inline-block;
        }
        .footer {
            margin-top: 25px;
            font-size: 10px;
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
        <div class="title">LEMBAR KERJA & REKAPITULASI PRODUKSI DAPUR</div>
        <div class="subtitle">Yorlan Cakes Palembang &bull; Tanggal Produksi: <strong>{{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}</strong></div>
    </div>

    <!-- PESANAN AMBIL SENDIRI (PICKUP) -->
    <div class="section-title">A. PESANAN AMBIL DI TOKO (PICKUP) &mdash; {{ $pickupOrders->count() }} Pesanan</div>
    @if($pickupOrders->isEmpty())
        <p style="font-style: italic; color: #888; padding: 4px 0;">Tidak ada pesanan ambil sendiri pada tanggal ini.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th width="5%" class="text-center">Cek</th>
                    <th width="8%">Jam</th>
                    <th width="15%">No. Order / Pelanggan</th>
                    <th width="22%">Basis & Ukuran</th>
                    <th width="25%">Tulisan Kue & Lilin</th>
                    <th width="25%">Catatan Khusus Ornamen</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pickupOrders as $order)
                <tr>
                    <td class="text-center"><div class="check-box"></div></td>
                    <td class="text-center font-bold" style="font-weight: bold; color: #b45309;">
                        {{ $order->pickup_time ? \Carbon\Carbon::parse($order->pickup_time)->format('H:i') : '-' }} WIB
                    </td>
                    <td>
                        <strong>{{ $order->order_number }}</strong><br>
                        <span style="font-size: 10px; color: #555;">{{ $order->customer_name }}</span><br>
                        <span style="font-size: 9px; color: #777;">{{ $order->customer_phone }}</span>
                    </td>
                    <td>
                        <strong>{{ $order->cakeBase->name ?? '-' }}</strong><br>
                        Ukuran: {{ $order->cakeSize->size_label ?? '-' }}<br>
                        Tinggi: {{ $order->cakeHeight->label ?? '-' }}<br>
                        Tema: <em>{{ $order->cakeDesign->design_name ?? 'Custom Reference' }}</em>
                    </td>
                    <td>
                        @if($order->cake_text)
                            <div style="background-color: #fef9c3; padding: 3px; border-radius: 3px; font-weight: bold;">"{{ $order->cake_text }}"</div>
                        @else
                            <span style="color: #999;">- Tanpa tulisan -</span>
                        @endif
                        <div style="margin-top: 3px; font-size: 9px; color: #555;">
                            Lilin: <strong>{{ $order->candle_number ?: 'Tanpa lilin angka' }}</strong>
                        </div>
                    </td>
                    <td>
                        @if($order->productionRecap && $order->productionRecap->ornaments_needed)
                            <div style="color: #92400e;">{{ $order->productionRecap->ornaments_needed }}</div>
                        @endif
                        @if($order->notes)
                            <div style="font-size: 9px; color: #666; margin-top: 2px;">Catatan: {{ $order->notes }}</div>
                        @endif
                        @if($order->is_modified_after_dp)
                            <div style="color: #dc2626; font-weight: bold; font-size: 9px; margin-top: 3px;">[DIUBAH SETELAH DP: {{ $order->modified_note }}]</div>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- PESANAN ANTAR (DELIVERY) -->
    <div class="section-title">B. PESANAN ANTAR (DELIVERY) &mdash; {{ $deliveryOrders->count() }} Pesanan</div>
    @if($deliveryOrders->isEmpty())
        <p style="font-style: italic; color: #888; padding: 4px 0;">Tidak ada pesanan antar pada tanggal ini.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th width="5%" class="text-center">Cek</th>
                    <th width="8%">Jam Siap</th>
                    <th width="15%">No. Order / Pelanggan</th>
                    <th width="22%">Basis & Ukuran</th>
                    <th width="25%">Tulisan Kue & Alamat Pengiriman</th>
                    <th width="25%">Catatan Ornamen Dapur</th>
                </tr>
            </thead>
            <tbody>
                @foreach($deliveryOrders as $order)
                <tr>
                    <td class="text-center"><div class="check-box"></div></td>
                    <td class="text-center" style="font-weight: bold; color: #9d174d;">
                        {{ $order->pickup_time ? \Carbon\Carbon::parse($order->pickup_time)->format('H:i') : '-' }} WIB
                    </td>
                    <td>
                        <strong>{{ $order->order_number }}</strong><br>
                        <span style="font-size: 10px; color: #555;">{{ $order->customer_name }}</span><br>
                        <span style="font-size: 9px; color: #777;">{{ $order->customer_phone }}</span>
                    </td>
                    <td>
                        <strong>{{ $order->cakeBase->name ?? '-' }}</strong><br>
                        Ukuran: {{ $order->cakeSize->size_label ?? '-' }} | {{ $order->cakeHeight->label ?? '-' }}<br>
                        Tema: <em>{{ $order->cakeDesign->design_name ?? 'Custom Reference' }}</em>
                    </td>
                    <td>
                        @if($order->cake_text)
                            <div style="background-color: #fef9c3; padding: 3px; border-radius: 3px; font-weight: bold;">"{{ $order->cake_text }}"</div>
                        @endif
                        <div style="margin-top: 4px; font-size: 9px; color: #1e3a8a; background-color: #eff6ff; padding: 3px; border-radius: 2px;">
                            <strong>Alamat Antar:</strong> {{ $order->delivery_address ?: '-' }}
                        </div>
                    </td>
                    <td>
                        @if($order->productionRecap && $order->productionRecap->ornaments_needed)
                            <div style="color: #92400e;">{{ $order->productionRecap->ornaments_needed }}</div>
                        @endif
                        @if($order->notes)
                            <div style="font-size: 9px; color: #666; margin-top: 2px;">Catatan: {{ $order->notes }}</div>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        <div>Dicetak pada: {{ now()->translatedFormat('d F Y H:i:s') }} | Dokumen Resmi Bagian Produksi Dapur Yorlan Cakes</div>
        <table class="signature-table">
            <tr>
                <td>
                    Kepala Produksi / Baker,<br><br><br><br>
                    ( .................................................... )
                </td>
                <td>
                    Admin Pemesanan,<br><br><br><br>
                    ( .................................................... )
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
