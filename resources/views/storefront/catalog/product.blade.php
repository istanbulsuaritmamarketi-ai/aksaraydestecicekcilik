@extends('layouts.storefront')

@section('title', $product->name . ' — ' . ($siteSettings['site_name'] ?? 'Deste Çiçekçilik'))
@section('meta_description', $product->summary ?: ($product->name . ' - Aksaray içi aynı gün teslimat. Taze çiçek buketleri ve özel aranjmanlar.'))
@section('og_type', 'product')
@section('og_image', $product->image_url)

@push('schema')
    @php
        $productSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'image' => $product->images->isNotEmpty()
                ? $product->images->map(fn ($img) => $img->original_url ?: $img->card_url)->values()->all()
                : [$product->image_url],
            'description' => $product->summary ?: strip_tags((string) ($product->description ?: $product->name)),
            'sku' => 'DST-' . $product->id,
            'brand' => [
                '@type' => 'Brand',
                'name' => $siteSettings['site_name'] ?? 'Deste Çiçekçilik',
            ],
            'offers' => [
                '@type' => 'Offer',
                'url' => route('catalog.product', $product->slug),
                'priceCurrency' => 'TRY',
                'price' => number_format((float) $product->effective_price, 2, '.', ''),
                'availability' => $product->stock_quantity > 0
                    ? 'https://schema.org/InStock'
                    : 'https://schema.org/OutOfStock',
                'itemCondition' => 'https://schema.org/NewCondition',
            ],
        ];
        $breadcrumbItems = [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Ana Sayfa', 'item' => route('home')],
        ];
        if ($product->category) {
            $breadcrumbItems[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $product->category->name, 'item' => route('catalog.category', $product->category->slug)];
            $breadcrumbItems[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $product->name, 'item' => route('catalog.product', $product->slug)];
        } else {
            $breadcrumbItems[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $product->name, 'item' => route('catalog.product', $product->slug)];
        }
        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $breadcrumbItems,
        ];
    @endphp
    <x-schema-json :data="$productSchema" />
    <x-schema-json :data="$breadcrumbSchema" />
@endpush

@php
    $galleryImages = $product->images->isNotEmpty()
        ? $product->images->map(fn($img) => [
            'original' => $img->original_url,
            'detail' => $img->original_url ?: ($img->detail_url ?? $img->card_url),
            'thumb' => $img->thumb_url ?? $img->card_url,
        ])->values()
        : collect([
            [
                'original' => $product->image_url,
                'detail' => $product->image_url,
                'thumb' => $product->image_url,
            ]
        ]);
@endphp

