@extends('layouts.storefront')

@section('title', 'Arama: ' . ($searchTerm ?: 'Tüm Çiçekler') . ' — ' . ($siteSettings['site_name'] ?? 'Deste Çiçekçilik'))

@section('content')
    <div class="bg-surface border-b border-line py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-muted mb-3">
                <a href="{{ route('home') }}" class="hover:text-ink transition">Ana Sayfa</a>
                <span>/</span>
                <span class="text-ink font-semibold">Arama</span>
            </nav>

            <div class="max-w-2xl space-y-4">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-brand-900 tracking-tight">
                    @if($searchTerm)
                        "{{ $searchTerm }}" İçin Arama Sonuçları
                    @else
                        Çiçek Arama
                    @endif
                </h1>

                <form action="{{ route('catalog.search') }}" method="GET" class="flex gap-2">
                    <input
                        type="search"
                        name="q"
                        value="{{ $searchTerm }}"
                        placeholder="Örn: 101 Gül, Orkide, Saksı..."
                        class="flex-1 h-11 px-4 rounded-xl border border-line bg-white text-sm text-ink focus:border-brand-600 focus:ring-brand-600"
                    >
                    <button type="submit" class="px-5 h-11 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition">
                        Tekrar Ara
                    </button>
                </form>

                <p class="text-xs text-muted">
                    Toplam <strong>{{ $products->total() }}</strong> çiçek bulundu
                </p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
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
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                </div>
                <h3 class="font-bold text-ink">Aradığınız kriterde çiçek bulunamadı</h3>
@satisacik
                <p class="text-xs text-muted leading-relaxed">
                    Farklı bir kelimeyle arayabilir veya aradığınız özel tasarım çiçeği WhatsApp hattımızdan ustamıza sorabilirsiniz.
                </p>
                <a
                    href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412')) }}?text={{ urlencode('Merhaba, sitenizde aradığım ' . $searchTerm . ' çiçeğini bulamadım. Bilgi alabilir miyim?') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-leaf-500 text-white text-xs font-bold"
                >
                    <span>Ustaya Danış</span>
                </a>
@else
                <p class="text-xs text-muted leading-relaxed">
                    Farklı bir kelimeyle tekrar arayabilir veya ürünler hakkında bilgi almak için bize ulaşabilirsiniz.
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
