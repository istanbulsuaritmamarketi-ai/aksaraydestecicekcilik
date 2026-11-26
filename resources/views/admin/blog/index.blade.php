@extends('layouts.admin')

@section('title', 'Blog & Rehber — Deste Çiçekçilik Yönetim')
@section('page_title', 'Çiçek Bakım Rehberi & Blog Yönetimi')

@section('header_actions')
    <a href="{{ route('admin.blog.create') }}" class="h-9 px-4 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold inline-flex items-center gap-1.5 transition">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
        <span>Yeni Yazı Yaz</span>
    </a>
@endsection

@section('content')
<div class="bg-white rounded-xl border border-[#e5e9e4] overflow-hidden shadow-xs">
    <div class="p-4 border-b border-[#e5e9e4] flex items-center justify-between">
        <h2 class="text-sm font-bold text-[#18201a]">Tüm Yazılar ({{ $posts->total() }})</h2>
        <span class="text-xs text-[#59645b]">Aksaray çiçek SEO ve bakım tavsiyeleri</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#f7f9f6] text-[#59645b] font-semibold border-b border-[#e5e9e4]">
                <tr>
                    <th class="py-3 px-4 w-16">Görsel</th>
                    <th class="py-3 px-4">Başlık &amp; Kategori</th>
                    <th class="py-3 px-4">Okunma / Süre</th>
                    <th class="py-3 px-4">Tarih</th>
                    <th class="py-3 px-4 text-center">Durum</th>
                    <th class="py-3 px-4 text-right">İşlemler</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#eef1ed]">
                @foreach($posts as $post)
                    <tr class="hover:bg-[#fafbfa]">
                        <td class="py-3 px-4">
                            @if($post->image_url)
                                <img src="{{ asset($post->image_url) }}" alt="{{ $post->title }}" class="w-12 h-12 object-cover rounded-lg border border-[#e5e9e4] shadow-2xs">
                            @else
                                <div class="w-12 h-12 rounded-lg bg-[#f0f4f0] text-brand-700 flex items-center justify-center text-[10px] font-bold border border-[#e5e9e4]">
                                    Yok
                                </div>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            <span class="font-bold text-[#18201a] block text-sm">{{ $post->title }}</span>
                            <span class="text-[11px] text-[#59645b]">{{ $post->category }} • /blog/{{ $post->slug }}</span>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="font-semibold text-[#18201a]">{{ $post->view_count }} okuma</span>
                            <span class="text-[11px] text-[#59645b] block">{{ $post->read_time }}</span>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap text-[#59645b]">
                            {{ $post->published_at ? $post->published_at->format('d.m.Y') : 'Taslak' }}
                        </td>
                        <td class="py-3 px-4 text-center">
                            <form method="POST" action="{{ route('admin.blog.toggle', $post) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $post->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $post->is_published ? 'Yayında' : 'Taslak' }}
                                </button>
                            </form>
                        </td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="text-muted hover:text-ink font-semibold">Önizle</a>
                            <a href="{{ route('admin.blog.edit', $post) }}" class="text-brand-600 hover:text-brand-800 font-bold">Düzenle</a>
                            <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" class="inline" onsubmit="return confirm('Bu yazıyı silmek istediğinize emin misiniz?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold">Sil</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-3">
        {{ $posts->links() }}
    </div>
</div>
@endsection
