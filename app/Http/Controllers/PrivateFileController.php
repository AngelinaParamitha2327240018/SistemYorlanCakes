<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderReference;
use App\Models\DpPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrivateFileController extends Controller
{
    /**
     * Tampilkan atau unduh berkas gambar referensi pesanan (storage/app/private/references)
     */
    public function showReference(OrderReference $reference)
    {
        $this->authorize('viewReference', $reference);

        if (!Storage::disk('local')->exists($reference->path)) {
            abort(404, 'Berkas referensi tidak ditemukan di server.');
        }

        return Storage::disk('local')->response($reference->path);
    }

    /**
     * Tampilkan atau unduh bukti transfer DP (storage/app/private/proofs)
     */
    public function showDpPayment(DpPayment $payment)
    {
        $this->authorize('viewDpPayment', $payment);

        if (!Storage::disk('local')->exists($payment->proof_path)) {
            abort(404, 'Berkas bukti pembayaran tidak ditemukan di server.');
        }

        return Storage::disk('local')->response($payment->proof_path);
    }
}
