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
            'paypal_enabled',
            'paypal_email',
            'paypal_client_id',
            'paypal_mode',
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
            'hero_badge_text',
            'hero_title',
            'hero_subtitle',
            'hero_button_text',
            'hero_button_url',
        ];

        foreach ($allowed as $key) {
            if ($request->has($key)) {
                Setting::setValue($key, (string) $request->input($key));
            }
        }

        // Hero Banner Görseli Yükleme & Kaldırma
        if ($request->boolean('remove_hero_image')) {
            $currentImg = Setting::getValue('hero_image');
            if ($currentImg && \Illuminate\Support\Facades\Storage::disk('public')->exists($currentImg)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($currentImg);
            }
            Setting::setValue('hero_image', '');
        } elseif ($request->hasFile('hero_image') && $request->file('hero_image')->isValid()) {
            $file = $request->file('hero_image');
            $filename = 'hero_banner_' . time() . '.' . ($file->getClientOriginalExtension() ?: 'jpg');
            $path = $file->storeAs('hero', $filename, 'public');
            Setting::setValue('hero_image', $path);
        }

        Setting::clearCache();

        return back()->with('status', 'Ayarlar başarıyla kaydedildi.');
    }
}
