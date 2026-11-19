@extends('layouts.admin')

@section('title', 'Yeni Teslimat Bölgesi — Deste Çiçekçilik')
@section('page_title', 'Yeni Teslimat Bölgesi Ekle')

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-[#e5e9e4] p-6">
        <form method="POST" action="{{ route('admin.regions.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="city" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Şehir *</label>
                    <input
                        type="text"
                        id="city"
                        name="city"
                        value="{{ old('city', 'Aksaray') }}"
                        required
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>

                <div>
                    <label for="name" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Bölge / İlçe / Mahalle *</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        placeholder="Örn: Sultanhanı, Taşpazar, OSB..."
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="fee" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Teslimat Ücreti (₺) *</label>
                    <input
                        type="number"
                        step="0.01"
                        id="fee"
                        name="fee"
                        value="{{ old('fee', '0.00') }}"
                        required
                        placeholder="0.00 (Ücretsiz ise 0 yazın)"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>

                <div>
                    <label for="min_order_amount" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Min. Sepet Tutarı (₺)</label>
                    <input
                        type="number"
                        step="0.01"
                        id="min_order_amount"
                        name="min_order_amount"
                        value="{{ old('min_order_amount', '0.00') }}"
                        placeholder="0.00 (Yoksa 0)"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="estimated_delivery_time" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Tahmini Teslim Süresi</label>
                    <input
                        type="text"
                        id="estimated_delivery_time"
                        name="estimated_delivery_time"
                        value="{{ old('estimated_delivery_time') }}"
                        placeholder="Örn: 45 - 60 dk, Aynı Gün"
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

            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-[#e5e9e4] text-brand-600 focus:ring-brand-600">
                <span class="text-sm font-medium text-[#18201a]">Bu bölgeye teslimat aktif olsun</span>
            </label>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#e5e9e4]">
                <a href="{{ route('admin.regions.index') }}" class="px-4 py-2 rounded-lg border border-[#e5e9e4] text-xs font-semibold text-[#59645b] hover:bg-[#f7f9f6]">İptal</a>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold transition cursor-pointer">
                    Bölgeyi Kaydet
                </button>
            </div>
        </form>
    </div>
@endsection
