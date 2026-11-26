@extends('layouts.admin')

@section('title', 'Yeni Blog Yazısı — Deste Çiçekçilik Yönetim')
@section('page_title', 'Yeni Blog & Rehber Yazısı')

@section('content')
<div class="max-w-4xl bg-white rounded-xl border border-[#e5e9e4] p-6 shadow-xs">
    <form method="POST" action="{{ route('admin.blog.store') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <div>
            <label class="block text-xs font-semibold text-[#18201a] mb-1">Yazı Başlığı *</label>
            <input type="text" name="title" required value="{{ old('title') }}" placeholder="Örn: Evde Orkide Bakımının Püf Noktaları" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-sm font-semibold">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-[#18201a] mb-1">Kategori *</label>
                <input type="text" name="category" required value="{{ old('category', 'Bakım Rehberi') }}" placeholder="Bakım Rehberi, Çiçek Kültürü, Aksaray Rehberi" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#18201a] mb-1">Tahmini Okuma Süresi</label>
                <input type="text" name="read_time" value="{{ old('read_time', '4 dk') }}" placeholder="Örn: 4 dk" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs">
            </div>
        </div>

        {{-- Kapak Görseli Yönetimi --}}
        <div class="p-4 rounded-xl border border-[#e5e9e4] bg-[#fafbfa] space-y-3">
            <div>
                <label class="block text-xs font-bold text-[#18201a]">Yazı Kapak Görseli</label>
                <p class="text-[11px] text-[#59645b]">Atölyede hazırlanan veya dükkanda çekilen fotoğrafı seçip yükleyebilirsiniz (JPG, PNG, WebP — maks 5MB).</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#18201a] mb-1">Görsel Dosyası Yükle (Bilgisayardan / Telefondan)</label>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" class="w-full text-xs text-[#59645b] file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#18201a] mb-1">veya Manuel Görsel URL / Yolu</label>
                    <input type="text" name="image_url" value="{{ old('image_url') }}" placeholder="storage/products/..." class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs">
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-[#18201a] mb-1">Kısa Özet (Lead) *</label>
            <textarea name="summary" rows="2" class="w-full p-3 rounded-lg border border-[#e5e9e4] text-xs" placeholder="Sosyal medyada ve liste sayfalarında görünecek 1-2 cümlelik özet...">{{ old('summary') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-[#18201a] mb-1">Yazı İçeriği *</label>
            <textarea name="content" rows="12" required class="w-full p-3 rounded-lg border border-[#e5e9e4] text-xs font-mono" placeholder="Yazı metnini buraya yazınız...">{{ old('content') }}</textarea>
        </div>

        <div class="pt-4 border-t border-[#eef1ed] flex items-center justify-between">
            <a href="{{ route('admin.blog.index') }}" class="text-xs font-semibold text-[#59645b] hover:text-[#18201a]">Vazgeç</a>
            <button type="submit" class="h-10 px-6 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition">
                Yazıyı Yayınla
            </button>
        </div>
    </form>
</div>
@endsection