@section('content')
    <div
        class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10"
        x-data="{
            gallery: {{ json_encode($galleryImages) }},
            activeImageIndex: 0,
            lightboxOpen: false,
            zoomScale: 1,
            touchStartX: 0,
            touchStartY: 0,
            isSwiping: false,
            toggleZoom() {
                this.zoomScale = this.zoomScale === 1 ? 2 : 1;
            },
            nextImage() {
                if (this.gallery.length > 1) {
                    this.activeImageIndex = (this.activeImageIndex + 1) % this.gallery.length;
                    this.zoomScale = 1;
                }
            },
            prevImage() {
                if (this.gallery.length > 1) {
                    this.activeImageIndex = (this.activeImageIndex - 1 + this.gallery.length) % this.gallery.length;
                    this.zoomScale = 1;
                }
            },
            handleTouchStart(e) {
                if (e.touches && e.touches.length > 1) return;
                const touch = e.changedTouches ? e.changedTouches[0] : (e.touches ? e.touches[0] : e);
                this.touchStartX = touch.clientX;
                this.touchStartY = touch.clientY;
                this.isSwiping = true;
            },
            handleTouchEnd(e) {
                if (!this.isSwiping) return;
                this.isSwiping = false;
                const touch = e.changedTouches ? e.changedTouches[0] : e;
                const diffX = this.touchStartX - touch.clientX;
                const diffY = this.touchStartY - touch.clientY;
                if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 35) {
                    if (diffX > 0) {
                        this.nextImage();
                    } else {
                        this.prevImage();
                    }
                }
            },
            basePrice: {{ \App\Support\Katalog::satisAcik() ? (float) $product->effective_price : 0 }},
            selectedPriceDiff: 0,
            selectedVariantId: {{ $product->variants->first()?->id ?? 'null' }},
            selectedVariantName: '{{ addslashes($product->variants->first()?->name ?? 'Standart') }}',
            quantity: 1,
            get currentTotal() {
                return ((this.basePrice + this.selectedPriceDiff) * this.quantity).toFixed(2);
            },
            get whatsappUrl() {
                const base = 'https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412')) }}';
                const msg = encodeURIComponent({!! \App\Support\Katalog::satisAcik() ? "'Merhaba, sitenizdeki \\'' + '" . e(addslashes($product->name)) . "' + '\\' (' + this.selectedVariantName + ' x' + this.quantity + ' - ' + this.currentTotal + ' ₺) ürününden sipariş vermek istiyorum.\\nÜrün linki: ' + window.location.href" : "'Merhaba, ürünleriniz hakkında bilgi almak istiyorum.'" !!});
                return base + '?text=' + msg;
            }
        }"
    >
        {{-- Ekmek Kırıntısı (Breadcrumbs) --}}
        <div class="mb-6">
            <nav class="flex items-center gap-2 text-xs text-muted truncate">
                <a href="{{ route('home') }}" class="hover:text-ink transition shrink-0">Ana Sayfa</a>
                <span>/</span>
                <a href="{{ route('catalog.category', $product->category->slug) }}" class="hover:text-ink transition shrink-0">{{ $product->category->name }}</a>
                <span>/</span>
                <span class="text-ink font-semibold truncate">{{ $product->name }}</span>
            </nav>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
            {{-- Sol: Fotoğraf Galerisi (Sağa Sola Kaydırılabilir / Swipe Destekli Slider) --}}
            <div class="lg:col-span-6 space-y-4">
                <div
                    class="relative aspect-square rounded-3xl bg-white border border-line overflow-hidden shadow-sm select-none touch-pan-y"
                    @touchstart.passive="handleTouchStart($event)"
                    @touchend.passive="handleTouchEnd($event)"
                    @keydown.right.window="nextImage()"
                    @keydown.left.window="prevImage()"
                >
                    {{-- Yatay Kayan Görsel Şeridi (Slide Track) --}}
                    <div
                        class="flex h-full transition-transform duration-300 ease-out will-change-transform"
                        :style="'transform: translateX(-' + (activeImageIndex * 100) + '%)'"
                    >
                        @foreach($galleryImages as $idx => $img)
                            <div class="w-full h-full shrink-0 relative bg-white flex items-center justify-center p-2 sm:p-4">
                                <img
                                    src="{{ $img['detail'] }}"
                                    alt="{{ $product->name }} - Görsel {{ $idx + 1 }}"
                                    width="1200"
                                    height="1200"
                                    @if($idx === 0) fetchpriority="high" @else loading="lazy" @endif
                                    decoding="async"
                                    @click="lightboxOpen = true; activeImageIndex = {{ $idx }}; zoomScale = 1"
                                    class="w-full h-full object-contain cursor-zoom-in transition-transform duration-200"
                                >
                            </div>
                        @endforeach
                    </div>

                    {{-- Fotoğrafı Büyüt Butonu --}}
                    <button
                        type="button"
                        @click.stop="lightboxOpen = true; zoomScale = 1"
                        class="absolute bottom-4 right-4 z-20 px-3 py-1.5 rounded-xl bg-black/60 hover:bg-black/80 text-white backdrop-blur-md text-xs font-semibold flex items-center gap-1.5 shadow-md transition hover:scale-105 active:scale-95 cursor-pointer"
                        title="Fotoğrafı Tam Ekran Büyüt"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607zM10.5 7.5v6m3-3h-6"/></svg>
                        <span>Büyüt</span>
                    </button>

@satisacik
                    {{-- Rozetler --}}
                    <div class="absolute top-4 left-4 flex flex-col gap-2 z-10 pointer-events-none">
                        @if($product->hasDiscount())
                            <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold bg-rose-brand-600 text-white shadow-sm">
                                %{{ $product->discount_percent }} İndirim
                            </span>
                        @endif

                        @if($product->badge)
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-brand-900 text-white shadow-xs">
                                {{ $product->badge }}
                            </span>
                        @endif
                    </div>

                    <div class="absolute top-4 right-4 z-10 pointer-events-none">
                        <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-white/95 text-brand-900 shadow-xs border border-line inline-flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-leaf-500 animate-pulse"></span>
                            Aksaray Aynı Gün Teslimat
                        </span>
                    </div>
