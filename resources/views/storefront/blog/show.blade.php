@extends('layouts.storefront')

@section('title', ($post->meta_title ?: $post->title) . ' — ' . ($siteSettings['site_name'] ?? 'Deste Çiçekçilik'))
@section('meta_description', $post->meta_description ?: $post->summary)
@section('og_type', 'article')
@if($post->image_url)
    @section('og_image', asset($post->image_url))
@endif

@push('schema')
    @php
        $articleSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $post->title,
            'description' => $post->meta_description ?: $post->summary,
            'image' => $post->image_url ? [asset($post->image_url)] : [asset('images/logo.png')],
            'datePublished' => optional($post->published_at ?? $post->created_at)->toIso8601String(),
            'dateModified' => optional($post->updated_at ?? $post->created_at)->toIso8601String(),
            'author' => [
                '@type' => 'Organization',
                'name' => $siteSettings['site_name'] ?? 'Deste Çiçekçilik',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => $siteSettings['site_name'] ?? 'Deste Çiçekçilik',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('images/logo.png'),
                ],
            ],
        ];
        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Ana Sayfa', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog & Rehber', 'item' => route('blog.index')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title, 'item' => route('blog.show', $post->slug)],
            ],
        ];
    @endphp
    <x-schema-json :data="$articleSchema" />
    <x-schema-json :data="$breadcrumbSchema" />
@endpush

@section('content')
<div class="bg-surface py-8 border-b border-line">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-xs text-muted mb-4 font-medium" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-ink">Ana Sayfa</a>
            <span>/</span>
            <a href="{{ route('blog.index') }}" class="hover:text-ink">Blog &amp; Rehber</a>
            <span>/</span>
            <span class="text-brand-700 font-semibold">{{ $post->category }}</span>
        </nav>

        <span class="inline-block px-3 py-1 rounded-full bg-brand-100 text-brand-800 text-xs font-bold mb-3">
            {{ $post->category }}
        </span>

        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-ink tracking-tight font-display leading-tight">
            {{ $post->title }}
        </h1>

        <div class="mt-4 flex flex-wrap items-center gap-4 text-xs text-muted">
            <span class="inline-flex items-center gap-1.5 font-medium text-ink">
                <svg class="w-4 h-4 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                {{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }}
            </span>
            <span>•</span>
            <span>{{ $post->published_at ? $post->published_at->translatedFormat('d F Y') : '' }}</span>
            <span>•</span>
            <span>{{ $post->read_time }} okuma</span>
            <span>•</span>
            <span>{{ $post->view_count }} görüntülenme</span>
        </div>
    </div>
</div>

