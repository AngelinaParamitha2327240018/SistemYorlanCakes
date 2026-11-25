<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Order;
use App\Models\OrderReference;
use App\Models\DpPayment;

class OrderPolicy
{
    /**
     * Siapa saja yang bisa melihat pesanan tertentu?
     * Pelanggan hanya bisa melihat miliknya sendiri, admin dan pemilik bisa melihat semua.
     */
    public function view(User $user, Order $order): bool
    {
        if ($user->isAdminOrPemilik()) {
            return true;
        }

        return $order->user_id === $user->id;
    }

    /**
     * Siapa saja yang bisa mengakses berkas privat referensi?
     */
    public function viewReference(User $user, OrderReference $reference): bool
    {
        if ($user->isAdminOrPemilik()) {
            return true;
        }

        return $reference->order && $reference->order->user_id === $user->id;
    }

    /**
     * Siapa saja yang bisa mengakses berkas privat bukti DP?
     */
    public function viewDpPayment(User $user, DpPayment $payment): bool
    {
        if ($user->isAdminOrPemilik()) {
            return true;
        }

        return $payment->order && $payment->order->user_id === $user->id;
    }
}