@else
                    @if($product->badge && \App\Support\Katalog::notr($product->badge))
                        <div class="absolute top-4 left-4 flex flex-col gap-2 z-10 pointer-events-none">
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-brand-900 text-white shadow-xs">
                                {{ $product->badge }}
                            </span>
                        </div>
                    @endif
@endsatisacik

                    {{-- Sağa / Sola Kaydırma Butonları (Sadece birden fazla fotoğraf varsa) --}}
                    {{-- Sol Ok --}}
                    <button
                        type="button"
                        x-show="gallery.length > 1"
                        @click.stop="prevImage()"
                        class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-ink shadow-md border border-line flex items-center justify-center transition hover:scale-105 active:scale-95 cursor-pointer z-20 backdrop-blur-sm"
                        title="Önceki Fotoğraf"
                        aria-label="Önceki Fotoğraf"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg>
                    </button>

                    {{-- Sağ Ok --}}
                    <button
                        type="button"
                        x-show="gallery.length > 1"
                        @click.stop="nextImage()"
                        class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-ink shadow-md border border-line flex items-center justify-center transition hover:scale-105 active:scale-95 cursor-pointer z-20 backdrop-blur-sm"
                        title="Sonraki Fotoğraf"
                        aria-label="Sonraki Fotoğraf"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
                    </button>

                    {{-- Sayfa Gösterge Noktaları --}}
                    @if(count($galleryImages) > 1)
                        <div class="absolute bottom-3 inset-x-0 flex items-center justify-center gap-1.5 z-20 pointer-events-auto">
                            @foreach($galleryImages as $idx => $img)
                                <button
                                    type="button"
                                    @click.stop="activeImageIndex = {{ $idx }}"
                                    :class="activeImageIndex === {{ $idx }} ? 'w-6 bg-brand-600' : 'w-2 bg-white/80 hover:bg-white'"
                                    class="h-2 rounded-full transition-all duration-200 shadow-xs cursor-pointer"
                                    aria-label="Fotoğraf {{ $idx + 1 }}"
                                ></button>
                            @endforeach
                        </div>

                        <span class="absolute bottom-3 left-4 z-20 px-2 py-0.5 rounded-md bg-black/50 text-white backdrop-blur-md text-[11px] font-medium" x-text="(activeImageIndex + 1) + ' / ' + gallery.length"></span>
                    @endif
                </div>

                {{-- Küçük Resimler (Thumbnails) --}}
                @if(count($galleryImages) > 1)
                    <div class="flex items-center gap-3 overflow-x-auto pb-2 [&::-webkit-scrollbar]:hidden" style="scrollbar-width: none;">
                        @foreach($galleryImages as $idx => $img)
                            <button
                                type="button"
                                @click="activeImageIndex = {{ $idx }}"
                                :class="activeImageIndex === {{ $idx }} ? 'ring-2 ring-brand-600 border-transparent scale-102' : 'border-line hover:border-brand-600/50 opacity-80 hover:opacity-100'"
                                class="w-18 h-18 rounded-xl bg-white border overflow-hidden shrink-0 transition cursor-pointer p-1"
                            >
                                <img src="{{ $img['thumb'] }}" alt="{{ $product->name }} Görsel {{ $idx + 1 }}" class="w-full h-full object-contain">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Sağ: Ürün Bilgisi, Varyantlar & Sipariş Aksiyonları --}}
            <div class="lg:col-span-6 space-y-6">
                <div class="space-y-2">
                    <a href="{{ route('catalog.category', $product->category->slug) }}" class="text-xs font-bold uppercase tracking-wider text-muted hover:text-brand-600 transition">
                        {{ $product->category->name }}
                    </a>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-brand-900 tracking-tight leading-tight">
                        {{ $product->name }}
                    </h1>

                    @if($product->summary)
                        <p class="text-sm text-ink/75 leading-relaxed pt-1">
                            {{ $product->summary }}
                        </p>
                    @endif
                </div>

