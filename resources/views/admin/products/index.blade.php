@extends('layouts.admin')

@section('title', 'Çiçek & Ürün Yönetimi — Deste Çiçekçilik')
@section('page_title', 'Çiçek & Ürün Yönetimi')

@section('header_actions')
    <a href="{{ route('admin.products.create') }}" class="h-9 px-4 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold inline-flex items-center gap-1.5 transition">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
        <span>Yeni Çiçek / Ürün</span>
    </a>
@endsection

@section('content')
    {{-- Arama & Filtre Çubuğu --}}
    <div class="bg-white rounded-xl border border-[#e5e9e4] p-4 mb-5">
        <form method="GET" action="{{ route('admin.products.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            <div>
                <label for="q" class="block text-xs font-semibold text-[#59645b] mb-1">Ürün Adı ile Ara</label>
                <input
                    type="text"
                    id="q"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Örn: 101 Kırmızı Gül..."
                    class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                >
            </div>

            <div>
                <label for="category_id" class="block text-xs font-semibold text-[#59645b] mb-1">Kategori</label>
                <select
                    id="category_id"
                    name="category_id"
                    class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                >
                    <option value="">Tüm Kategoriler</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status" class="block text-xs font-semibold text-[#59645b] mb-1">Durum</label>
                <select
                    id="status"
                    name="status"
                    class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                >
                    <option value="">Tüm Durumlar</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Sadece Aktifler</option>
                    <option value="passive" {{ request('status') === 'passive' ? 'selected' : '' }}>Sadece Pasifler</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="h-10 px-4 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold transition cursor-pointer flex-1">
                    Filtrele
                </button>
                @if(request()->hasAny(['q', 'category_id', 'status']))
                    <a href="{{ route('admin.products.index') }}" class="h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs font-semibold text-[#59645b] hover:bg-[#f7f9f6] flex items-center justify-center" title="Filtreleri Temizle">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Ürün Tablosu --}}
    <div class="bg-white rounded-xl border border-[#e5e9e4] overflow-hidden">
        <form id="reorder-form" method="POST" action="{{ route('admin.products.reorder') }}">
            @csrf
        </form>

        <div class="p-4 border-b border-[#e5e9e4] flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-[#18201a]">
                    Ürün Listesi
                    @if($products->total() > 0)
                        <span class="text-xs font-normal text-[#59645b]">({{ $products->total() }} ürün kayıtlı)</span>
                    @endif
                </h2>
                <p class="text-[11px] text-[#59645b] mt-0.5">
                    Ana sayfa ve tüm ürünlerdeki gösterim sırası küçükten büyüğe göre belirlenir (ilk 8 aktif ürün ana sayfada listelenir).
                </p>
            </div>
            @if($products->count() > 0)
                <button
                    type="submit"
                    form="reorder-form"
                    class="h-9 px-4 rounded-lg bg-[#18201a] hover:bg-brand-700 text-white text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4.5h14.25M3 9h9.75M3 13.5h5.25m5.25-.75L17.25 9m0 0L21 12.75M17.25 9v12"/></svg>
                    <span>Sıralamayı Kaydet</span>
                </button>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#f7f9f6] text-xs font-semibold text-[#59645b] border-b border-[#e5e9e4]">
                    <tr>
                        <th class="py-3 px-4 w-20 text-center">Sıra</th>
                        <th class="py-3 px-4 w-14">Görsel</th>
                        <th class="py-3 px-4">Ürün Adı</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4 text-right">Fiyat</th>
                        <th class="py-3 px-4 text-center">Stok</th>
                        <th class="py-3 px-4 text-center">Durum</th>
                        <th class="py-3 px-4 text-right">İşlemler</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eef1ed]">
                    @forelse($products as $product)
                        <tr class="hover:bg-[#fafbfa]">
                            <td class="py-3 px-4 text-center">
                                <input
                                    type="number"
                                    form="reorder-form"
                                    name="orders[{{ $product->id }}]"
                                    value="{{ old('orders.' . $product->id, $product->sort_order) }}"
                                    min="0"
                                    max="9999"
                                    aria-label="{{ $product->name }} sıra numarası"
                                    class="w-16 h-8 px-2 rounded-lg border border-[#d5dcd3] text-center text-xs font-mono font-semibold text-[#18201a] focus:border-brand-600 focus:outline-none"
                                >
                            </td>
                            <td class="py-3 px-4">
                                <img
                                    src="{{ $product->primary_image_thumb ?: $product->image_url }}"
                                    alt="{{ $product->name }}"
                                    class="w-12 h-12 rounded-lg object-cover bg-[#f7f9f6] border border-[#e5e9e4]"
                                    loading="lazy"
                                >
                            </td>
                            <td class="py-3 px-4">
                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-2">
                                        <p class="font-semibold text-[#18201a]">{{ $product->name }}</p>
                                        @if($product->is_featured)
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Öne Çıkan</span>
                                        @endif
                                        @if($product->badge)
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-rose-brand-50 text-rose-brand-600 border border-rose-brand-100">{{ $product->badge }}</span>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-3 text-xs text-[#59645b]">
                                        <span>{{ $product->images->count() }} fotoğraf</span>
                                        @if($product->variants->count() > 0)
                                            <span>• {{ $product->variants->count() }} varyant</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-xs font-medium text-[#18201a]">
                                {{ $product->category->name ?? '—' }}
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                @if($product->campaign_price)
                                    <div class="text-xs text-[#59645b] line-through">{{ number_format($product->base_price, 2, ',', '.') }} ₺</div>
                                    <div class="font-bold text-rose-brand-600">{{ number_format($product->campaign_price, 2, ',', '.') }} ₺</div>
                                @else
                                    <div class="font-bold text-brand-700">{{ number_format($product->base_price, 2, ',', '.') }} ₺</div>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="font-mono text-xs font-semibold {{ $product->stock_quantity <= 5 ? 'text-rose-brand-600' : 'text-[#18201a]' }}">
                                    {{ $product->stock_quantity }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <form method="POST" action="{{ route('admin.products.toggle', $product) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded-md text-xs font-semibold transition cursor-pointer {{ $product->is_active ? 'bg-brand-50 text-brand-600 hover:bg-brand-100' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                                        {{ $product->is_active ? 'Aktif' : 'Pasif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="p-1.5 rounded-md hover:bg-[#f0f2ef] text-[#18201a]" title="Düzenle">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Bu ürünü silmek istediğinizden emin misiniz?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-md hover:bg-rose-brand-50 text-rose-brand-600 cursor-pointer" title="Sil">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 px-4 text-center">
                                <div class="max-w-md mx-auto space-y-3">
                                    <div class="w-12 h-12 mx-auto rounded-full bg-brand-50 flex items-center justify-center text-brand-600">
                                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    </div>
                                    <p class="font-bold text-[#18201a]">Henüz ürün kaydı bulunmuyor</p>
                                    <p class="text-xs text-[#59645b] leading-relaxed">
                                        Henüz listelenecek çiçek veya aranjman bulunamadı. İsterseniz hemen yeni bir ürün ekleyebilirsiniz.
                                    </p>
                                    <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold transition">
                                        <span>Yeni Çiçek Ekle</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="p-4 border-t border-[#e5e9e4]">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
