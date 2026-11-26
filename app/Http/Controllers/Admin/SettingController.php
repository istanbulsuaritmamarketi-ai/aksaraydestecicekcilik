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
            'google_analytics_id',
            'meta_pixel_id',
            'google_ads_id',
            'header_scripts',
            'footer_scripts',
            'meta_title',
            'meta_description',
            'shop_lat',
            'shop_lng',
            'bank_name',
            'bank_account_holder',
            'bank_iban',
            'tax_office',
            'tax_number',
            'mersis_number',
            'trade_registry_number',
            'announcement_text',
            'instagram_url',
            'facebook_url',
            'google_maps_url',
            'google_maps_embed',
            'google_place_id',
            'google_places_api_key',
            'custom_bouquet_min_stems',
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
