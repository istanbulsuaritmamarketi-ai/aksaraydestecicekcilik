@extends('layouts.admin')

@section('title', 'Yeni Çiçek / Ürün Ekle — Deste Çiçekçilik')
@section('page_title', 'Yeni Çiçek / Ürün Ekle')

@section('content')
    <form
        method="POST"
        action="{{ route('admin.products.store') }}"
        enctype="multipart/form-data"
        class="space-y-6"
        x-data="{
            variants: [
                { name: 'Standart Buket', price_difference: 0 }
            ],
            addVariant() {
                this.variants.push({ name: '', price_difference: 0 });
            },
            removeVariant(index) {
                if (this.variants.length > 1) {
                    this.variants.splice(index, 1);
                }
            },
            selectedFiles: [],
            isDragging: false,
            handleFileSelect(event) {
                const files = Array.from(event.target.files || []);
                this.selectedFiles = files.map(file => ({
                    name: file.name,
                    size: (file.size / 1024 / 1024).toFixed(2) + ' MB',
                    preview: URL.createObjectURL(file)
                }));
            },
            handleDrop(event) {
                this.isDragging = false;
                const dt = event.dataTransfer;
                if (!dt || !dt.files || dt.files.length === 0) return;
                const input = document.getElementById('images');
                input.files = dt.files;
                this.handleFileSelect({ target: { files: dt.files } });
            },
            removeFile(index) {
                const dt = new DataTransfer();
                const input = document.getElementById('images');
                const { files } = input;
                for (let i = 0; i < files.length; i++) {
                    if (index !== i) {
                        dt.items.add(files[i]);
                    }
                }
                input.files = dt.files;
                this.selectedFiles.splice(index, 1);
            }
        }"
    >
        @csrf

        @if($errors->any())
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                <span class="font-bold block text-sm">Lütfen formdaki eksik veya hatalı alanları kontrol ediniz:</span>
                <ul class="list-disc list-inside space-y-0.5 font-medium">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Sol / Ana Kolon: Temel Bilgiler --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Temel Bilgi Kartı --}}
                <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4">
                    <h3 class="text-sm font-bold text-[#18201a] border-b border-[#e5e9e4] pb-3">Temel Ürün Bilgileri</h3>

                    <div>
                        <label for="name" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Çiçek / Ürün Adı *</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            placeholder="Örn: 21'li Kırmızı Ekvator Gül Buketi"
                            class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                        >
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="category_id" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Kategori *</label>
                            <select
                                id="category_id"
                                name="category_id"
                                required
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                            >
                                <option value="">Kategori Seçin</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="slug" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">URL (Slug) <span class="font-normal text-[#59645b] lowercase">(opsiyonel)</span></label>
                            <input
                                type="text"
                                id="slug"
                                name="slug"
                                value="{{ old('slug') }}"
                                placeholder="21-kirmizi-ekvator-gul-buketi"
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="summary" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Kısa Özet (Vitrin Kartı İçin)</label>
                        <input
                            type="text"
                            id="summary"
                            name="summary"
                            value="{{ old('summary') }}"
                            maxlength="255"
                            placeholder="Taze ithal ekvator gülleri, okaliptüs ve özel tasarım kağıtla hazırlanır."
                            class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                        >
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Detaylı Açıklama & Hikaye</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            placeholder="Çiçeğin taze kokusu, hazırlanış incelikleri, hangi özel günler için uygun olduğu..."
                            class="w-full p-3 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                        >{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label for="care_tips" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Çiçek Bakım Önerileri (Ustadan Not)</label>
                        <textarea
                            id="care_tips"
                            name="care_tips"
                            rows="3"
                            placeholder="Örn: Vazoya koymadan önce sapları verev kesin. Suyu her gün yenileyin, doğrudan klimadan ve güneşten uzak tutun."
                            class="w-full p-3 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                        >{{ old('care_tips') }}</textarea>
                    </div>
                </div>

                {{-- Varyantlar Kartı --}}
                <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-[#e5e9e4] pb-3">
                        <div>
                            <h3 class="text-sm font-bold text-[#18201a]">Boyut / Varyant Seçenekleri</h3>
                            <p class="text-xs text-[#59645b]">Müşterinin seçebileceği boy ve aranjman seçenekleri (Standart, Büyük Boy, Deluxe Vazo vb.)</p>
                        </div>
                        <button
                            type="button"
                            @click="addVariant()"
                            class="h-8 px-3 rounded-lg bg-brand-50 hover:bg-brand-100 text-brand-600 text-xs font-semibold inline-flex items-center gap-1 transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
                            <span>Varyant Ekle</span>
                        </button>
                    </div>

                    <div class="space-y-3">
                        <template x-for="(variant, index) in variants" :key="index">
                            <div class="flex items-center gap-3 p-3 rounded-lg bg-[#f7f9f6] border border-[#e5e9e4]">
                                <div class="flex-1">
                                    <label class="block text-[11px] font-semibold text-[#59645b] mb-1">Varyant Adı</label>
                                    <input
                                        type="text"
                                        :name="'variants[' + index + '][name]'"
                                        x-model="variant.name"
                                        placeholder="Örn: Standart / Büyük Boy / Deluxe Vazoda"
                                        class="w-full h-9 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a] bg-white focus:border-brand-600 focus:ring-brand-600"
                                    >
                                </div>
                                <div class="w-36">
                                    <label class="block text-[11px] font-semibold text-[#59645b] mb-1">Fiyat Farkı (₺)</label>
                                    <input
                                        type="number"
                                        step="0.01"
                                        :name="'variants[' + index + '][price_difference]'"
                                        x-model="variant.price_difference"
                                        placeholder="0.00"
                                        class="w-full h-9 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a] bg-white focus:border-brand-600 focus:ring-brand-600"
                                    >
                                </div>
                                <div class="pt-5">
                                    <button
                                        type="button"
                                        @click="removeVariant(index)"
                                        :disabled="variants.length <= 1"
                                        class="p-2 rounded-lg text-rose-brand-600 hover:bg-rose-brand-50 disabled:opacity-30 disabled:cursor-not-allowed cursor-pointer"
                                        title="Varyantı Kaldır"
                                    >
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Fotoğraf Yükleme Kartı --}}
                <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-[#e5e9e4] pb-3">
                        <div>
                            <h3 class="text-sm font-bold text-[#18201a]">Ürün Fotoğrafları</h3>
                            <p class="text-xs text-[#59645b]">Birden fazla fotoğraf seçebilirsiniz. Yüklenen fotoğraflar sunucuda otomatik olarak <strong>WebP (Thumb: 320x320, Vitrin: 640x640, Detay: 1200px)</strong> formatına çevrilir.</p>
                        </div>
                        <template x-if="selectedFiles.length > 0">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-brand-50 text-brand-700 border border-brand-200">
                                <span x-text="selectedFiles.length"></span> Fotoğraf Seçildi
                            </span>
                        </template>
                    </div>

                    {{-- Seçilen Fotoğrafların Canlı Önizleme Galerisi --}}
                    <div x-show="selectedFiles.length > 0" class="space-y-3" style="display: none;">
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <template x-for="(item, index) in selectedFiles" :key="index">
                                <div class="relative rounded-lg border border-[#e5e9e4] overflow-hidden bg-[#fafbfa] group shadow-2xs">
                                    <img :src="item.preview" :alt="item.name" class="w-full aspect-square object-cover">

                                    {{-- 1. Fotoğraf Kapak Rozeti --}}
                                    <template x-if="index === 0">
                                        <span class="absolute top-1.5 left-1.5 px-2 py-0.5 rounded text-[10px] font-bold bg-brand-600 text-white shadow-xs">
                                            Ana Görsel (Kapak)
                                        </span>
                                    </template>
                                    <template x-if="index > 0">
                                        <span class="absolute top-1.5 left-1.5 px-2 py-0.5 rounded text-[10px] font-semibold bg-black/60 text-white backdrop-blur-xs">
                                            <span x-text="index + 1"></span>. Fotoğraf
                                        </span>
                                    </template>

                                    {{-- Dosya Bilgisi ve Kaldır Butonu --}}
                                    <div class="p-2 bg-white border-t border-[#e5e9e4] flex items-center justify-between gap-1 text-[11px]">
                                        <span class="truncate text-[#59645b]" x-text="item.name" :title="item.name"></span>
                                        <button
                                            type="button"
                                            @click="removeFile(index)"
                                            class="text-rose-600 hover:text-rose-800 font-bold px-1 rounded cursor-pointer"
                                            title="Bu fotoğrafı kaldır"
                                        >
                                            ✕
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Yükleme Kutusu (Dropzone) --}}
                    <div
                        class="border-2 border-dashed rounded-xl p-6 text-center transition cursor-pointer"
                        :class="isDragging ? 'border-brand-600 bg-brand-50/50' : 'border-[#e5e9e4] hover:border-brand-600 bg-[#fafbfa]'"
                        @dragover.prevent="isDragging = true"
                        @dragleave.prevent="isDragging = false"
                        @drop.prevent="handleDrop($event)"
                    >
                        <svg class="w-10 h-10 mx-auto text-brand-600 mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <label for="images" class="cursor-pointer block">
                            <span class="text-xs font-bold text-brand-600 hover:text-brand-700 underline block" x-text="selectedFiles.length > 0 ? 'Fotoğrafları Değiştir veya Yenilerini Seç' : 'Fotoğrafları Seçin veya Sürükleyin'"></span>
                            <span class="text-[11px] text-[#59645b] mt-1 block">JPEG, PNG veya WebP (Dosya başına maks 10 MB)</span>
                            <input
                                type="file"
                                id="images"
                                name="images[]"
                                multiple
                                accept="image/jpeg,image/png,image/webp"
                                class="hidden"
                                @change="handleFileSelect($event)"
                            >
                        </label>
                    </div>
                </div>
            </div>

            {{-- Sağ Kolon: Fiyatlandırma, Stok, Durum --}}
            <div class="space-y-6">
                {{-- Fiyat & Stok Kartı --}}
                <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4">
                    <h3 class="text-sm font-bold text-[#18201a] border-b border-[#e5e9e4] pb-3">Fiyatlandırma &amp; Stok</h3>

                    <div>
                        <label for="base_price" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Satış Fiyatı (₺) *</label>
                        <input
                            type="number"
                            step="0.01"
                            id="base_price"
                            name="base_price"
                            value="{{ old('base_price') }}"
                            required
                            placeholder="850.00"
                            class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm font-semibold text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                        >
                    </div>

                    <div>
                        <label for="campaign_price" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Kampanyalı Fiyat (₺) <span class="font-normal text-[#59645b] lowercase">(opsiyonel)</span></label>
                        <input
                            type="number"
                            step="0.01"
                            id="campaign_price"
                            name="campaign_price"
                            value="{{ old('campaign_price') }}"
                            placeholder="749.00"
                            class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm font-semibold text-rose-brand-600 focus:border-brand-600 focus:ring-brand-600"
                        >
                        <p class="text-[11px] text-[#59645b] mt-1">Girildiğinde eski fiyatın üzeri çizilip bu fiyat gösterilir.</p>
                    </div>

                    <div>
                        <label for="stock_quantity" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Stok Adedi *</label>
                        <input
                            type="number"
                            id="stock_quantity"
                            name="stock_quantity"
                            value="{{ old('stock_quantity', 99) }}"
                            min="0"
                            required
                            class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                        >
                    </div>

                    <div>
                        <label for="badge" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Öne Çıkan Rozet Metni</label>
                        <input
                            type="text"
                            id="badge"
                            name="badge"
                            value="{{ old('badge') }}"
                            placeholder="Örn: Günün Fırsatı, Çok Satan"
                            class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                        >
                    </div>

                    <div>
                        <label for="sort_order" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Sıralama</label>
                        <input
                            type="number"
                            id="sort_order"
                            name="sort_order"
                            value="{{ old('sort_order', 0) }}"
                            min="0"
                            class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                        >
                    </div>
                </div>

                {{-- Yayın Ayarları Kartı --}}
                <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4">
                    <h3 class="text-sm font-bold text-[#18201a] border-b border-[#e5e9e4] pb-3">Yayın Durumu</h3>

                    <div class="space-y-3">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" checked class="rounded border-[#e5e9e4] text-brand-600 focus:ring-brand-600">
                            <span class="text-sm font-medium text-[#18201a]">Vitrinde Aktif (Satışa Açık)</span>
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="rounded border-[#e5e9e4] text-brand-600 focus:ring-brand-600">
                            <span class="text-sm font-medium text-[#18201a]">Anasayfada Öne Çıkan Yap</span>
                        </label>
                    </div>

                    <div class="pt-4 border-t border-[#e5e9e4] space-y-2">
                        <button type="submit" class="w-full h-11 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold uppercase tracking-wider transition cursor-pointer">
                            Ürünü Kaydet
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="w-full h-10 rounded-lg border border-[#e5e9e4] text-xs font-semibold text-[#59645b] hover:bg-[#f7f9f6] flex items-center justify-center">
                            İptal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
