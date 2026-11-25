<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyQuota;
use App\Models\Setting;
use App\Services\QuotaService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminQuotaController extends Controller
{
    protected QuotaService $quotaService;

    public function __construct(QuotaService $quotaService)
    {
        $this->quotaService = $quotaService;
    }

    public function index()
    {
        $calendarQuota = $this->quotaService->getCalendarStatus();
        return view('admin.quota.index', compact('calendarQuota'));
    }

    public function updateCapacity(Request $request, string $date)
    {
        $request->validate([
            'delta' => ['required', 'integer'], // +1, -1, +5, dst.
        ]);

        $quota = DailyQuota::firstOrCreate(
            ['quota_date' => $date],
            ['capacity_points' => 20]
        );

        $newCap = max(0, $quota->capacity_points + (int)$request->delta);
        $quota->update(['capacity_points' => $newCap]);

        return back()->with('success', "Kapasitas kuota untuk tanggal {$date} berhasil diperbarui menjadi {$newCap} poin.");
    }
}
