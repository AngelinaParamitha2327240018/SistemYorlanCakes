<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductionQuota;
use Illuminate\Http\Request;
use Carbon\Carbon;

class QuotaController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $dates = [];

        for ($i = 0; $i < 14; $i++) {
            $curDate = $today->copy()->addDays($i);
            $dateStr = $curDate->format('Y-m-d');

            $quota = ProductionQuota::firstOrCreate(
                ['date' => $dateStr],
                ['capacity' => $curDate->isWeekend() ? 20 : 15, 'used' => 0]
            );

            $dates[] = [
                'date' => $curDate,
                'date_string' => $dateStr,
                'day_name' => $curDate->translatedFormat('l'),
                'is_weekend' => $curDate->isWeekend(),
                'is_restricted' => $i < 2, // Kurang dari H-2
                'quota' => $quota,
            ];
        }

        return view('admin.quota.index', compact('dates'));
    }

    public function update(Request $request, $date)
    {
        $request->validate([
            'action' => 'required|in:increment,decrement,set',
            'capacity' => 'nullable|integer|min:0',
        ]);

        $quota = ProductionQuota::firstOrCreate(
            ['date' => $date],
            ['capacity' => 15, 'used' => 0]
        );

        if ($request->action === 'increment') {
            $quota->increment('capacity');
        } elseif ($request->action === 'decrement') {
            if ($quota->capacity > $quota->used) {
                $quota->decrement('capacity');
            } else {
                return back()->with('error', 'Kapasitas tidak boleh lebih kecil dari kuota yang sudah terpakai (' . $quota->used . ').');
            }
        } elseif ($request->action === 'set' && $request->filled('capacity')) {
            $newCap = max((int)$request->capacity, $quota->used);
            $quota->update(['capacity' => $newCap]);
        }

        return back()->with('success', 'Kapasitas kuota tanggal ' . $date . ' berhasil diperbarui.');
    }

    public function apiCheck($date)
    {
        $quota = ProductionQuota::where('date', $date)->first();
        if (!$quota) {
            $isWeekend = Carbon::parse($date)->isWeekend();
            return response()->json([
                'capacity' => $isWeekend ? 20 : 15,
                'used' => 0,
                'remaining' => $isWeekend ? 20 : 15,
                'is_full' => false,
            ]);
        }

        return response()->json([
            'capacity' => $quota->capacity,
            'used' => $quota->used,
            'remaining' => $quota->remaining(),
            'is_full' => $quota->isFull(),
        ]);
    }
}