@satisacik
                {{-- Fiyat Bölümü --}}
                <div class="p-4 rounded-2xl bg-surface border border-line flex items-baseline gap-3">
                    <div class="space-y-0.5">
                        <p class="text-xs text-muted font-medium">Toplam Tutar</p>
                        <div class="flex items-baseline gap-3">
                            <span class="text-3xl font-extrabold text-brand-900" x-text="new Intl.NumberFormat('tr-TR', { minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(currentTotal) + ' ₺'">
                                {{ number_format($product->effective_price, 0, ',', '.') }} ₺
                            </span>

                            @if($product->hasDiscount())
                                <span class="text-sm text-muted line-through font-medium">
                                    {{ number_format($product->base_price, 0, ',', '.') }} ₺
                                </span>
                            @endif
                        </div>
                    </div>

                    @if($product->hasDiscount())
                        <span class="ml-auto px-2.5 py-1 rounded-md text-xs font-bold bg-rose-brand-50 text-rose-brand-600 border border-rose-brand-100">
                            Fırsat Fiyatı
                        </span>
                    @endif
                </div>

                {{-- Varyant Seçimi (Varsa) --}}
                @if($product->variants->count() > 0)
                    <div class="space-y-3">
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink">Boyut / Aranjman Seçeneği:</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @foreach($product->variants as $vIdx => $variant)
                                <label
                                    @click="selectedVariantId = {{ $variant->id }}; selectedPriceDiff = {{ (float) $variant->price_difference }}; selectedVariantName = '{{ addslashes($variant->name) }}'"
                                    :class="selectedVariantName === '{{ addslashes($variant->name) }}' ? 'border-brand-600 bg-brand-50/50 text-brand-900' : 'border-line bg-white hover:border-brand-600/40 text-ink'"
                                    class="p-3 rounded-xl border flex items-center justify-between cursor-pointer transition text-xs font-semibold"
                                >
                                    <div class="flex items-center gap-2">
                                        <input
                                            type="radio"
                                            name="selected_variant_radio"
                                            value="{{ $variant->id }}"
                                            {{ $vIdx === 0 ? 'checked' : '' }}
                                            class="text-brand-600 focus:ring-brand-600"
                                        >
                                        <span>{{ $variant->name }}</span>
                                    </div>
                                    <span class="font-bold text-muted">
                                        @if($variant->price_difference > 0)
                                            +{{ number_format($variant->price_difference, 0, ',', '.') }} ₺
                                        @else
                                            Standart
                                        @endif
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Sipariş & Sepet Aksiyonları --}}
                <div class="space-y-3 pt-2">
                    {{-- Online Sepete Ekleme Formu --}}
                    <form method="POST" action="{{ route('cart.store') }}" class="space-y-3">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="variant_id" :value="selectedVariantId">

                        <div class="flex items-center gap-2.5">
                            <div class="w-32 flex items-center border border-line rounded-2xl bg-surface h-13 overflow-hidden shrink-0">
                                <button type="button" @click="quantity = Math.max(1, quantity - 1)" class="w-10 h-full flex items-center justify-center text-ink hover:bg-white font-bold text-lg cursor-pointer">−</button>
                                <input type="number" name="quantity" x-model.number="quantity" min="1" max="99" class="w-12 text-center text-sm font-extrabold border-0 bg-transparent focus:ring-0 p-0 text-ink">
                                <button type="button" @click="quantity = Math.min(99, quantity + 1)" class="w-10 h-full flex items-center justify-center text-ink hover:bg-white font-bold text-lg cursor-pointer">+</button>
                            </div>

                            <button
                                type="submit"
                                class="flex-1 h-13 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 cursor-pointer"
                            >
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25c-.669 0-1.189-.578-1.119-1.243l1.263-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/></svg>
                                <span>Sepete Ekle</span>
                            </button>
                        </div>
                    </form>

                    {{-- WhatsApp ile Hızlı Sipariş Alternatifi --}}
                    <a
                        :href="whatsappUrl"
                        target="_blank"
                        rel="noopener"
                        class="w-full h-12 rounded-2xl bg-white hover:bg-leaf-500/10 text-brand-900 border border-leaf-500/50 font-bold text-xs shadow-2xs transition flex items-center justify-center gap-2"
                    >
                        <svg class="w-4.5 h-4.5 text-leaf-500" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        <span>WhatsApp ile Hızlı Sipariş Ver</span>
                    </a>

                    <div class="text-center">
                        <p class="text-[11px] text-muted">
                            Özel kart notu ve Aksaray teslimat saati seçimi sepet aşamasında belirlenir.
                        </p>
                    </div>
                </div>

                {{-- Güven & Teslimat Bilgilendirme Kutusu --}}
                <div class="rounded-2xl border border-line bg-surface p-4 space-y-3 text-xs">
                    <div class="flex items-start gap-2.5">
                        <div class="w-5 h-5 rounded-full bg-brand-50 text-brand-700 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        </div>
                        <div>
                            <strong class="text-ink font-semibold">Aksaray İçi Aynı Gün Teslimat:</strong>
                            <span class="text-muted">Merkez, TOKİ, OSB ve tüm ilçelere özenle ulaştırılır.</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-2.5">
                        <div class="w-5 h-5 rounded-full bg-brand-50 text-brand-700 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        </div>
                        <div>
                            <strong class="text-ink font-semibold">Canlı Çiçek Fotoğrafı:</strong>
                            <span class="text-muted">Kuryeye verilmeden önce çiçeğinizin bitmiş hali WhatsApp ile tarafınıza iletilir.</span>
                        </div>
                    </div>
                </div>
