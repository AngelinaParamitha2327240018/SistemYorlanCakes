<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    public const STATUS_WAITING_PRICE           = 'waiting_price';
    public const STATUS_WAITING_PRICE_APPROVAL  = 'waiting_price_approval';
    public const STATUS_WAITING_DP              = 'waiting_dp';
    public const STATUS_WAITING_DP_VERIFICATION = 'waiting_dp_verification';
    public const STATUS_IN_PRODUCTION           = 'in_production';
    public const STATUS_READY                   = 'ready';
    public const STATUS_CANCELLED               = 'cancelled';
    public const STATUS_EXPIRED                 = 'expired';

    protected $fillable = [
        'order_no',
        'user_id',
        'cake_base_id',
        'cake_size_id',
        'cake_height_id',
        'design_sample_id',
        'text_on_cake',
        'candle_number',
        'pickup_date',
        'pickup_time',
        'method',
        'delivery_address',
        'customer_note',
        'status',
        'decor_final_stage',
        'status_deadline_at',
        'idempotency_key',
    ];

    protected $casts = [
        'pickup_date' => 'date',
        'decor_final_stage' => 'boolean',
        'status_deadline_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cakeBase()
    {
        return $this->belongsTo(CakeBase::class);
    }

    public function cakeSize()
    {
        return $this->belongsTo(CakeSize::class);
    }

    public function cakeHeight()
    {
        return $this->belongsTo(CakeHeight::class);
    }

    public function designSample()
    {
        return $this->belongsTo(DesignSample::class);
    }

    public function references()
    {
        return $this->hasMany(OrderReference::class);
    }

    public function priceOffers()
    {
        return $this->hasMany(PriceOffer::class);
    }

    public function activePriceOffer()
    {
        return $this->hasOne(PriceOffer::class)->latestOfMany();
    }

    public function agreement()
    {
        return $this->hasOne(OrderAgreement::class);
    }

    public function dpPayment()
    {
        return $this->hasOne(DpPayment::class)->latestOfMany();
    }

    public function dpPayments()
    {
        return $this->hasMany(DpPayment::class);
    }

    public function quotaHold()
    {
        return $this->hasOne(QuotaHold::class);
    }

    public function statusLogs()
    {
        return $this->hasMany(OrderStatusLog::class)->orderBy('created_at', 'asc');
    }

    public function changes()
    {
        return $this->hasMany(OrderChange::class)->orderBy('changed_at', 'desc');
    }

    public function ornaments()
    {
        return $this->hasMany(ProductionOrnament::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_WAITING_PRICE           => 'Menunggu Harga Toko',
            self::STATUS_WAITING_PRICE_APPROVAL  => 'Menunggu Persetujuan Harga',
            self::STATUS_WAITING_DP              => 'Menunggu Pembayaran DP',
            self::STATUS_WAITING_DP_VERIFICATION => 'Menunggu Verifikasi DP',
            self::STATUS_IN_PRODUCTION           => 'Dalam Produksi',
            self::STATUS_READY                   => 'Siap Diambil / Diantar',
            self::STATUS_CANCELLED               => 'Dibatalkan',
            self::STATUS_EXPIRED                 => 'Kedaluwarsa',
            default                              => $this->status,
        };
    }

    public function getCustomerStatusMessageAttribute(): string
    {
        $offer = $this->activePriceOffer;
        $total = $offer ? $offer->total : 0;
        $dp = $this->dpPayment ? $this->dpPayment->amount : 0;
        $remaining = max(0, $total - $dp);

        return match ($this->status) {
            self::STATUS_WAITING_PRICE => "Toko sedang melihat desainmu untuk menetapkan harga. Kamu akan melihat harga final di sini.",
            self::STATUS_WAITING_PRICE_APPROVAL => "Toko telah memberikan penawaran harga. Silakan tinjau dan setujui untuk melanjutkan.",
            self::STATUS_WAITING_DP => "Harga telah disepakati! Silakan transfer DP dan unggah buktinya sebelum batas waktu.",
            self::STATUS_WAITING_DP_VERIFICATION => "Bukti DP sudah terkirim. Toko akan memverifikasinya.",
            self::STATUS_IN_PRODUCTION => "DP terverifikasi. Pesananmu masuk jadwal produksi. Sisa pembayaran Rp" . number_format($remaining, 0, ',', '.') . " diselesaikan saat penerimaan.",
            self::STATUS_READY => $this->method === 'delivery' ? "Kue siap diantar sesuai jadwal." : "Kue siap diambil di toko sesuai jadwal.",
            self::STATUS_CANCELLED => "Pesanan dibatalkan karena harga tidak disetujui. Kamu dapat membuat pesanan baru.",
            self::STATUS_EXPIRED => "Pesanan kedaluwarsa karena batas waktu terlewati.",
            default => "",
        };
    }
}
