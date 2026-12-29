@extends('layouts.storefront')

@section('title', $region->seo_title ?: ($region->name . ' Çiçek Siparişi — ' . ($siteSettings['site_name'] ?? 'Deste Çiçekçilik')))
@section('meta_description', $region->seo_description ?: ($region->name . ' bölgesine aynı gün taze çiçek siparişi. Hızlı teslimat, WhatsApp ve canlı takip güvencesi.'))

@push('schema')
    @php
        $regionSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $region->name . ' Çiçek Siparişi ve Teslimatı',
            'areaServed' => [
                '@type' => 'Place',
                'name' => $region->name . ', Aksaray',
            ],
            'provider' => [
                '@type' => 'Florist',
                'name' => $siteSettings['site_name'] ?? 'Deste Çiçekçilik',
                'telephone' => $siteSettings['phone'] ?? '+90 541 215 84 12',
                'url' => route('home'),
            ],
        ];
        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Ana Sayfa', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $region->name . ' Çiçek Siparişi', 'item' => route('seo.region', $region->slug)],
            ],
        ];
    @endphp
    <x-schema-json :data="$regionSchema" />
    <x-schema-json :data="$breadcrumbSchema" />
@endpush

@section('content')
<div class="bg-surface py-8 border-b border-line">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-xs text-muted mb-4 font-medium" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-ink">Ana Sayfa</a>
            <span>/</span>
            <span class="text-ink font-semibold">Aksaray Çiçek Bölgeleri</span>
            <span>/</span>
            <span class="text-brand-700 font-semibold">{{ $region->name }}</span>
        </nav>

        {{-- Bölge Başlığı & Rozetler --}}
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-line shadow-xs">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
@satisacik
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-50 text-brand-800 text-xs font-bold mb-3 border border-brand-200">
                        <span class="w-2 h-2 rounded-full bg-brand-600 animate-pulse"></span>
                        Aksaray Yerel Butik Teslimat
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight font-display">
                        {{ $region->name }} Çiçek Siparişi
                    </h1>
                    <p class="mt-2 text-sm text-muted max-w-2xl leading-relaxed">
                        {{ $region->seo_content ?: ($region->name . ' mahalle ve çevre bölgelerine Deste Çiçekçilik güvencesiyle aynı gün taze çiçek buketi, orkide ve aranjman teslimatı yapıyoruz.') }}
                    </p>
                    @if($region->landmarks)
                        <div class="mt-3 flex items-center gap-2 text-xs text-muted">
                            <span class="font-bold text-ink">Hizmet Alanı:</span>
                            <span>{{ $region->landmarks }}</span>
                        </div>
                    @endif
                </div>

                {{-- Hızlı Teslimat Kartı --}}
                <div class="shrink-0 bg-surface rounded-xl p-4 sm:p-5 border border-line flex flex-col gap-2 min-w-[240px]">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-muted">Tahmini Teslimat:</span>
                        <span class="font-bold text-ink">{{ $region->estimated_delivery_time }}</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-muted">Kurye Ücreti:</span>
                        <span class="font-extrabold text-brand-700">
                            {{ $region->fee <= 0 ? 'Ücretsiz Teslimat' : number_format($region->fee, 0, ',', '.') . ' TL' }}
                        </span>
                    </div>
                    @if($region->min_order_amount > 0)
                        <div class="flex items-center justify-between text-[11px] text-muted border-t border-line/60 pt-2">
                            <span>Min. Sipariş:</span>
                            <span class="font-semibold">{{ number_format($region->min_order_amount, 0, ',', '.') }} TL</span>
                        </div>
                    @endif
                    <a
                        href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412')) }}?text={{ urlencode('Merhaba, ' . $region->name . ' bölgesine çiçek siparişi vermek istiyorum.') }}"
                        target="_blank"
                        rel="noopener"
                        class="mt-2 w-full h-9 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition flex items-center justify-center gap-2"
                    >
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        WhatsApp'tan Sipariş Ver
                    </a>
                </div>
