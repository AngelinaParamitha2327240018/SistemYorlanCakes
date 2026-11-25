<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductionOrnament;
use App\Models\Setting;
use App\Services\RecapService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminRecapController extends Controller
{
    protected RecapService $recapService;

    public function __construct(RecapService $recapService)
    {
        $this->recapService = $recapService;
    }

    public function index(Request $request)
    {
        $date = $request->query('date', Carbon::today()->addDays(2)->toDateString());
        $recapData = $this->recapService->getDailyRecap($date);

        return view('admin.recap.index', array_merge($recapData, ['selected_date' => $date]));
    }

    /**
     * Simpan ornamen yang perlu disiapkan untuk pesanan tertentu.
     */
    public function saveOrnament(Request $request, Order $order)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'qty'  => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        ProductionOrnament::create([
            'order_id' => $order->id,
            'name'     => $request->name,
            'qty'      => $request->qty,
            'note'     => $request->note,
        ]);

        return back()->with('success', 'Ornamen berhasil ditambahkan ke lembar kerja dapur.');
    }

    public function deleteOrnament(ProductionOrnament $ornament)
    {
        $ornament->delete();
        return back()->with('success', 'Ornamen berhasil dihapus.');
    }

    /**
     * Cetak Lembar Kerja Rekapitulasi Produksi Harian format PDF (DomPDF).
     */
    public function exportPdf(string $date)
    {
        $recapData = $this->recapService->getDailyRecap($date);

        // Catat versi cetak
        $printRecord = $this->recapService->recordPrint($date, $recapData['total_count'], Auth::user());

        $settings = [
            'nama_toko'   => Setting::get('nama_toko', 'Yorlan Cakes Palembang'),
            'alamat_toko' => Setting::get('alamat_toko', 'Palembang'),
            'telepon_toko'=> Setting::get('telepon_toko', '0812-7890-1234'),
        ];

        $pdf = Pdf::loadView('pdf.daily-recap', [
            'date'           => $date,
            'pickupOrders'   => $recapData['pickup_orders'],
            'deliveryOrders' => $recapData['delivery_orders'],
            'print_record'   => $printRecord,
            'settings'       => $settings,
        ])->setPaper('a4', 'portrait');

        return $pdf->download("rekap-produksi-yorlan-{$date}-v{$printRecord->version}.pdf");
    }

    /**
     * Tampilan ramah cetak browser (print view tanpa menu) untuk dapur.
     */
    public function printView(string $date)
    {
        $recapData = $this->recapService->getDailyRecap($date);
        $printRecord = $this->recapService->recordPrint($date, $recapData['total_count'], Auth::user());

        $settings = [
            'nama_toko'   => Setting::get('nama_toko', 'Yorlan Cakes Palembang'),
            'alamat_toko' => Setting::get('alamat_toko', 'Palembang'),
            'telepon_toko'=> Setting::get('telepon_toko', '0812-7890-1234'),
        ];

        return view('admin.recap.print', array_merge($recapData, [
            'print_record' => $printRecord,
            'settings'     => $settings,
        ]));
    }
}
