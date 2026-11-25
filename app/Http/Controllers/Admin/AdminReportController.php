<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminReportController extends Controller
{
    protected ReportService $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function index(Request $request)
    {
        $period = $request->query('period', 'this_month');
        $today = Carbon::today();

        switch ($period) {
            case 'today':
                $startDate = $today->toDateString();
                $endDate = $today->toDateString();
                break;
            case '7_days':
                $startDate = $today->copy()->subDays(6)->toDateString();
                $endDate = $today->toDateString();
                break;
            case 'custom':
                $startDate = $request->query('start_date', $today->copy()->startOfMonth()->toDateString());
                $endDate = $request->query('end_date', $today->toDateString());
                break;
            case 'this_month':
            default:
                $startDate = $today->copy()->startOfMonth()->toDateString();
                $endDate = $today->copy()->endOfMonth()->toDateString();
                break;
        }

        $reportData = $this->reportService->getSalesReport($startDate, $endDate);

        return view('admin.reports.index', array_merge($reportData, [
            'period'     => $period,
            'start_date' => $startDate,
            'end_date'   => $endDate,
        ]));
    }

    /**
     * Unduh Laporan Penjualan Format PDF (DomPDF A4 dengan kop resmi toko).
     */
    public function exportPdf(Request $request)
    {
        $startDate = $request->query('start_date', Carbon::today()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', Carbon::today()->toDateString());

        $reportData = $this->reportService->getSalesReport($startDate, $endDate);

        $settings = [
            'nama_toko'   => Setting::get('nama_toko', 'Yorlan Cakes Palembang'),
            'alamat_toko' => Setting::get('alamat_toko', 'Palembang'),
            'telepon_toko'=> Setting::get('telepon_toko', '0812-7890-1234'),
        ];

        $pdf = Pdf::loadView('pdf.sales-report', array_merge($reportData, [
            'startDate'    => $startDate,
            'endDate'      => $endDate,
            'totalRevenue' => $reportData['total_revenue'],
            'totalDp'      => $reportData['total_dp'],
            'settings'     => $settings,
            'printed_by'   => auth()->user()->name,
        ]))->setPaper('a4', 'landscape');

        return $pdf->download("laporan-penjualan-yorlan-{$startDate}-sd-{$endDate}.pdf");
    }

    /**
     * Ekspor Laporan Penjualan ke CSV.
     */
    public function exportCsv(Request $request)
    {
        $startDate = $request->query('start_date', Carbon::today()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', Carbon::today()->toDateString());

        $reportData = $this->reportService->getSalesReport($startDate, $endDate);

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"laporan-penjualan-{$startDate}-sd-{$endDate}.csv\"",
        ];

        return response()->stream(function () use ($reportData) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM
            fputcsv($handle, ['No', 'No. Pesanan', 'Tanggal Ambil', 'Nama Pelanggan', 'WhatsApp', 'Basis Kue', 'Ukuran', 'Tinggi', 'Metode', 'Total (Rp)', 'DP (Rp)']);

            foreach ($reportData['orders'] as $idx => $order) {
                fputcsv($handle, [
                    $idx + 1,
                    $order->order_no,
                    $order->pickup_date->format('Y-m-d'),
                    $order->user->name ?? '',
                    $order->user->whatsapp ?? '',
                    $order->cakeBase->name ?? '',
                    $order->cakeSize->name ?? '',
                    $order->cakeHeight->name ?? '',
                    $order->method === 'delivery' ? 'Antar' : 'Ambil di Toko',
                    $order->activePriceOffer ? $order->activePriceOffer->total : 0,
                    $order->dpPayment ? $order->dpPayment->amount : 0,
                ]);
            }
            fclose($handle);
        }, 200, $headers);
    }
}
