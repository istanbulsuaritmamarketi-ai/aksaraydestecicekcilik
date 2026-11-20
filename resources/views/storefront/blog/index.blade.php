@extends('layouts.storefront')

@section('title', 'Çiçek Bakım Rehberi & Blog — Deste Çiçekçilik Aksaray')
@section('meta_description', 'Gül bakımı, orkide sulama püf noktaları, kız isteme çiçeği adetleri ve Aksaray aynı gün teslimat rehberi. Deste Çiçekçilik uzman yazıları.')

@section('content')
<div class="bg-surface py-10 border-b border-line">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-xs text-muted mb-4 font-medium">
            <a href="{{ route('home') }}" class="hover:text-ink">Ana Sayfa</a>
            <span>/</span>
            <span class="text-brand-700 font-semibold">Çiçek Bakım Rehberi &amp; Blog</span>
        </nav>

        <div class="max-w-3xl">
            <span class="text-xs font-bold uppercase tracking-wider text-leaf-500">Çiçekçi Ustasından Tavsiyeler</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-ink mt-1 tracking-tight font-display">
                Çiçek Bakım Rehberi &amp; Yaşam
            </h1>
            <p class="text-sm sm:text-base text-muted mt-2 leading-relaxed">
                Evinizdeki ve ofisinizdeki çiçeklerin ömrünü uzatacak pratik bilgiler, çiçeklerin anlamları ve Aksaray çiçekçilik kültürüne dair samimi yazılar.
            </p>
        </div>

        {{-- Kategori Filtreleri & Arama --}}
        <div class="mt-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-2 overflow-x-auto pb-2 md:pb-0 no-scrollbar">
                <a
                    href="{{ route('blog.index') }}"
                    class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition {{ !request('kategori') ? 'bg-brand-600 text-white' : 'bg-white text-ink border border-line hover:bg-brand-50' }}"
                >
                    Tüm Yazılar
                </a>
                @foreach($categories as $cat)
                    <a
                        href="{{ route('blog.index', ['kategori' => $cat]) }}"
                        class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition {{ request('kategori') === $cat ? 'bg-brand-600 text-white' : 'bg-white text-ink border border-line hover:bg-brand-50' }}"
                    >
                        {{ $cat }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('blog.index') }}" method="GET" class="relative max-w-xs w-full">
                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Rehberde ara..."
                    class="w-full h-10 pl-9 pr-4 rounded-xl border border-line bg-white text-xs text-ink placeholder:text-muted focus:border-brand-600 focus:ring-brand-600"
                >
                <span class="absolute left-3 top-3 text-muted pointer-events-none">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                </span>
            </form>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if($posts->isEmpty())
        <div class="text-center py-16 bg-surface rounded-2xl border border-line">
            <p class="text-sm font-semibold text-muted">Aramanızla eşleşen blog yazısı bulunamadı.</p>
            <a href="{{ route('blog.index') }}" class="mt-3 inline-block text-xs font-bold text-brand-600 hover:underline">
                Tüm yazıları görüntüle
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @foreach($posts as $post)
                <article class="group bg-white rounded-2xl border border-line overflow-hidden hover:shadow-md transition flex flex-col">
                    <a href="{{ route('blog.show', $post->slug) }}" class="block aspect-video bg-surface overflow-hidden relative">
                        @if($post->image_url)
                            <img
                                src="{{ asset($post->image_url) }}"
                                alt="{{ $post->title }}"
                                loading="lazy"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                            >
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-brand-50 text-brand-700">
                                <svg class="w-12 h-12 text-brand-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-brand-900/80 backdrop-blur-xs text-white text-[11px] font-bold">
                            {{ $post->category }}
                        </span>
                    </a>

                    <div class="p-5 flex flex-col flex-1">
                        <div class="flex items-center gap-3 text-[11px] text-muted mb-2 font-medium">
                            <span>{{ $post->published_at ? $post->published_at->translatedFormat('d F Y') : '' }}</span>
                            <span>•</span>
                            <span>{{ $post->read_time }} okuma</span>
                        </div>

                        <h2 class="text-base sm:text-lg font-bold text-ink leading-snug group-hover:text-brand-600 transition">
                            <a href="{{ route('blog.show', $post->slug) }}">
                                {{ $post->title }}
                            </a>
                        </h2>

                        <p class="mt-2 text-xs text-muted leading-relaxed line-clamp-3">
                            {{ $post->summary }}
                        </p>

                        <div class="mt-auto pt-4 flex items-center justify-between border-t border-line/60">
                            <span class="text-xs font-bold text-brand-600 group-hover:underline inline-flex items-center gap-1">
                                Devamını Oku
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                            </span>
                            <span class="text-[11px] text-muted">{{ $post->view_count }} görüntülenme</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $posts->links() }}
        </div>
    @endif
</div>
@endsection
