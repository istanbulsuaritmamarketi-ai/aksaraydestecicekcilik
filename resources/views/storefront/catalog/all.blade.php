@extends('layouts.storefront')

@section('title', ($searchTerm !== '' ? 'Arama: ' . $searchTerm : ($selectedCategory ? $selectedCategory->name . ' Çeşitleri' : 'Tüm Ürünler & Çiçek Fiyatları')) . ' — ' . ($siteSettings['site_name'] ?? 'Deste Çiçekçilik'))
@section('meta_description', 'Deste Çiçekçilik Aksaray tüm çiçek buketleri, orkideler, aranjmanlar ve canlı çiçek fiyatları. Arayın, filtreleyin, aynı gün kapınıza gelsin.')
@if($searchTerm !== '' || !empty($isSearchPage))
    @section('robots', 'noindex, follow')
@endif

@push('schema')
    @php
        $allSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => 'Tüm Çiçek & Aranjmanlar',
            'url' => route('catalog.all'),
        ];
        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Ana Sayfa', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tüm Ürünler', 'item' => route('catalog.all')],
            ],
        ];
    @endphp
    <x-schema-json :data="$allSchema" />
    <x-schema-json :data="$breadcrumbSchema" />
@endpush

@section('content')
    <div class="bg-surface border-b border-line py-8 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Ekmek Kırıntısı --}}
            <nav class="flex items-center gap-2 text-xs text-muted mb-3">
                <a href="{{ route('home') }}" class="hover:text-ink transition">Ana Sayfa</a>
                <span>/</span>
                <span class="text-ink font-semibold">Tüm Ürünler</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5">
                <div class="space-y-1.5 max-w-2xl">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-brand-900 tracking-tight">
                        @if($searchTerm !== '')
                            “{{ $searchTerm }}” İçin Çiçekler
                        @elseif($selectedCategory)
                            {{ $selectedCategory->name }}
                        @else
                            Tüm Çiçek &amp; Aranjmanlar
                        @endif
                    </h1>
                    <p class="text-xs sm:text-sm text-ink/70 leading-relaxed">
                        Tüm koleksiyonumuzda çiçek adına, türüne veya kategorisine göre arama yapabilirsiniz.
                    </p>
                </div>

                {{-- Sayfa İçi Çiçek Arama Kutusu --}}
                <form action="{{ route('catalog.all') }}" method="GET" class="w-full lg:w-96 shrink-0">
                    @if($selectedCategory)
                        <input type="hidden" name="kategori" value="{{ $selectedCategory->slug }}">
                    @endif
                    @if($sort !== 'varsayilan')
                        <input type="hidden" name="sirala" value="{{ $sort }}">
                    @endif
                    <div class="relative flex items-center">
                        <input
                            type="search"
                            name="q"
                            value="{{ $searchTerm }}"
                            placeholder="Çiçek, buket, orkide, gül ara..."
                            class="w-full h-11 pl-4 pr-24 rounded-xl bg-white border border-line text-sm text-ink placeholder:text-muted/70 focus:outline-none focus:border-brand-600 shadow-xs"
                        >
                        <button
                            type="submit"
                            class="absolute right-1.5 h-8 px-3.5 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold inline-flex items-center gap-1 transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                            <span>Ara</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Kategori Filtre Hapları --}}
            <div class="flex items-center gap-2 pt-6 overflow-x-auto">
                <a
                    href="{{ route('catalog.all', array_filter(['q' => $searchTerm ?: null, 'sirala' => $sort !== 'varsayilan' ? $sort : null])) }}"
                    class="px-3.5 py-1.5 rounded-full text-xs font-semibold shrink-0 transition {{ ! $selectedCategory ? 'bg-brand-600 text-white shadow-xs' : 'bg-white border border-line text-ink hover:border-brand-600/40' }}"
                >
                    Tümü
                </a>
                @foreach($categories as $cat)
                    @if($cat->products_count > 0)
                        <a
                            href="{{ route('catalog.all', array_filter(['kategori' => $cat->slug, 'q' => $searchTerm ?: null, 'sirala' => $sort !== 'varsayilan' ? $sort : null])) }}"
                            class="px-3.5 py-1.5 rounded-full text-xs font-semibold shrink-0 transition {{ $selectedCategory && $selectedCategory->id === $cat->id ? 'bg-brand-600 text-white shadow-xs' : 'bg-white border border-line text-ink hover:border-brand-600/40' }}"
                        >
                            {{ $cat->name }} <span class="opacity-60 text-[10px]">({{ $cat->products_count }})</span>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        {{-- Sonuç Sayısı & Sıralama Çubuğu --}}
        <div class="flex flex-wrap items-center justify-between pb-6 mb-6 border-b border-line gap-4">
            <div class="flex items-center gap-3 text-xs text-muted font-medium">
                <span>Toplam <strong class="text-ink font-bold">{{ $products->total() }}</strong> ürün listeleniyor</span>
                @if($searchTerm !== '' || $selectedCategory || $sort !== 'varsayilan')
                    <a href="{{ route('catalog.all') }}" class="text-rose-brand-600 hover:underline font-semibold">
                        Filtreleri Temizle
                    </a>
                @endif
            </div>

            <form method="GET" action="{{ route('catalog.all') }}" class="flex items-center gap-2">
                @if($searchTerm !== '')
                    <input type="hidden" name="q" value="{{ $searchTerm }}">
                @endif
                @if($selectedCategory)
                    <input type="hidden" name="kategori" value="{{ $selectedCategory->slug }}">
                @endif
                <label for="sirala" class="text-xs font-semibold text-muted">Sırala:</label>
                <select
                    id="sirala"
                    name="sirala"
                    onchange="this.form.submit()"
                    class="h-9 pl-3 pr-9 rounded-lg border border-line bg-white text-xs font-semibold text-ink focus:outline-none focus:border-brand-600 cursor-pointer"
                >
                    <option value="varsayilan" @selected($sort === 'varsayilan')>Önerilen Sıralama</option>
@satisacik
                    <option value="fiyat_artan" @selected($sort === 'fiyat_artan')>Fiyata Göre Artan</option>
                    <option value="fiyat_azalan" @selected($sort === 'fiyat_azalan')>Fiyata Göre Azalan</option>
                    <option value="indirimli" @selected($sort === 'indirimli')>Kampanyalı Ürünler</option>
@endsatisacik
                    <option value="en_yeniler" @selected($sort === 'en_yeniler')>En Yeniler</option>
                </select>
            </form>
        </div>

        @if($products->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                @foreach($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            @if($products->hasPages())
                <div class="mt-10">
                    {{ $products->links() }}
                </div>
            @endif
        @else
            <div class="bg-surface rounded-2xl border border-line p-10 text-center space-y-4 max-w-lg mx-auto">
                <div class="w-12 h-12 mx-auto rounded-full bg-brand-50 flex items-center justify-center text-brand-600">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                </div>
                <p class="font-bold text-brand-900">Aradığınız kriterlere uygun ürün bulunamadı</p>
                <p class="text-xs text-muted leading-relaxed">
                    Farklı bir çiçek adı veya kelime ile tekrar arayabilir ya da tüm ürünleri listeleyebilirsiniz.
                </p>
                <a href="{{ route('catalog.all') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition">
                    <span>Tüm Ürünleri Göster</span>
                </a>
            </div>
        @endif
    </div>
@endsection