@else
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-50 text-brand-800 text-xs font-bold mb-3 border border-brand-200">
                        <span class="w-2 h-2 rounded-full bg-brand-600 animate-pulse"></span>
                        Aksaray Çiçek Atölyesi
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight font-display">
                        {{ $region->name }} Çiçek Kataloğu
                    </h1>
                    <p class="mt-2 text-sm text-muted max-w-2xl leading-relaxed">
                        {{ \App\Support\Katalog::notr($region->seo_content, $region->name . ' için atölyemizde özenle hazırlanan taze çiçek buketi, orkide ve aranjman modellerimizi inceleyebilirsiniz.') }}
                    </p>
                    @if($region->landmarks)
                        <div class="mt-3 flex items-center gap-2 text-xs text-muted">
                            <span class="font-bold text-ink">Bölge:</span>
                            <span>{{ $region->landmarks }}</span>
                        </div>
                    @endif
                </div>

                <div class="shrink-0 bg-surface rounded-xl p-4 sm:p-5 border border-line flex flex-col gap-2 min-w-[240px]">
                    <p class="text-xs font-bold text-ink">Ürünler Hakkında Bilgi</p>
                    <p class="text-[11px] text-muted leading-relaxed">Atölyemizdeki çiçek çeşitleri için bize ulaşabilirsiniz.</p>
                    <a
                        href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412')) }}?text={{ urlencode('Merhaba, ürünleriniz hakkında bilgi almak istiyorum.') }}"
                        target="_blank"
                        rel="noopener"
                        class="mt-1 w-full h-9 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition flex items-center justify-center gap-2"
                    >
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        WhatsApp Bilgi Hattı
                    </a>
                </div>
@endsatisacik
            </div>
        </div>
    </div>
</div>

