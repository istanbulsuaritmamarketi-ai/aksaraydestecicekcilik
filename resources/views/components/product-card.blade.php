@props(['product'])

<div class="group bg-white rounded-2xl border border-line hover:border-brand-600/40 hover:shadow-lg transition-all duration-200 overflow-hidden flex flex-col h-full">
    {{-- Ürün Fotoğrafı & Rozetler --}}
    <a href="{{ route('catalog.product', $product->slug) }}" class="relative block aspect-[10/11] bg-white overflow-hidden">
        <img
            src="{{ $product->vitrin_gorseli }}"
            alt="{{ $product->name }}"
            loading="lazy"
            decoding="async"
            width="600"
            height="660"
            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
        >

@satisacik
        {{-- Rozet Alanı (Sol Üst) --}}
        <div class="absolute top-2.5 left-2.5 flex flex-col gap-1.5 z-10">
            @if($product->hasDiscount())
                <span class="px-2 py-1 rounded-md text-[11px] font-extrabold bg-rose-brand-600 text-white shadow-sm">
                    %{{ $product->discount_percent }} İndirim
                </span>
            @endif

            @if($product->badge)
                <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-brand-900/90 text-white backdrop-blur-xs">
                    {{ $product->badge }}
                </span>
            @elseif($product->is_featured)
                <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-amber-500 text-white">
                    Öne Çıkan
                </span>
            @endif
        </div>

        {{-- Aynı Gün Teslimat Rozeti (Sağ Alt / Mobilde Asla Çakışmaz) --}}
        <div class="absolute bottom-2.5 right-2.5 z-10 pointer-events-none">
            <span class="px-2 py-0.5 sm:py-1 rounded-md text-[10px] font-semibold bg-white/95 text-brand-900 shadow-xs border border-line/50 inline-flex items-center gap-1 backdrop-blur-xs">
                <span class="w-1.5 h-1.5 rounded-full bg-leaf-500 animate-pulse"></span>
                <span>Aksaray Aynı Gün</span>
            </span>
        </div>
@else
        <div class="absolute top-2.5 left-2.5 flex flex-col gap-1.5 z-10">
            @if($product->badge && \App\Support\Katalog::notr($product->badge))
                <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-brand-900/90 text-white backdrop-blur-xs">
                    {{ $product->badge }}
                </span>
            @elseif($product->is_featured)
                <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-amber-500 text-white">
                    Öne Çıkan
                </span>
            @endif
        </div>
@endsatisacik
    </a>

    {{-- Ürün Bilgisi --}}
    <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between">
        <div class="space-y-1.5">
            <a href="{{ route('catalog.category', $product->category->slug) }}" class="text-[11px] font-semibold uppercase tracking-wider text-muted hover:text-brand-600 transition">
                {{ $product->category->name }}
            </a>

            <h3 class="font-bold text-sm sm:text-base text-ink group-hover:text-brand-700 transition line-clamp-2 leading-snug">
                <a href="{{ route('catalog.product', $product->slug) }}">
                    {{ $product->name }}
                </a>
            </h3>

            @if($product->summary)
                <p class="text-xs text-muted line-clamp-1 leading-relaxed">
                    {{ $product->summary }}
                </p>
            @endif
        </div>

@satisacik
        {{-- Fiyat & Aksiyon --}}
        <div class="pt-4 mt-3 border-t border-line/70 flex items-center justify-between gap-2">
            <div class="space-y-0.5">
                @if($product->hasDiscount())
                    <div class="text-[11px] text-muted line-through">
                        {{ number_format($product->base_price, 0, ',', '.') }} ₺
                    </div>
                    <div class="text-base sm:text-lg font-extrabold text-rose-brand-600">
                        {{ number_format($product->campaign_price, 0, ',', '.') }} <span class="text-xs font-semibold">₺</span>
                    </div>
                @else
                    <div class="text-xs text-muted">
                        Satış Fiyatı
                    </div>
                    <div class="text-base sm:text-lg font-extrabold text-brand-900">
                        {{ number_format($product->base_price, 0, ',', '.') }} <span class="text-xs font-semibold">₺</span>
                    </div>
                @endif
            </div>

            <a
                href="{{ route('catalog.product', $product->slug) }}"
                class="h-9 px-3.5 rounded-lg bg-brand-50 hover:bg-brand-600 text-brand-700 hover:text-white text-xs font-bold transition inline-flex items-center gap-1.5 shrink-0"
            >
                <span>İncele</span>
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
            </a>
        </div>
@else
        <div class="pt-4 mt-3 border-t border-line/70">
            <a
                href="{{ route('catalog.product', $product->slug) }}"
                class="w-full h-9 px-3.5 rounded-lg bg-brand-50 hover:bg-brand-600 text-brand-700 hover:text-white text-xs font-bold transition inline-flex items-center justify-center gap-1.5"
            >
                <span>İncele</span>
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
            </a>
        </div>
@endsatisacik
    </div>
</div>
