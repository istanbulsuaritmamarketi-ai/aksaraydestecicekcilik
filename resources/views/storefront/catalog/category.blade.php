@extends('layouts.storefront')

@section('title', $category->name . ' Modelleri & Fiyatları — ' . ($siteSettings['site_name'] ?? 'Deste Çiçekçilik'))
@section('meta_description', $category->description ?? ($category->name . ' modelleri, taze aranjmanlar ve Aksaray içi aynı gün teslimat seçenekleri.'))

@push('schema')
    @php
        $catSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $category->name,
            'description' => $category->description ?? ($category->name . ' modelleri ve fiyatları'),
            'url' => route('catalog.category', $category->slug),
        ];
        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Ana Sayfa', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $category->name, 'item' => route('catalog.category', $category->slug)],
            ],
        ];
    @endphp
    <x-schema-json :data="$catSchema" />
    <x-schema-json :data="$breadcrumbSchema" />
@endpush

@section('content')
    <div class="bg-surface border-b border-line py-8 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Ekmek Kırıntısı (Breadcrumbs) --}}
            <nav class="flex items-center gap-2 text-xs text-muted mb-3">
                <a href="{{ route('home') }}" class="hover:text-ink transition">Ana Sayfa</a>
                <span>/</span>
                <span class="text-ink font-semibold">{{ $category->name }}</span>
            </nav>

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="space-y-1.5 max-w-2xl">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-brand-900 tracking-tight">{{ $category->name }}</h1>
                    @if($category->description)
                        <p class="text-xs sm:text-sm text-ink/70 leading-relaxed">{{ $category->description }}</p>
                    @endif
                </div>
                <div class="text-xs text-muted font-medium shrink-0">
                    Toplam <strong class="text-ink font-bold">{{ $products->total() }}</strong> ürün listeleniyor
                </div>
            </div>

            {{-- Diğer Kategorilere Hızlı Geçiş Hapları --}}
            <div class="flex items-center gap-2 pt-6 overflow-x-auto">
                @foreach($categories as $cat)
                    <a
                        href="{{ route('catalog.category', $cat->slug) }}"
                        class="px-3.5 py-1.5 rounded-full text-xs font-semibold shrink-0 transition {{ $cat->id === $category->id ? 'bg-brand-600 text-white shadow-xs' : 'bg-white border border-line text-ink hover:border-brand-600/40' }}"
                    >
                        {{ $cat->name }} <span class="opacity-60 text-[10px]">({{ $cat->products_count }})</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        {{-- Sıralama Çubuğu --}}
        <div class="flex items-center justify-between pb-6 mb-6 border-b border-line gap-4">
@satisacik
            <p class="text-xs font-semibold text-muted">Aksaray İçi Aynı Gün Kapıda</p>
@else
            <p class="text-xs font-semibold text-muted">{{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }} Koleksiyonu</p>
@endsatisacik

            <form method="GET" action="{{ route('catalog.category', $category->slug) }}" class="flex items-center gap-2">
                <label for="sirala" class="text-xs font-semibold text-muted hidden sm:inline">Sırala:</label>
                <select
                    id="sirala"
                    name="sirala"
                    onchange="this.form.submit()"
                    class="h-9 pl-3 pr-9 rounded-lg border border-line bg-white text-xs font-semibold text-ink focus:border-brand-600 focus:ring-brand-600"
                >
                    <option value="varsayilan" {{ ($sort ?? '') === 'varsayilan' ? 'selected' : '' }}>Önerilen Sıralama</option>
@satisacik
                    <option value="fiyat_artan" {{ ($sort ?? '') === 'fiyat_artan' ? 'selected' : '' }}>Fiyata Göre Artan</option>
                    <option value="fiyat_azalan" {{ ($sort ?? '') === 'fiyat_azalan' ? 'selected' : '' }}>Fiyata Göre Azalan</option>
                    <option value="indirimli" {{ ($sort ?? '') === 'indirimli' ? 'selected' : '' }}>Kampanyalı &amp; İndirimli</option>
@endsatisacik
                    <option value="en_yeniler" {{ ($sort ?? '') === 'en_yeniler' ? 'selected' : '' }}>En Yeniler</option>
                </select>
            </form>
        </div>

        {{-- Ürün Grid'i --}}
        @if($products->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                @foreach($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            @if($products->hasPages())
                <div class="pt-10">
                    {{ $products->links() }}
                </div>
            @endif
        @else
            <div class="p-12 text-center rounded-2xl border border-line bg-surface max-w-md mx-auto space-y-3">
                <div class="w-12 h-12 mx-auto rounded-full bg-brand-50 text-brand-600 flex items-center justify-center">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                </div>
                <h3 class="font-bold text-ink">Bu kategoride henüz çiçek bulunmuyor</h3>
@satisacik
                <p class="text-xs text-muted leading-relaxed">
                    Yakında yeni aranjmanlar eklenecektir veya WhatsApp hattımızdan ustamıza özel tasarım siparişi verebilirsiniz.
                </p>
                <a
                    href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412')) }}?text={{ urlencode('Merhaba, ' . $category->name . ' için özel bir çiçek siparişi vermek istiyorum.') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-leaf-500 text-white text-xs font-bold"
                >
                    <span>Özel Tasarım İste</span>
                </a>
@else
                <p class="text-xs text-muted leading-relaxed">
                    Bu kategorideki ürünlerimiz güncellenmektedir. Bilgi almak için bize ulaşabilirsiniz.
                </p>
                <a
                    href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412')) }}?text={{ urlencode('Merhaba, ürünleriniz hakkında bilgi almak istiyorum.') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-leaf-500 text-white text-xs font-bold"
                >
                    <span>WhatsApp Bilgi Hattı</span>
                </a>
@endsatisacik
            </div>
        @endif
    </div>
@endsection
