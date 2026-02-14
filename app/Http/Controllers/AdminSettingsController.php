<?php

namespace App\Http\Controllers;

use App\Models\LoyaltySetting;
use App\Services\AuditService;
use Illuminate\Http\Request;

class AdminSettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'points_per_amount' => LoyaltySetting::get('points_per_amount', 10),
            'amount_per_point_redeem' => LoyaltySetting::get('amount_per_point_redeem', 0.10),
            'points_expiry_months' => LoyaltySetting::get('points_expiry_months', 6),
            'min_redeem_points' => LoyaltySetting::get('min_redeem_points', 50),
            'auto_blacklist_no_show_count' => LoyaltySetting::get('auto_blacklist_no_show_count', 3),
            'earning_enabled' => LoyaltySetting::get('earning_enabled', 'true'),
            'redemption_enabled' => LoyaltySetting::get('redemption_enabled', 'true'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'points_per_amount' => 'required|numeric|min:0',
            'amount_per_point_redeem' => 'required|numeric|min:0',
            'points_expiry_months' => 'required|integer|min:1',
            'min_redeem_points' => 'required|integer|min:0',
            'auto_blacklist_no_show_count' => 'required|integer|min:1',
            'earning_enabled' => 'nullable',
            'redemption_enabled' => 'nullable',
        ]);

        foreach ($data as $key => $value) {
            if ($key === 'earning_enabled' || $key === 'redemption_enabled') continue;
            LoyaltySetting::set($key, $value);
        }

        LoyaltySetting::set('earning_enabled', $request->has('earning_enabled') ? 'true' : 'false');
        LoyaltySetting::set('redemption_enabled', $request->has('redemption_enabled') ? 'true' : 'false');

        AuditService::log(auth()->id(), 'settings_updated', 'loyalty_settings', null, $data);

        return back()->with('success', 'تم تحديث الإعدادات بنجاح');
    }
}
