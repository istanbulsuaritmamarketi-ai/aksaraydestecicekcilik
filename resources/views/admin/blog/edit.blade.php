@extends('layouts.admin')

@section('title', 'Yazıyı Düzenle — Deste Çiçekçilik Yönetim')
@section('page_title', 'Blog Yazısını Düzenle')

@section('content')
<div class="max-w-4xl bg-white rounded-xl border border-[#e5e9e4] p-6 shadow-xs">
    <form method="POST" action="{{ route('admin.blog.update', $post) }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-semibold text-[#18201a] mb-1">Yazı Başlığı *</label>
            <input type="text" name="title" required value="{{ old('title', $post->title) }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-sm font-semibold">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-[#18201a] mb-1">Kategori *</label>
                <input type="text" name="category" required value="{{ old('category', $post->category) }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#18201a] mb-1">Tahmini Okuma Süresi</label>
                <input type="text" name="read_time" value="{{ old('read_time', $post->read_time) }}" placeholder="Örn: 4 dk" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs">
            </div>
        </div>

        {{-- Kapak Görseli Yönetimi --}}
        <div class="p-4 rounded-xl border border-[#e5e9e4] bg-[#fafbfa] space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <label class="block text-xs font-bold text-[#18201a]">Yazı Kapak Görseli</label>
                    <p class="text-[11px] text-[#59645b]">Atölyede hazırlanan veya dükkanda çekilen fotoğrafı seçip yükleyebilirsiniz (JPG, PNG, WebP — maks 5MB).</p>
                </div>
                @if($post->image_url)
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700">
                        Mevcut Görsel Var
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700">
                        Görsel Yok
                    </span>
                @endif
            </div>

            @if($post->image_url)
                <div class="flex items-start gap-4 p-3 rounded-lg bg-white border border-[#e5e9e4]">
                    <img src="{{ asset($post->image_url) }}" alt="{{ $post->title }}" class="w-32 h-20 object-cover rounded-lg border border-[#e5e9e4] shrink-0">
                    <div class="flex-1 min-w-0">
                        <span class="text-xs font-semibold text-[#18201a] block truncate">Mevcut Görsel Yolu:</span>
                        <code class="text-[11px] text-muted block truncate bg-gray-50 px-2 py-1 rounded border border-gray-200 mt-1">{{ $post->image_url }}</code>
                        <label class="inline-flex items-center gap-2 mt-2 cursor-pointer">
                            <input type="checkbox" name="remove_image" value="1" class="rounded text-rose-600 focus:ring-rose-500">
                            <span class="text-xs text-rose-600 font-semibold">Bu görseli kaldır</span>
                        </label>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                <div>
                    <label class="block text-xs font-semibold text-[#18201a] mb-1">Yeni Görsel Yükle (Bilgisayardan / Telefondan)</label>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" class="w-full text-xs text-[#59645b] file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#18201a] mb-1">veya Manuel Görsel URL / Yolu</label>
                    <input type="text" name="image_url" value="{{ old('image_url', $post->image_url) }}" placeholder="storage/products/..." class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs">
                </div>
            </div>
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