{{-- Popüler Çiçekler Izgarası --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-ink">
                {{ $region->name }} İçin En Çok Tercih Edilen Çiçekler
            </h2>
@satisacik
            <p class="text-xs sm:text-sm text-muted mt-1">Aynı gün teslim, taze mezat çiçekleri</p>
@else
            <p class="text-xs sm:text-sm text-muted mt-1">Atölyemizde hazırlanan taze mezat çiçekleri</p>
@endsatisacik
        </div>
        <a href="{{ route('home') }}" class="text-xs sm:text-sm font-bold text-brand-600 hover:text-brand-800 transition">
            Tüm Kataloğu Gör &rarr;
        </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
        @foreach($products as $product)
            <div class="group bg-white rounded-2xl border border-line overflow-hidden hover:shadow-md transition flex flex-col">
                <a href="{{ route('catalog.product', $product->slug) }}" class="block relative aspect-square bg-surface overflow-hidden">
                    <img
                        src="{{ $product->image_url }}"
                        alt="{{ $product->name }}"
                        loading="lazy"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                    >
@satisacik
                    @if($product->badge)
                        <span class="absolute top-2 left-2 px-2.5 py-1 rounded-md bg-rose-brand-600 text-white text-[10px] font-extrabold uppercase tracking-wider">
                            {{ $product->badge }}
                        </span>
                    @endif
@else
                    @if($product->badge && \App\Support\Katalog::notr($product->badge))
                        <span class="absolute top-2 left-2 px-2.5 py-1 rounded-md bg-brand-900 text-white text-[10px] font-extrabold uppercase tracking-wider">
                            {{ $product->badge }}
                        </span>
                    @endif
@endsatisacik
                </a>
                <div class="p-4 flex flex-col flex-1">
                    <span class="text-[11px] font-semibold text-leaf-500 uppercase tracking-wider">
                        {{ $product->category?->name ?? 'Çiçek' }}
                    </span>
                    <h3 class="text-sm font-bold text-ink mt-1 line-clamp-2 leading-snug">
                        <a href="{{ route('catalog.product', $product->slug) }}" class="hover:text-brand-600 transition">
                            {{ $product->name }}
                        </a>
                    </h3>
@satisacik
                    <div class="mt-auto pt-3 flex items-baseline justify-between">
                        <div class="flex items-baseline gap-1.5">
                            <span class="text-base font-extrabold text-ink">
                                {{ number_format($product->effective_price, 0, ',', '.') }} TL
                            </span>
                            @if($product->hasDiscount())
                                <span class="text-xs text-muted line-through">
                                    {{ number_format($product->base_price, 0, ',', '.') }} TL
                                </span>
                            @endif
                        </div>
                        <a
                            href="{{ route('catalog.product', $product->slug) }}"
                            class="h-8 px-3 rounded-lg bg-brand-50 hover:bg-brand-600 text-brand-700 hover:text-white text-xs font-bold transition flex items-center justify-center"
                        >
                            İncele
                        </a>
                    </div>
@else
                    <div class="mt-auto pt-3">
                        <a
                            href="{{ route('catalog.product', $product->slug) }}"
                            class="w-full h-8 px-3 rounded-lg bg-brand-50 hover:bg-brand-600 text-brand-700 hover:text-white text-xs font-bold transition flex items-center justify-center"
                        >
                            İncele
                        </a>
                    </div>
@endsatisacik
                </div>
            </div>
        @endforeach
    </div>
</div>

{{-- Aksaray Yerel Güven ve Yorumlar --}}
<div class="bg-surface py-12 border-t border-line">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-xl mx-auto mb-10">
            <span class="text-xs font-bold uppercase tracking-wider text-leaf-500">Aksaray Müşteri Memnuniyeti</span>
            <h2 class="text-2xl font-extrabold text-ink mt-1">Müşteri Yorumları</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($reviews as $rev)
                <div class="bg-white rounded-xl p-5 border border-line shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-1 text-amber-500 text-sm mb-2">
                            @for($i = 0; $i < $rev->rating; $i++)
                                ★
                            @endfor
                        </div>
                        <p class="text-xs text-ink/80 leading-relaxed italic">
                            "{{ $rev->comment }}"
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-line/60 flex items-center justify-between text-[11px]">
                        <span class="font-bold text-ink">{{ $rev->customer_name }}</span>
                        <span class="text-muted">{{ $rev->district ?: 'Aksaray' }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Diğer Teslimat Bölgeleri --}}
@if($otherRegions->isNotEmpty())
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
@satisacik
        <h3 class="text-sm font-bold text-ink uppercase tracking-wider mb-4">Diğer Aksaray Çiçek Teslimat Bölgelerimiz</h3>
@else
        <h3 class="text-sm font-bold text-ink uppercase tracking-wider mb-4">Diğer Aksaray Bölgeleri</h3>
@endsatisacik
        <div class="flex flex-wrap gap-2">
            @foreach($otherRegions as $or)
                @if($or->slug)
@satisacik
                    <a
                        href="{{ route('seo.region', $or->slug) }}"
                        class="px-3.5 py-2 rounded-xl bg-surface hover:bg-brand-50 border border-line text-xs font-semibold text-ink hover:text-brand-700 transition"
                    >
                        {{ $or->name }} Çiçek Siparişi
                    </a>
@else
                    <a
                        href="{{ route('seo.region', $or->slug) }}"
                        class="px-3.5 py-2 rounded-xl bg-surface hover:bg-brand-50 border border-line text-xs font-semibold text-ink hover:text-brand-700 transition"
                    >
                        {{ $or->name }} Çiçek Kataloğu
                    </a>
@endsatisacik
                @endif
            @endforeach
        </div>
    </div>
@endif

{{-- Schema.org JSON-LD LocalBusiness & FlowerStore --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "FlowerStore",
  "name": "{{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }} - {{ $region->name }}",
  "image": "{{ asset('images/logo.png') }}",
  "telephone": "{{ $siteSettings['phone'] ?? '+90 541 215 84 12' }}",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Taşpazar Mah. Atatürk Bulvarı No:42/A",
    "addressLocality": "Aksaray",
    "addressRegion": "Aksaray",
    "postalCode": "68100",
    "addressCountry": "TR"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 38.3687,
    "longitude": 34.0370
  },
  "areaServed": {
    "@type": "AdministrativeArea",
    "name": "{{ $region->name }}, Aksaray"
  },
  "priceRange": "₺₺",
  "openingHoursSpecification": {
    "@type": "OpeningHoursSpecification",
    "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"],
    "opens": "08:30",
    "closes": "22:00"
  }
}
</script>
@endsection