@else
                @if($product->variants->count() > 0)
                    <div class="space-y-2.5">
                        <p class="text-xs font-bold uppercase tracking-wider text-ink">Boyut / Aranjman Seçenekleri:</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($product->variants as $variant)
                                <span class="px-3 py-1.5 rounded-xl border border-line bg-surface text-xs font-semibold text-ink">
                                    {{ $variant->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <x-katalog-bilgi :urun="$product->name" />
@endsatisacik

                {{-- Ustadan Çiçek Bakım Tavsiyesi --}}
                @if($product->care_tips)
                    <div class="rounded-2xl border border-leaf-500/30 bg-leaf-500/5 p-4 space-y-1.5">
                        <div class="flex items-center gap-2 text-xs font-bold text-brand-900">
                            <svg class="w-4 h-4 text-leaf-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 0 1-9-9c0-4.97 4.03-9 9-9 4.14 0 7.63 2.8 8.65 6.64.12.44-.21.86-.67.86h-2.1c-.48 0-.89.34-.98.81A5.002 5.002 0 0 1 12 19v2z"/></svg>
                            <span>Ustanın Bakım Tavsiyesi</span>
                        </div>
                        <p class="text-xs text-ink/80 leading-relaxed">
                            {{ $product->care_tips }}
                        </p>
                    </div>
                @endif

                {{-- Detaylı Açıklama --}}
                @if($product->description)
                    <div class="pt-4 border-t border-line space-y-2">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-muted">Çiçek Detayları &amp; Hikayesi</h2>
                        <div class="text-xs sm:text-sm text-ink/75 leading-relaxed whitespace-pre-line">
                            {{ \App\Support\Katalog::icerik((string) $product->description) }}
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Benzer / İlginizi Çekebilecek Çiçekler --}}
        @if($relatedProducts->count() > 0)
            <div class="pt-16 mt-16 border-t border-line">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg sm:text-xl font-extrabold text-brand-900">Benzer Çiçek &amp; Aranjmanlar</h2>
                        <p class="text-xs sm:text-sm text-muted">Aynı kategorideki diğer popüler seçenekler</p>
                    </div>
                    <span class="text-xs text-brand-600 font-semibold sm:hidden flex items-center gap-1">
                        Kaydırın &rarr;
                    </span>
                </div>

                <div class="flex overflow-x-auto pb-4 pt-1 -mx-4 px-4 sm:mx-0 sm:px-0 sm:grid sm:grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 snap-x snap-mandatory scroll-smooth [&::-webkit-scrollbar]:hidden" style="scrollbar-width: none;">
                    @foreach($relatedProducts as $related)
                        <div class="min-w-[65vw] sm:min-w-0 snap-start shrink-0 sm:shrink">
                            <x-product-card :product="$related" />
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- FOTOĞRAF BÜYÜTME / LIGHTBOX MODAL --}}
        <div
            x-show="lightboxOpen"
            x-cloak
            @keydown.escape.window="lightboxOpen = false"
            @keydown.right.window="if(lightboxOpen) nextImage()"
            @keydown.left.window="if(lightboxOpen) prevImage()"
            @touchstart.passive="handleTouchStart($event)"
            @touchend.passive="handleTouchEnd($event)"
            class="fixed inset-0 z-50 bg-black/95 backdrop-blur-md flex flex-col justify-between p-4 sm:p-6 select-none touch-pan-y"
            style="display: none;"
        >
            {{-- Üst Kontrol Çubuğu --}}
            <div class="flex items-center justify-between text-white z-10">
                <div class="flex items-center gap-3">
                    <span class="text-xs font-mono bg-white/20 px-3 py-1 rounded-full" x-text="(activeImageIndex + 1) + ' / ' + gallery.length"></span>
                    <span class="text-xs text-white/70 hidden sm:inline">{{ $product->name }}</span>
                </div>

                <div class="flex items-center gap-2">
                    {{-- Zoom Toggle Butonu --}}
                    <button
                        type="button"
                        @click="toggleZoom()"
                        class="px-3 py-1.5 rounded-xl bg-white/20 hover:bg-white/30 text-white text-xs font-semibold flex items-center gap-1.5 transition cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607zM10.5 7.5v6m3-3h-6"/></svg>
                        <span x-text="zoomScale === 1 ? 'Yakınlaştır (2x)' : 'Uzaklaştır (1x)'"></span>
                    </button>

                    {{-- Kapat Butonu --}}
                    <button
                        type="button"
                        @click="lightboxOpen = false"
                        class="w-9 h-9 rounded-xl bg-white/20 hover:bg-white/30 text-white flex items-center justify-center transition cursor-pointer"
                        title="Kapat (Esc)"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            {{-- Ana Görsel Alanı & Navigasyon --}}
            <div class="relative flex-1 flex items-center justify-center overflow-auto my-4" @click.self="lightboxOpen = false">
                {{-- Sol Ok --}}
                <button
                    type="button"
                    x-show="gallery.length > 1"
                    @click.stop="prevImage()"
                    class="absolute left-2 sm:left-4 z-20 w-12 h-12 rounded-full bg-white/20 hover:bg-white/40 text-white flex items-center justify-center transition hover:scale-105 active:scale-95 cursor-pointer backdrop-blur-sm"
                    aria-label="Önceki Fotoğraf"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg>
                </button>

                <img
                    :src="gallery[activeImageIndex].original || gallery[activeImageIndex].detail"
                    alt="{{ $product->name }}"
                    class="max-h-[85vh] max-w-full object-contain rounded-xl transition-transform duration-200"
                    :class="zoomScale > 1 ? 'scale-150 cursor-zoom-out' : 'cursor-zoom-in'"
                    @click="toggleZoom()"
                >

                {{-- Sağ Ok --}}
                <button
                    type="button"
                    x-show="gallery.length > 1"
                    @click.stop="nextImage()"
                    class="absolute right-2 sm:right-4 z-20 w-12 h-12 rounded-full bg-white/20 hover:bg-white/40 text-white flex items-center justify-center transition hover:scale-105 active:scale-95 cursor-pointer backdrop-blur-sm"
                    aria-label="Sonraki Fotoğraf"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
                </button>
            </div>

            {{-- Alt Küçük Resimler (Thumbnails) --}}
            <div class="flex items-center justify-center gap-2 overflow-x-auto py-2 z-10 [&::-webkit-scrollbar]:hidden" style="scrollbar-width: none;" x-show="gallery.length > 1">
                <template x-for="(img, idx) in gallery" :key="idx">
                    <button
                        type="button"
                        @click="activeImageIndex = idx; zoomScale = 1"
                        :class="activeImageIndex === idx ? 'ring-2 ring-white scale-105' : 'opacity-60 hover:opacity-100'"
                        class="w-14 h-14 rounded-lg overflow-hidden bg-white/10 transition shrink-0 cursor-pointer"
                    >
                        <img :src="img.thumb" class="w-full h-full object-cover">
                    </button>
                </template>
            </div>
        </div>
    </div>
@endsection