<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if($post->image_url)
        <div class="aspect-video w-full rounded-2xl overflow-hidden mb-8 border border-line shadow-xs">
            <img
                src="{{ asset($post->image_url) }}"
                alt="{{ $post->title }}"
                class="w-full h-full object-cover"
            >
        </div>
    @endif

    {{-- Makale Özeti / Lead --}}
    @if($post->summary)
        <div class="p-5 rounded-2xl bg-brand-50/60 border border-brand-100 text-sm sm:text-base font-medium text-brand-900 leading-relaxed mb-8">
            {{ $post->summary }}
        </div>
    @endif

    {{-- Makale Metni --}}
    <div class="prose prose-sm sm:prose-base max-w-none text-ink leading-relaxed">
        {!! \Illuminate\Support\Str::markdown($post->content, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
    </div>

    {{-- Yazar Kartı & Atölye Notu --}}
    <div class="mt-12 p-6 rounded-2xl bg-surface border border-line flex flex-col sm:flex-row items-center sm:items-start gap-4">
        <div class="w-16 h-16 rounded-full bg-brand-600 text-white flex items-center justify-center font-extrabold text-xl shrink-0 shadow-xs">
            {{ mb_strtoupper(mb_substr($siteSettings['site_name'] ?? 'DÇ', 0, 2)) }}
        </div>
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-leaf-500">Atölye Notu</span>
            <h3 class="text-base font-bold text-ink">{{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }}</h3>
@satisacik
            <p class="text-xs text-muted mt-1 leading-relaxed">
                Atölyemizde her gün en taze mezat çiçeklerini sevdikleriniz için özenle hazırlıyoruz. Çiçek bakımı veya özel siparişleriniz hakkında danışmak için doğrudan WhatsApp hattımızdan bize ulaşabilirsiniz.
            </p>
            <div class="mt-3">
                <a
                    href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412')) }}"
                    target="_blank"
                    rel="noopener"
                    class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-600 hover:text-brand-800 transition"
                >
                    <svg class="w-4 h-4 text-leaf-500" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    WhatsApp'tan Danış
                </a>
            </div>
@else
            <p class="text-xs text-muted mt-1 leading-relaxed">
                Atölyemizde her gün en taze mezat çiçeklerini özenle hazırlıyoruz. Çiçek bakımı veya ürünlerimiz hakkında bilgi almak için WhatsApp hattımızdan bize ulaşabilirsiniz.
            </p>
            <div class="mt-3">
                <a
                    href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412')) }}?text={{ urlencode('Merhaba, ürünleriniz hakkında bilgi almak istiyorum.') }}"
                    target="_blank"
                    rel="noopener"
                    class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-600 hover:text-brand-800 transition"
                >
                    <svg class="w-4 h-4 text-leaf-500" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    WhatsApp Bilgi Hattı
                </a>
            </div>
@endsatisacik
        </div>
    </div>

    {{-- İlgili Çiçekler --}}
    @if(isset($featuredProducts) && $featuredProducts->isNotEmpty())
        <div class="mt-14 pt-8 border-t border-line">
@satisacik
            <h3 class="text-lg font-bold text-ink mb-6">Aksaray Aynı Gün Teslimat Çiçeklerimiz</h3>
@else
            <h3 class="text-lg font-bold text-ink mb-6">Öne Çıkan Çiçeklerimiz</h3>
@endsatisacik
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($featuredProducts as $fp)
                    <div class="bg-white rounded-xl border border-line overflow-hidden hover:shadow-xs transition flex flex-col">
                        <a href="{{ route('catalog.product', $fp->slug) }}" class="block aspect-square bg-surface">
                            <img src="{{ $fp->image_url }}" alt="{{ $fp->name }}" class="w-full h-full object-cover">
                        </a>
                        <div class="p-3 flex flex-col flex-1">
                            <h4 class="text-xs font-bold text-ink line-clamp-1">
                                <a href="{{ route('catalog.product', $fp->slug) }}">{{ $fp->name }}</a>
                            </h4>
@satisacik
                            <span class="text-xs font-extrabold text-brand-700 mt-2">
                                {{ number_format($fp->effective_price, 0, ',', '.') }} TL
                            </span>
@else
                            <a href="{{ route('catalog.product', $fp->slug) }}" class="mt-2 inline-flex items-center justify-center h-8 w-full rounded-lg bg-brand-50 hover:bg-brand-600 text-brand-700 hover:text-white text-xs font-bold transition">
                                İncele
                            </a>
@endsatisacik
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- İlgili Yazılar --}}
    @if($relatedPosts->isNotEmpty())
        <div class="mt-12 pt-8 border-t border-line">
            <h3 class="text-lg font-bold text-ink mb-6">İlginizi Çekebilecek Diğer Rehberler</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($relatedPosts as $rp)
                    <div class="p-4 rounded-xl bg-surface border border-line hover:border-brand-500 transition">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-leaf-500">{{ $rp->category }}</span>
                        <h4 class="text-xs sm:text-sm font-bold text-ink mt-1 line-clamp-2">
                            <a href="{{ route('blog.show', $rp->slug) }}" class="hover:text-brand-600 transition">{{ $rp->title }}</a>
                        </h4>
                        <span class="text-[11px] text-muted mt-2 block">{{ $rp->read_time }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</article>

{{-- Schema.org JSON-LD Article --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Article",
  "headline": "{{ $post->title }}",
  "description": "{{ $post->summary }}",
  "image": "{{ $post->image_url ? asset($post->image_url) : asset('images/logo.png') }}",
  "author": {
    "@type": "Organization",
    "name": "{{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }}"
  },
  "publisher": {
    "@type": "Organization",
    "name": "{{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }}",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ asset('images/logo.png') }}"
    }
  },
  "datePublished": "{{ $post->published_at ? $post->published_at->toIso8601String() : now()->toIso8601String() }}"
}
</script>
@endsection
