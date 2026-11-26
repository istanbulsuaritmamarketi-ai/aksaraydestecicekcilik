@extends('layouts.admin')

@section('title', 'Kendi Buketini Tasarla Malzeme Yönetimi — Deste Çiçekçilik')
@section('page_title', 'Buket Tasarım Elemanları & Mezat Malzemeleri')

@section('content')
<div
    class="space-y-8"
    x-data="{
        addModal: false,
        editModal: false,
        activeTab: 'flower',
        editItem: {
            id: null,
            type: '',
            name: '',
            price: 0,
            description: '',
            color_code: '',
            sort_order: 0,
            image_url: '',
            update_url: ''
        },
        openEdit(item) {
            this.editItem = { ...item };
            this.editModal = true;
        }
    }"
>
    {{-- Üst Başlık & Yeni Ekle Butonu --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-line">
        <div>
            <h3 class="text-base font-bold text-ink">Buket Parçaları &amp; Görsel Yönetimi</h3>
            <p class="text-xs text-muted mt-0.5">
                Müşterilerin "Kendi Buketini Tasarla" ekranında seçeceği mezat çiçeklerini, dal birim fiyatlarını, fotoğraflarını, ambalaj ve kurdele çeşitlerini buradan yönetebilirsiniz.
            </p>
        </div>

        <button
            type="button"
            @click="addModal = true"
            class="px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition inline-flex items-center gap-2 cursor-pointer shrink-0"
        >
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            <span>Yeni Malzeme Ekle</span>
        </button>
    </div>

    {{-- Minimum Dal Adedi Ayar Kartı --}}
    <div class="bg-white p-4 rounded-2xl border border-line flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-center gap-3">
            <span class="w-9 h-9 rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center font-bold text-sm shrink-0">
                🌱
            </span>
            <div>
                <h4 class="text-xs font-bold text-ink">Buket Tasarımı Minimum Dal Şartı</h4>
                <p class="text-[11px] text-muted">Müşterinin buket oluştururken seçmesi gereken minimum toplam çiçek dal sayısı.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.custom_bouquet.min_stems') }}" class="flex items-center gap-2 shrink-0">
            @csrf
            <div class="flex items-center gap-2 bg-surface px-3 py-1.5 rounded-xl border border-line">
                <label for="min_stems" class="text-xs font-bold text-muted whitespace-nowrap">Min. Dal:</label>
                <input
                    type="number"
                    id="min_stems"
                    name="min_stems"
                    min="1"
                    max="101"
                    value="{{ $minStems ?? 5 }}"
                    required
                    class="w-16 h-8 text-center rounded-lg border border-line bg-white text-xs font-bold text-brand-900 focus:border-brand-600 focus:ring-brand-600"
                >
            </div>
            <button
                type="submit"
                class="h-9 px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition cursor-pointer"
            >
                Kaydet
            </button>
        </form>
    </div>

    {{-- Kategori Sekmeleri (Tabs) --}}
    <div class="flex items-center gap-2 border-b border-line overflow-x-auto pb-2">
        <button
            type="button"
            @click="activeTab = 'flower'"
            :class="activeTab === 'flower' ? 'bg-brand-600 text-white shadow-xs' : 'bg-white hover:bg-surface text-ink border border-line'"
            class="px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer shrink-0"
        >
            Çiçekler &amp; Dal Fiyatı ({{ count($items['flower'] ?? []) }})
        </button>
        <button
            type="button"
            @click="activeTab = 'greenery'"
            :class="activeTab === 'greenery' ? 'bg-brand-600 text-white shadow-xs' : 'bg-white hover:bg-surface text-ink border border-line'"
            class="px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer shrink-0"
        >
            Yeşillik &amp; Dolgu ({{ count($items['greenery'] ?? []) }})
        </button>
        <button
            type="button"
            @click="activeTab = 'wrapping'"
            :class="activeTab === 'wrapping' ? 'bg-brand-600 text-white shadow-xs' : 'bg-white hover:bg-surface text-ink border border-line'"
            class="px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer shrink-0"
        >
            Ambalaj Kağıtları ({{ count($items['wrapping'] ?? []) }})
        </button>
        <button
            type="button"
            @click="activeTab = 'ribbon'"
            :class="activeTab === 'ribbon' ? 'bg-brand-600 text-white shadow-xs' : 'bg-white hover:bg-surface text-ink border border-line'"
            class="px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer shrink-0"
        >
            Kurdeleler ({{ count($items['ribbon'] ?? []) }})
        </button>
    </div>

    {{-- 1. Çiçekler & Dal Fiyatı Sekmesi --}}
    <div x-show="activeTab === 'flower'" class="space-y-4">
        <div class="bg-white rounded-2xl border border-line overflow-hidden shadow-xs">
            <div class="p-4 bg-surface border-b border-line flex items-center justify-between">
                <div>
                    <h4 class="text-xs font-bold text-ink uppercase tracking-wider">Mezat Çiçekleri &amp; Dal Fiyatı</h4>
                    <p class="text-[11px] text-muted">Müşteri dal adedi seçtiğinde buradaki dal fiyatı ve fotoğraf üzerinden hesaplanır.</p>
                </div>
            </div>

            <div class="divide-y divide-line">
                @forelse($items['flower'] ?? [] as $item)
                    <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 {{ ! $item->is_active ? 'opacity-50 bg-gray-50' : '' }}">
                        <div class="flex items-center gap-3.5 flex-1">
                            {{-- Görsel Önizleme Thumbnail --}}
                            <div class="relative w-14 h-14 rounded-xl border border-line overflow-hidden shrink-0 bg-surface">
                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                @if($item->color_code)
                                    <span class="absolute bottom-1 right-1 w-3.5 h-3.5 rounded-full border border-white shadow-xs" style="background-color: {{ $item->color_code }}"></span>
                                @endif
                            </div>

                            <div class="min-w-0">
                                <h5 class="text-sm font-bold text-ink flex items-center gap-2">
                                    <span>{{ $item->name }}</span>
                                    @if(! $item->is_active)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-gray-200 text-gray-700">Stokta Yok / Pasif</span>
                                    @endif
                                </h5>
                                @if($item->description)
                                    <p class="text-xs text-muted mt-0.5 truncate max-w-md">{{ $item->description }}</p>
                                @endif
                                <p class="text-[11px] text-muted font-mono mt-0.5">Sistem Kodu: {{ $item->key }}</p>
                            </div>
                        </div>

                        {{-- Fiyat Güncelleme ve Durum Butonları --}}
                        <div class="flex items-center gap-2.5 shrink-0 flex-wrap sm:flex-nowrap">
                            <form method="POST" action="{{ route('admin.custom_bouquet.update', $item) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="name" value="{{ $item->name }}">
                                <input type="hidden" name="description" value="{{ $item->description }}">
                                <input type="hidden" name="color_code" value="{{ $item->color_code }}">
                                <input type="hidden" name="sort_order" value="{{ $item->sort_order }}">
                                <div class="relative w-28">
                                    <input
                                        type="number"
                                        step="0.50"
                                        name="price"
                                        value="{{ (float)$item->price }}"
                                        required
                                        class="w-full h-9 pl-2.5 pr-7 rounded-lg border border-line text-xs font-bold font-mono text-ink text-right focus:border-brand-600 focus:ring-brand-600"
                                    >
                                    <span class="absolute right-2 top-2 text-[11px] font-bold text-muted pointer-events-none">₺/dal</span>
                                </div>
                                <button type="submit" class="h-9 px-3 rounded-lg bg-surface hover:bg-brand-50 border border-line text-xs font-bold text-brand-800 transition cursor-pointer">
                                    Kaydet
                                </button>
                            </form>

                            {{-- Düzenle & Fotoğraf Değiştir Butonu --}}
                            <button
                                type="button"
                                @click="openEdit({
                                    id: {{ $item->id }},
                                    type: 'flower',
                                    name: '{{ addslashes($item->name) }}',
                                    price: '{{ (float)$item->price }}',
                                    description: '{{ addslashes($item->description ?? '') }}',
                                    color_code: '{{ $item->color_code ?? '' }}',
                                    sort_order: {{ $item->sort_order ?? 0 }},
                                    image_url: '{{ $item->image_url }}',
                                    update_url: '{{ route('admin.custom_bouquet.update', $item) }}'
                                })"
                                class="h-9 px-3 rounded-lg bg-white hover:bg-surface border border-line text-xs font-bold text-ink transition inline-flex items-center gap-1.5 cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/></svg>
                                <span>Düzenle</span>
                            </button>

                            <form method="POST" action="{{ route('admin.custom_bouquet.toggle', $item) }}">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="h-9 px-3 rounded-lg text-xs font-bold transition cursor-pointer {{ $item->is_active ? 'bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200' }}"
                                >
                                    {{ $item->is_active ? 'Pasif' : 'Aktif' }}
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.custom_bouquet.destroy', $item) }}" onsubmit="return confirm('Bu malzemeyi silmek istediğinize emin misiniz?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-9 h-9 rounded-lg hover:bg-red-50 text-red-600 border border-transparent hover:border-red-200 transition flex items-center justify-center cursor-pointer" title="Sil">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-muted">Kayıtlı çiçek bulunamadı.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- 2. Yeşillik & Dolgu Sekmesi --}}
    <div x-show="activeTab === 'greenery'" class="space-y-4">
        <div class="bg-white rounded-2xl border border-line overflow-hidden shadow-xs">
            <div class="p-4 bg-surface border-b border-line flex items-center justify-between">
                <div>
                    <h4 class="text-xs font-bold text-ink uppercase tracking-wider">Yeşillik &amp; Dolgular</h4>
                    <p class="text-[11px] text-muted">Buket arasına eklenecek okaliptüs, cipsofilya vb. ek malzeme fotoğrafları ve fiyatları.</p>
                </div>
            </div>

            <div class="divide-y divide-line">
                @forelse($items['greenery'] ?? [] as $item)
                    <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 {{ ! $item->is_active ? 'opacity-50 bg-gray-50' : '' }}">
                        <div class="flex items-center gap-3.5 flex-1">
                            {{-- Görsel Önizleme Thumbnail --}}
                            <div class="relative w-14 h-14 rounded-xl border border-line overflow-hidden shrink-0 bg-surface">
                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                            </div>

                            <div class="min-w-0">
                                <h5 class="text-sm font-bold text-ink flex items-center gap-2">
                                    <span>{{ $item->name }}</span>
                                    @if(! $item->is_active)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-gray-200 text-gray-700">Stokta Yok / Pasif</span>
                                    @endif
                                </h5>
                                @if($item->description)
                                    <p class="text-xs text-muted mt-0.5 truncate max-w-md">{{ $item->description }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5 shrink-0 flex-wrap sm:flex-nowrap">
                            <form method="POST" action="{{ route('admin.custom_bouquet.update', $item) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="name" value="{{ $item->name }}">
                                <input type="hidden" name="description" value="{{ $item->description }}">
                                <input type="hidden" name="color_code" value="{{ $item->color_code }}">
                                <input type="hidden" name="sort_order" value="{{ $item->sort_order }}">
                                <div class="relative w-28">
                                    <input
                                        type="number"
                                        step="1"
                                        name="price"
                                        value="{{ (float)$item->price }}"
                                        required
                                        class="w-full h-9 pl-2.5 pr-6 rounded-lg border border-line text-xs font-bold font-mono text-ink text-right focus:border-brand-600 focus:ring-brand-600"
                                    >
                                    <span class="absolute right-2 top-2 text-[11px] font-bold text-muted pointer-events-none">₺</span>
                                </div>
                                <button type="submit" class="h-9 px-3 rounded-lg bg-surface hover:bg-brand-50 border border-line text-xs font-bold text-brand-800 transition cursor-pointer">
                                    Kaydet
                                </button>
                            </form>

                            <button
                                type="button"
                                @click="openEdit({
                                    id: {{ $item->id }},
                                    type: 'greenery',
                                    name: '{{ addslashes($item->name) }}',
                                    price: '{{ (float)$item->price }}',
                                    description: '{{ addslashes($item->description ?? '') }}',
                                    color_code: '{{ $item->color_code ?? '' }}',
                                    sort_order: {{ $item->sort_order ?? 0 }},
                                    image_url: '{{ $item->image_url }}',
                                    update_url: '{{ route('admin.custom_bouquet.update', $item) }}'
                                })"
                                class="h-9 px-3 rounded-lg bg-white hover:bg-surface border border-line text-xs font-bold text-ink transition inline-flex items-center gap-1.5 cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/></svg>
                                <span>Düzenle</span>
                            </button>

                            <form method="POST" action="{{ route('admin.custom_bouquet.toggle', $item) }}">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="h-9 px-3 rounded-lg text-xs font-bold transition cursor-pointer {{ $item->is_active ? 'bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200' }}"
                                >
                                    {{ $item->is_active ? 'Pasif' : 'Aktif' }}
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.custom_bouquet.destroy', $item) }}" onsubmit="return confirm('Bu malzemeyi silmek istediğinize emin misiniz?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-9 h-9 rounded-lg hover:bg-red-50 text-red-600 border border-transparent hover:border-red-200 transition flex items-center justify-center cursor-pointer" title="Sil">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-muted">Kayıtlı yeşillik bulunamadı.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- 3. Ambalaj Kağıtları Sekmesi --}}
    <div x-show="activeTab === 'wrapping'" class="space-y-4">
        <div class="bg-white rounded-2xl border border-line overflow-hidden shadow-xs">
            <div class="p-4 bg-surface border-b border-line flex items-center justify-between">
                <div>
                    <h4 class="text-xs font-bold text-ink uppercase tracking-wider">Ambalaj &amp; Tasarım Kağıtları</h4>
                    <p class="text-[11px] text-muted">Doku görseli, renk kutucuğu, lüks ambalaj farkı ve stok durumu.</p>
                </div>
            </div>

            <div class="divide-y divide-line">
                @forelse($items['wrapping'] ?? [] as $item)
                    <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 {{ ! $item->is_active ? 'opacity-50 bg-gray-50' : '' }}">
                        <div class="flex items-center gap-3.5 flex-1">
                            {{-- Görsel Önizleme Thumbnail --}}
                            <div class="relative w-14 h-14 rounded-xl border border-line overflow-hidden shrink-0 bg-surface">
                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                @if($item->color_code)
                                    <span class="absolute bottom-1 right-1 w-3.5 h-3.5 rounded-full border border-white shadow-xs" style="background-color: {{ $item->color_code }}"></span>
                                @endif
                            </div>

                            <div class="min-w-0">
                                <h5 class="text-sm font-bold text-ink flex items-center gap-2">
                                    <span>{{ $item->name }}</span>
                                    @if(! $item->is_active)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-gray-200 text-gray-700">Stokta Yok / Pasif</span>
                                    @endif
                                </h5>
                                @if($item->description)
                                    <p class="text-xs text-muted mt-0.5 truncate max-w-md">{{ $item->description }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5 shrink-0 flex-wrap sm:flex-nowrap">
                            <form method="POST" action="{{ route('admin.custom_bouquet.update', $item) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="name" value="{{ $item->name }}">
                                <input type="hidden" name="description" value="{{ $item->description }}">
                                <input type="hidden" name="color_code" value="{{ $item->color_code }}">
                                <input type="hidden" name="sort_order" value="{{ $item->sort_order }}">
                                <div class="relative w-28">
                                    <input
                                        type="number"
                                        step="1"
                                        name="price"
                                        value="{{ (float)$item->price }}"
                                        required
                                        class="w-full h-9 pl-2.5 pr-6 rounded-lg border border-line text-xs font-bold font-mono text-ink text-right focus:border-brand-600 focus:ring-brand-600"
                                    >
                                    <span class="absolute right-2 top-2 text-[11px] font-bold text-muted pointer-events-none">₺</span>
                                </div>
                                <button type="submit" class="h-9 px-3 rounded-lg bg-surface hover:bg-brand-50 border border-line text-xs font-bold text-brand-800 transition cursor-pointer">
                                    Kaydet
                                </button>
                            </form>

                            <button
                                type="button"
                                @click="openEdit({
                                    id: {{ $item->id }},
                                    type: 'wrapping',
                                    name: '{{ addslashes($item->name) }}',
                                    price: '{{ (float)$item->price }}',
                                    description: '{{ addslashes($item->description ?? '') }}',
                                    color_code: '{{ $item->color_code ?? '' }}',
                                    sort_order: {{ $item->sort_order ?? 0 }},
                                    image_url: '{{ $item->image_url }}',
                                    update_url: '{{ route('admin.custom_bouquet.update', $item) }}'
                                })"
                                class="h-9 px-3 rounded-lg bg-white hover:bg-surface border border-line text-xs font-bold text-ink transition inline-flex items-center gap-1.5 cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/></svg>
                                <span>Düzenle</span>
                            </button>

                            <form method="POST" action="{{ route('admin.custom_bouquet.toggle', $item) }}">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="h-9 px-3 rounded-lg text-xs font-bold transition cursor-pointer {{ $item->is_active ? 'bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200' }}"
                                >
                                    {{ $item->is_active ? 'Pasif' : 'Aktif' }}
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.custom_bouquet.destroy', $item) }}" onsubmit="return confirm('Bu malzemeyi silmek istediğinize emin misiniz?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-9 h-9 rounded-lg hover:bg-red-50 text-red-600 border border-transparent hover:border-red-200 transition flex items-center justify-center cursor-pointer" title="Sil">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-muted">Kayıtlı ambalaj bulunamadı.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- 4. Kurdeleler Sekmesi --}}
    <div x-show="activeTab === 'ribbon'" class="space-y-4">
        <div class="bg-white rounded-2xl border border-line overflow-hidden shadow-xs">
            <div class="p-4 bg-surface border-b border-line flex items-center justify-between">
                <div>
                    <h4 class="text-xs font-bold text-ink uppercase tracking-wider">Buket Kurdeleleri</h4>
                    <p class="text-[11px] text-muted">İpek doku, altın yaldız ve klasik saten kurdele çeşitleri.</p>
                </div>
            </div>

            <div class="divide-y divide-line">
                @forelse($items['ribbon'] ?? [] as $item)
                    <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 {{ ! $item->is_active ? 'opacity-50 bg-gray-50' : '' }}">
                        <div class="flex items-center gap-3.5 flex-1">
                            {{-- Görsel Önizleme Thumbnail --}}
                            <div class="relative w-14 h-14 rounded-xl border border-line overflow-hidden shrink-0 bg-surface">
                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                @if($item->color_code)
                                    <span class="absolute bottom-1 right-1 w-3.5 h-3.5 rounded-full border border-white shadow-xs" style="background-color: {{ $item->color_code }}"></span>
                                @endif
                            </div>

                            <div class="min-w-0">
                                <h5 class="text-sm font-bold text-ink flex items-center gap-2">
                                    <span>{{ $item->name }}</span>
                                    @if(! $item->is_active)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-gray-200 text-gray-700">Stokta Yok / Pasif</span>
                                    @endif
                                </h5>
                                @if($item->description)
                                    <p class="text-xs text-muted mt-0.5 truncate max-w-md">{{ $item->description }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5 shrink-0 flex-wrap sm:flex-nowrap">
                            <form method="POST" action="{{ route('admin.custom_bouquet.update', $item) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="name" value="{{ $item->name }}">
                                <input type="hidden" name="description" value="{{ $item->description }}">
                                <input type="hidden" name="color_code" value="{{ $item->color_code }}">
                                <input type="hidden" name="sort_order" value="{{ $item->sort_order }}">
                                <div class="relative w-28">
                                    <input
                                        type="number"
                                        step="1"
                                        name="price"
                                        value="{{ (float)$item->price }}"
                                        required
                                        class="w-full h-9 pl-2.5 pr-6 rounded-lg border border-line text-xs font-bold font-mono text-ink text-right focus:border-brand-600 focus:ring-brand-600"
                                    >
                                    <span class="absolute right-2 top-2 text-[11px] font-bold text-muted pointer-events-none">₺</span>
                                </div>
                                <button type="submit" class="h-9 px-3 rounded-lg bg-surface hover:bg-brand-50 border border-line text-xs font-bold text-brand-800 transition cursor-pointer">
                                    Kaydet
                                </button>
                            </form>

                            <button
                                type="button"
                                @click="openEdit({
                                    id: {{ $item->id }},
                                    type: 'ribbon',
                                    name: '{{ addslashes($item->name) }}',
                                    price: '{{ (float)$item->price }}',
                                    description: '{{ addslashes($item->description ?? '') }}',
                                    color_code: '{{ $item->color_code ?? '' }}',
                                    sort_order: {{ $item->sort_order ?? 0 }},
                                    image_url: '{{ $item->image_url }}',
                                    update_url: '{{ route('admin.custom_bouquet.update', $item) }}'
                                })"
                                class="h-9 px-3 rounded-lg bg-white hover:bg-surface border border-line text-xs font-bold text-ink transition inline-flex items-center gap-1.5 cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/></svg>
                                <span>Düzenle</span>
                            </button>

                            <form method="POST" action="{{ route('admin.custom_bouquet.toggle', $item) }}">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="h-9 px-3 rounded-lg text-xs font-bold transition cursor-pointer {{ $item->is_active ? 'bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200' }}"
                                >
                                    {{ $item->is_active ? 'Pasif' : 'Aktif' }}
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.custom_bouquet.destroy', $item) }}" onsubmit="return confirm('Bu malzemeyi silmek istediğinize emin misiniz?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-9 h-9 rounded-lg hover:bg-red-50 text-red-600 border border-transparent hover:border-red-200 transition flex items-center justify-center cursor-pointer" title="Sil">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-muted">Kayıtlı kurdele bulunamadı.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Yeni Malzeme Ekleme Modalı --}}
    <div
        x-show="addModal"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
    >
        <div
            @click.away="addModal = false"
            class="bg-white rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-xl border border-line"
        >
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="text-base font-bold text-ink">Yeni Buket Malzemesi Ekle</h3>
                <button type="button" @click="addModal = false" class="text-muted hover:text-ink cursor-pointer">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.custom_bouquet.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-ink uppercase tracking-wider mb-1">Malzeme Türü</label>
                    <select name="type" required class="w-full h-11 px-3.5 rounded-xl border border-line text-xs font-semibold text-ink bg-white">
                        <option value="flower">Çiçek (Mezat Çiçeği / Dal Fiyatı)</option>
                        <option value="greenery">Yeşillik &amp; Dolgu</option>
                        <option value="wrapping">Ambalaj &amp; Tasarım Kağıdı</option>
                        <option value="ribbon">Kurdele</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink uppercase tracking-wider mb-1">Malzeme Adı</label>
                    <input
                        type="text"
                        name="name"
                        placeholder="Örn: İthal Mavi Gül veya Mor Kadife Ambalaj"
                        required
                        class="w-full h-11 px-3.5 rounded-xl border border-line text-xs font-medium text-ink"
                    >
                </div>

                {{-- Malzeme Fotoğrafı / Görseli --}}
                <div>
                    <label class="block text-xs font-semibold text-ink uppercase tracking-wider mb-1">Fotoğraf / Görsel Yükle (İsteğe Bağlı)</label>
                    <input
                        type="file"
                        name="image"
                        accept="image/png,image/jpeg,image/webp,image/jpg"
                        class="w-full text-xs text-muted file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand-50 file:text-brand-800 hover:file:bg-brand-100 cursor-pointer border border-line rounded-xl p-1.5"
                    >
                    <p class="text-[11px] text-muted mt-1">Yüklenmezse sistem otomatik atölye görseli atar.</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-ink uppercase tracking-wider mb-1">Fiyat (₺)</label>
                        <input
                            type="number"
                            step="0.50"
                            name="price"
                            placeholder="Çiçek için dal fiyatı"
                            required
                            class="w-full h-11 px-3.5 rounded-xl border border-line text-xs font-medium text-ink"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-ink uppercase tracking-wider mb-1">Renk Kodu (Hex)</label>
                        <input
                            type="text"
                            name="color_code"
                            placeholder="#18181b"
                            class="w-full h-11 px-3.5 rounded-xl border border-line text-xs font-medium font-mono text-ink"
                        >
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink uppercase tracking-wider mb-1">Kısa Açıklama</label>
                    <input
                        type="text"
                        name="description"
                        placeholder="Müşterinin buket tasarlarken göreceği kısa not"
                        class="w-full h-11 px-3.5 rounded-xl border border-line text-xs font-medium text-ink"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink uppercase tracking-wider mb-1">Sıralama (Öncelik)</label>
                    <input
                        type="number"
                        name="sort_order"
                        value="0"
                        class="w-full h-11 px-3.5 rounded-xl border border-line text-xs font-medium text-ink"
                    >
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-line">
                    <button
                        type="button"
                        @click="addModal = false"
                        class="px-4 py-2.5 rounded-xl border border-line text-xs font-bold text-muted hover:text-ink cursor-pointer"
                    >
                        Vazgeç
                    </button>
                    <button
                        type="submit"
                        class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold cursor-pointer"
                    >
                        Malzemeyi Ekle
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Malzeme Düzenleme Modalı --}}
    <div
        x-show="editModal"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
    >
        <div
            @click.away="editModal = false"
            class="bg-white rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-xl border border-line"
        >
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="text-base font-bold text-ink">Buket Malzemesini Düzenle</h3>
                <button type="button" @click="editModal = false" class="text-muted hover:text-ink cursor-pointer">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" :action="editItem.update_url" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                {{-- Mevcut Görsel & Yeni Görsel Yükleme --}}
                <div class="flex items-center gap-4 p-3 bg-surface rounded-xl border border-line">
                    <div class="w-16 h-16 rounded-lg border border-line overflow-hidden bg-white shrink-0">
                        <img :src="editItem.image_url" :alt="editItem.name" class="w-full h-full object-cover">
                    </div>
                    <div class="min-w-0 flex-1">
                        <label class="block text-xs font-bold text-ink mb-1">Görseli Değiştir</label>
                        <input
                            type="file"
                            name="image"
                            accept="image/png,image/jpeg,image/webp,image/jpg"
                            class="w-full text-xs text-muted file:mr-2 file:py-1.5 file:px-2.5 file:rounded-md file:border-0 file:text-[11px] file:font-bold file:bg-brand-600 file:text-white hover:file:bg-brand-700 cursor-pointer"
                        >
                        <p class="text-[10px] text-muted mt-0.5">Yeni görsel seçilmezse mevcut görsel korunur.</p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink uppercase tracking-wider mb-1">Malzeme Adı</label>
                    <input
                        type="text"
                        name="name"
                        x-model="editItem.name"
                        required
                        class="w-full h-11 px-3.5 rounded-xl border border-line text-xs font-medium text-ink"
                    >
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-ink uppercase tracking-wider mb-1">Fiyat (₺)</label>
                        <input
                            type="number"
                            step="0.50"
                            name="price"
                            x-model="editItem.price"
                            required
                            class="w-full h-11 px-3.5 rounded-xl border border-line text-xs font-medium text-ink"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-ink uppercase tracking-wider mb-1">Renk Kodu (Hex)</label>
                        <input
                            type="text"
                            name="color_code"
                            x-model="editItem.color_code"
                            class="w-full h-11 px-3.5 rounded-xl border border-line text-xs font-medium font-mono text-ink"
                        >
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink uppercase tracking-wider mb-1">Kısa Açıklama</label>
                    <input
                        type="text"
                        name="description"
                        x-model="editItem.description"
                        class="w-full h-11 px-3.5 rounded-xl border border-line text-xs font-medium text-ink"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink uppercase tracking-wider mb-1">Sıralama (Öncelik)</label>
                    <input
                        type="number"
                        name="sort_order"
                        x-model="editItem.sort_order"
                        class="w-full h-11 px-3.5 rounded-xl border border-line text-xs font-medium text-ink"
                    >
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-line">
                    <button
                        type="button"
                        @click="editModal = false"
                        class="px-4 py-2.5 rounded-xl border border-line text-xs font-bold text-muted hover:text-ink cursor-pointer"
                    >
                        Vazgeç
                    </button>
                    <button
                        type="submit"
                        class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold cursor-pointer"
                    >
                        Değişiklikleri Kaydet
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
