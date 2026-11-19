<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = Setting::allCached();

        return view('admin.settings.index', compact('settings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $allowed = [
            'site_name',
            'site_owner',
            'site_tagline',
            'city',
            'phone',
            'whatsapp_number',
            'email',
            'address',
            'working_hours',
            'paytr_mode',
            'cash_on_delivery_enabled',
            'min_order_amount',
        ];

        foreach ($allowed as $key) {
            if ($request->has($key)) {
                Setting::setValue($key, (string) $request->input($key));
            }
        }

        Setting::clearCache();

        return back()->with('status', 'Ayarlar başarıyla kaydedildi.');
    }
}
