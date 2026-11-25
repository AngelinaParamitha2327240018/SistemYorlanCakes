<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\CakeBase;
use App\Models\CakeSize;
use App\Models\CakeHeight;
use App\Models\BasePrice;
use App\Models\DesignSample;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminSettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        $cakeBases = CakeBase::all();
        $cakeSizes = CakeSize::all();
        $cakeHeights = CakeHeight::all();
        $basePrices = BasePrice::with(['cakeBase', 'cakeSize'])->get();
        $designSamples = DesignSample::all();
        $admins = User::where('role', User::ROLE_ADMIN)->get();

        return view('admin.settings.index', compact(
            'settings',
            'cakeBases',
            'cakeSizes',
            'cakeHeights',
            'basePrices',
            'designSamples',
            'admins'
        ));
    }

    public function updateStoreSettings(Request $request)
    {
        $data = $request->except(['_token']);
        foreach ($data as $key => $val) {
            Setting::set($key, $val);
        }

        return back()->with('success', 'Pengaturan toko berhasil disimpan.');
    }

    /**
     * Khusus Pemilik: Mengaktifkan atau menonaktifkan akun admin.
     * Pemilik tidak bisa menonaktifkan dirinya sendiri.
     */
    public function toggleAdminStatus(User $user)
    {
        if (Auth::user()->role !== User::ROLE_PEMILIK) {
            abort(403, 'Hanya Pemilik yang berhak mengelola status akun admin.');
        }

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Kamu tidak dapat menonaktifkan akunmu sendiri.');
        }

        $user->update(['is_active' => !$user->is_active]);
        $statusText = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun admin {$user->name} berhasil {$statusText}.");
    }
}
