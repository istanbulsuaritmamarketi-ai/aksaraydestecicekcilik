@extends('layouts.admin')

@section('title', 'Yeni Blog Yazısı — Deste Çiçekçilik Yönetim')
@section('page_title', 'Yeni Blog & Rehber Yazısı')

@section('content')
<div class="max-w-4xl bg-white rounded-xl border border-[#e5e9e4] p-6 shadow-xs">
    <form method="POST" action="{{ route('admin.blog.store') }}" class="space-y-5">
        @csrf

        <div>
            <label class="block text-xs font-semibold text-[#18201a] mb-1">Yazı Başlığı *</label>
            <input type="text" name="title" required value="{{ old('title') }}" placeholder="Örn: Evde Orkide Bakımının Püf Noktaları" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-sm">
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

        <div>
            <label class="block text-xs font-semibold text-[#18201a] mb-1">Görsel URL veya Yolu</label>
            <input type="text" name="image_url" value="{{ old('image_url') }}" placeholder="storage/products/p01_101_kirmizi_gul_card.webp" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs">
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
