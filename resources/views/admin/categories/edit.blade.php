@extends('layouts.admin')

@section('title', 'Kategori Düzenle: ' . $category->name . ' — Deste Çiçekçilik')
@section('page_title', 'Kategori Düzenle: ' . $category->name)

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-[#e5e9e4] p-6">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Kategori Adı *</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $category->name) }}"
                    required
                    placeholder="Örn: Gül Buketleri, Orkide & Saksı..."
                    class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                >
            </div>

            <div>
                <label for="slug" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">URL (Slug)</label>
                <input
                    type="text"
                    id="slug"
                    name="slug"
                    value="{{ old('slug', $category->slug) }}"
                    placeholder="gul-buketleri"
                    class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                >
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Kategori Açıklaması</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    placeholder="Katalog ve Google SEO için kısa açıklama..."
                    class="w-full p-3 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                >{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="sort_order" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Sıralama</label>
                    <input
                        type="number"
                        id="sort_order"
                        name="sort_order"
                        value="{{ old('sort_order', $category->sort_order) }}"
                        min="0"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>

                <div>
                    <label for="image" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Görsel Değiştir</label>
                    @if($category->image_path)
                        <div class="mb-2 flex items-center gap-2">
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-12 h-12 rounded-lg object-contain bg-[#f7f9f6] border border-[#e5e9e4]">
                            <span class="text-xs text-[#59645b]">Mevcut görsel (yeni seçilirse değişir)</span>
                        </div>
                    @endif
                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept="image/*"
                        class="w-full text-xs text-[#59645b] file:mr-3 file:py-2.5 file:px-3 file:rounded-md file:border-0 file:bg-brand-50 file:text-brand-600 file:font-semibold hover:file:bg-brand-100"
                    >
                    <p class="text-[11px] text-[#59645b] mt-1">Otomatik WebP formatına dönüştürülür.</p>
                </div>
            </div>

            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }} class="rounded border-[#e5e9e4] text-brand-600 focus:ring-brand-600">
                <span class="text-sm font-medium text-[#18201a]">Bu kategori vitrinde aktif olsun</span>
            </label>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#e5e9e4]">
                <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 rounded-lg border border-[#e5e9e4] text-xs font-semibold text-[#59645b] hover:bg-[#f7f9f6]">İptal</a>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold transition cursor-pointer">
                    Değişiklikleri Kaydet
                </button>
            </div>
        </form>
    </div>
@endsection
