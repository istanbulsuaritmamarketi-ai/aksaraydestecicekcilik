@extends('layouts.admin')

@section('title', 'Yazıyı Düzenle — Deste Çiçekçilik Yönetim')
@section('page_title', 'Blog Yazısını Düzenle')

@section('content')
<div class="max-w-4xl bg-white rounded-xl border border-[#e5e9e4] p-6 shadow-xs">
    <form method="POST" action="{{ route('admin.blog.update', $post) }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-semibold text-[#18201a] mb-1">Yazı Başlığı *</label>
            <input type="text" name="title" required value="{{ old('title', $post->title) }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-[#18201a] mb-1">Kategori *</label>
                <input type="text" name="category" required value="{{ old('category', $post->category) }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#18201a] mb-1">Tahmini Okuma Süresi</label>
                <input type="text" name="read_time" value="{{ old('read_time', $post->read_time) }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-[#18201a] mb-1">Görsel URL veya Yolu</label>
            <input type="text" name="image_url" value="{{ old('image_url', $post->image_url) }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs">
        </div>

        <div>
            <label class="block text-xs font-semibold text-[#18201a] mb-1">Kısa Özet (Lead) *</label>
            <textarea name="summary" rows="2" class="w-full p-3 rounded-lg border border-[#e5e9e4] text-xs">{{ old('summary', $post->summary) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-[#18201a] mb-1">Yazı İçeriği *</label>
            <textarea name="content" rows="14" required class="w-full p-3 rounded-lg border border-[#e5e9e4] text-xs font-mono">{{ old('content', $post->content) }}</textarea>
        </div>

        <div class="pt-4 border-t border-[#eef1ed] flex items-center justify-between">
            <a href="{{ route('admin.blog.index') }}" class="text-xs font-semibold text-[#59645b] hover:text-[#18201a]">Vazgeç</a>
            <button type="submit" class="h-10 px-6 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition">
                Değişiklikleri Kaydet
            </button>
        </div>
    </form>
</div>
@endsection
