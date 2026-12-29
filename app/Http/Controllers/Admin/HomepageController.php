<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Setting;
use App\Services\HomepageService;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HomepageController extends Controller
{
    public function index(): View
    {
        $settings = Setting::allCached();
        $config = HomepageService::getRawConfig($settings);
        $themes = HomepageService::themes();
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        return view('admin.homepage.index', compact('settings', 'config', 'themes', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $settings = Setting::allCached();
        $current = HomepageService::getRawConfig($settings);

        // 1. Üst Bento 3'lü Banner Ayarları
        $bento = $current['bento'];
        foreach (['main', 'side_top', 'side_bottom'] as $slot) {
            $input = (array) $request->input("bento.{$slot}", []);
            $existingImage = (string) ($bento[$slot]['image'] ?? '');
            $imagePath = $this->processImageSlot(
                $request->file("bento_image_{$slot}"),
                $request->boolean("remove_bento_image_{$slot}"),
                $existingImage,
                "bento_{$slot}"
            );

            $bento[$slot] = array_merge($bento[$slot], [
                'badge' => trim((string) ($input['badge'] ?? '')),
                'title' => trim((string) ($input['title'] ?? '')),
                'subtitle' => trim((string) ($input['subtitle'] ?? '')),
                'theme' => $this->validTheme((string) ($input['theme'] ?? 'emerald')),
                'show_overlay' => ! empty($input['show_overlay']),
                'image' => $imagePath,
            ]);

            if ($slot === 'main') {
                $bento[$slot]['button_text'] = trim((string) ($input['button_text'] ?? 'Çiçekleri İncele'));
                $bento[$slot]['button_url'] = trim((string) ($input['button_url'] ?? '/tum-urunler'));

                // Geriye dönük uyumluluk için tekil hero ayarlarını senkron tut
                Setting::setValue('hero_badge_text', $bento['main']['badge']);
                Setting::setValue('hero_title', $bento['main']['title']);
                Setting::setValue('hero_subtitle', $bento['main']['subtitle']);
                Setting::setValue('hero_button_text', $bento['main']['button_text']);
                Setting::setValue('hero_button_url', $bento['main']['button_url']);
                Setting::setValue('hero_image', $imagePath);
            } else {
                $bento[$slot]['url'] = trim((string) ($input['url'] ?? '/tum-urunler'));
            }
        }
        Setting::setValue(HomepageService::KEY_BENTO, json_encode($bento, JSON_UNESCAPED_UNICODE));

        // 2. 3'lü Kategori / Fırsat Şeridi Kartları
        $stripCards = $current['strip_cards'];
        for ($i = 0; $i < 3; $i++) {
            $input = (array) $request->input("strip.{$i}", []);
            $existingImage = (string) ($stripCards[$i]['image'] ?? '');
            $imagePath = $this->processImageSlot(
                $request->file("strip_image_{$i}"),
                $request->boolean("remove_strip_image_{$i}"),
                $existingImage,
                "strip_{$i}"
            );

            $stripCards[$i] = [
                'badge' => trim((string) ($input['badge'] ?? '')),
                'title' => trim((string) ($input['title'] ?? '')),
                'subtitle' => trim((string) ($input['subtitle'] ?? '')),
                'url' => trim((string) ($input['url'] ?? '')),
                'theme' => $this->validTheme((string) ($input['theme'] ?? 'emerald')),
                'image' => $imagePath,
            ];
        }
        Setting::setValue(HomepageService::KEY_STRIP_CARDS, json_encode($stripCards, JSON_UNESCAPED_UNICODE));

        // 3. Vitrin Bölümleri & Kategori Karuselleri
        $secInput = (array) $request->input('sections', []);
        $sections = [
            'show_circle_categories' => ! empty($secInput['show_circle_categories']),
            'show_campaign_carousel' => ! empty($secInput['show_campaign_carousel']),
            'featured_title' => trim((string) ($secInput['featured_title'] ?? 'Öne Çıkan Çiçek & Aranjmanlar')),
            'featured_subtitle' => trim((string) ($secInput['featured_subtitle'] ?? '')),
            'featured_limit' => max(4, min(20, (int) ($secInput['featured_limit'] ?? 10))),
            'show_category_carousels' => ! empty($secInput['show_category_carousels']),
            'carousel_category_ids' => array_values(array_filter(array_map('intval', (array) ($secInput['carousel_category_ids'] ?? [])))),
            'show_delivery_process' => ! empty($secInput['show_delivery_process']),
            'show_seo_band' => ! empty($secInput['show_seo_band']),
            'seo_band_title' => trim((string) ($secInput['seo_band_title'] ?? '')),
            'seo_band_text' => trim((string) ($secInput['seo_band_text'] ?? '')),
            'show_faqs' => ! empty($secInput['show_faqs']),
        ];
        Setting::setValue(HomepageService::KEY_SECTIONS, json_encode($sections, JSON_UNESCAPED_UNICODE));

        // 4. Sıkça Sorulan Sorular (SSS)
        $faqs = [];
        foreach ((array) $request->input('faqs', []) as $row) {
            $q = trim((string) ($row['q'] ?? ''));
            $a = trim((string) ($row['a'] ?? ''));
            if ($q !== '' && $a !== '') {
                $faqs[] = ['q' => $q, 'a' => $a];
            }
        }
        Setting::setValue(HomepageService::KEY_FAQS, json_encode($faqs, JSON_UNESCAPED_UNICODE));

        Setting::clearCache();

        return redirect()
            ->route('admin.homepage.index', ['tab' => $request->input('active_tab', 'bento')])
            ->with('status', 'Ana sayfa ve banner ayarları başarıyla kaydedildi.');
    }

    private function processImageSlot(?UploadedFile $file, bool $remove, string $existingPath, string $prefix): string
    {
        if ($remove) {
            if ($existingPath !== '' && Storage::disk('public')->exists($existingPath)) {
                Storage::disk('public')->delete($existingPath);
            }

            return '';
        }

        if ($file && $file->isValid()) {
            $ext = ImageService::guvenliUzanti($file);
            if ($existingPath !== '' && Storage::disk('public')->exists($existingPath)) {
                Storage::disk('public')->delete($existingPath);
            }
            $filename = $prefix . '_' . time() . '.' . $ext;

            return (string) $file->storeAs('banners', $filename, 'public');
        }

        return $existingPath;
    }

    private function validTheme(string $theme): string
    {
        return array_key_exists($theme, HomepageService::themes()) ? $theme : 'emerald';
    }
}
