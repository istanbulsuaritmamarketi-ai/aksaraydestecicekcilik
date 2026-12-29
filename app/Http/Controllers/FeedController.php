<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\DeliveryRegion;
use App\Models\Product;
use App\Models\Setting;
use App\Support\Katalog;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class FeedController extends Controller
{
    public function googleMerchant(): Response
    {
        // Satış kapalıyken besleme boş döner; Google Alışveriş ilanları kendiliğinden kalkar.
        $products = ! Katalog::satisAcik() ? collect() : Product::query()
            ->active()
            ->with(['category', 'images'])
            ->get();

        $siteUrl = route('home');
        $siteName = Setting::getValue('site_name', config('app.name', 'Deste Çiçekçilik'));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0">' . "\n";
        $xml .= '  <channel>' . "\n";
        $xml .= '    <title>' . htmlspecialchars($siteName) . ' — Aksaray Çiçek Kataloğu</title>' . "\n";
        $xml .= '    <link>' . htmlspecialchars($siteUrl) . '</link>' . "\n";
        $xml .= '    <description>' . (Katalog::satisAcik() ? 'Aksaray aynı gün teslim taze çiçekler, buketler, orkide ve çelenkler.' : 'Aksaray taze çiçekler, buketler, orkide ve çelenkler.') . '</description>' . "\n";

        foreach ($products as $p) {
            $desc = $p->summary ?: ($p->description ? Str::limit(strip_tags($p->description), 500) : $p->name);
            $xml .= '    <item>' . "\n";
            $xml .= '      <g:id>' . $p->id . '</g:id>' . "\n";
            $xml .= '      <g:title><![CDATA[' . $p->name . ']]></g:title>' . "\n";
            $xml .= '      <g:description><![CDATA[' . $desc . ']]></g:description>' . "\n";
            $xml .= '      <g:link>' . htmlspecialchars(route('catalog.product', $p->slug)) . '</g:link>' . "\n";
            $xml .= '      <g:image_link>' . htmlspecialchars($p->image_url) . '</g:image_link>' . "\n";
            $xml .= '      <g:condition>new</g:condition>' . "\n";
            $xml .= '      <g:availability>' . ($p->stock_quantity > 0 ? 'in_stock' : 'out_of_stock') . '</g:availability>' . "\n";
            $xml .= '      <g:price>' . number_format($p->effective_price, 2, '.', '') . ' TRY</g:price>' . "\n";
            $xml .= '      <g:brand>' . htmlspecialchars($siteName) . '</g:brand>' . "\n";
            $xml .= '      <g:google_product_category>Home &amp; Garden &gt; Plants &gt; Flowers &gt; Cut Flowers</g:google_product_category>' . "\n";
            $xml .= '    </item>' . "\n";
        }

        $xml .= '  </channel>' . "\n";
        $xml .= '</rss>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }

    public function sitemap(): Response
    {
        $categories = Category::query()->where('is_active', true)->get();
        $products = Product::query()->active()->get();
        $regions = DeliveryRegion::query()->where('is_active', true)->whereNotNull('slug')->get();
        $posts = BlogPost::query()->published()->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // Statik Ana Sayfalar
        $statics = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('catalog.all'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('custom_bouquet.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('blog.index'), 'priority' => '0.8', 'changefreq' => 'daily'],
            ['loc' => route('checkout.track'), 'priority' => '0.6', 'changefreq' => 'weekly'],
            ['loc' => url('/mesafeli-satis-sozlesmesi'), 'priority' => '0.5', 'changefreq' => 'monthly'],
            ['loc' => url('/on-bilgilendirme-formu'), 'priority' => '0.5', 'changefreq' => 'monthly'],
            ['loc' => url('/kvkk-aydinlatma-metni'), 'priority' => '0.5', 'changefreq' => 'monthly'],
            ['loc' => url('/teslimat-ve-iade'), 'priority' => '0.5', 'changefreq' => 'monthly'],
            ['loc' => url('/iletisim'), 'priority' => '0.6', 'changefreq' => 'monthly'],
        ];

        foreach ($statics as $st) {
            $xml .= '  <url>' . "\n";
            $xml .= '    <loc>' . htmlspecialchars($st['loc']) . '</loc>' . "\n";
            $xml .= '    <changefreq>' . $st['changefreq'] . '</changefreq>' . "\n";
            $xml .= '    <priority>' . $st['priority'] . '</priority>' . "\n";
            $xml .= '  </url>' . "\n";
        }

        // Kategoriler
        foreach ($categories as $cat) {
            $xml .= '  <url>' . "\n";
            $xml .= '    <loc>' . htmlspecialchars(route('catalog.category', $cat->slug)) . '</loc>' . "\n";
            $xml .= '    <changefreq>daily</changefreq>' . "\n";
            $xml .= '    <priority>0.8</priority>' . "\n";
            $xml .= '  </url>' . "\n";
        }

        // Ürünler
        foreach ($products as $prod) {
            $lastmod = $prod->updated_at ? $prod->updated_at->toAtomString() : now()->toAtomString();
            $xml .= '  <url>' . "\n";
            $xml .= '    <loc>' . htmlspecialchars(route('catalog.product', $prod->slug)) . '</loc>' . "\n";
            $xml .= '    <lastmod>' . $lastmod . '</lastmod>' . "\n";
            $xml .= '    <changefreq>daily</changefreq>' . "\n";
            $xml .= '    <priority>0.9</priority>' . "\n";
            $xml .= '  </url>' . "\n";
        }

        // Bölge SEO Sayfaları
        foreach ($regions as $reg) {
            $xml .= '  <url>' . "\n";
            $xml .= '    <loc>' . htmlspecialchars(route('seo.region', $reg->slug)) . '</loc>' . "\n";
            $xml .= '    <changefreq>weekly</changefreq>' . "\n";
            $xml .= '    <priority>0.8</priority>' . "\n";
            $xml .= '  </url>' . "\n";
        }

        // Blog Yazıları
        foreach ($posts as $pst) {
            $lastmod = $pst->published_at ? $pst->published_at->toAtomString() : now()->toAtomString();
            $xml .= '  <url>' . "\n";
            $xml .= '    <loc>' . htmlspecialchars(route('blog.show', $pst->slug)) . '</loc>' . "\n";
            $xml .= '    <lastmod>' . $lastmod . '</lastmod>' . "\n";
            $xml .= '    <changefreq>weekly</changefreq>' . "\n";
            $xml .= '    <priority>0.7</priority>' . "\n";
            $xml .= '  </url>' . "\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }
}
