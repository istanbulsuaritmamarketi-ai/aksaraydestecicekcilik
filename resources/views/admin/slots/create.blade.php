@extends('layouts.admin')

@section('title', 'Yeni Saat Dilimi — Deste Çiçekçilik')
@section('page_title', 'Yeni Saat Dilimi Ekle')

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-[#e5e9e4] p-6">
        <form method="POST" action="{{ route('admin.slots.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="title" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Aralık Başlığı *</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    required
                    placeholder="Örn: 09:00 - 12:00 (Sabah Teslimatı)"
                    class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                >
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="start_time" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Başlangıç Saati *</label>
                    <input
                        type="time"
                        id="start_time"
                        name="start_time"
                        value="{{ old('start_time', '09:00') }}"
                        required
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>

                <div>
                    <label for="end_time" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Bitiş Saati *</label>
                    <input
                        type="time"
                        id="end_time"
                        name="end_time"
                        value="{{ old('end_time', '12:00') }}"
                        required
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="extra_fee" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Ek Hizmet Ücreti (₺)</label>
                    <input
                        type="number"
                        step="0.01"
                        id="extra_fee"
                        name="extra_fee"
                        value="{{ old('extra_fee', '0.00') }}"
                        placeholder="0.00"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                    <p class="text-[11px] text-[#59645b] mt-1">Örn. gece veya VIP teslimat için ek ücret</p>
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

            <div class="space-y-3 pt-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_vip" value="1" {{ old('is_vip') ? 'checked' : '' }} class="rounded border-[#e5e9e4] text-brand-600 focus:ring-brand-600">
                    <span class="text-sm font-medium text-[#18201a]">VIP / Randevulu Özel Teslimat Aralığı</span>
                </label>

                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-[#e5e9e4] text-brand-600 focus:ring-brand-600">
                    <span class="text-sm font-medium text-[#18201a]">Bu saat dilimi seçimde aktif olsun</span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#e5e9e4]">
                <a href="{{ route('admin.slots.index') }}" class="px-4 py-2 rounded-lg border border-[#e5e9e4] text-xs font-semibold text-[#59645b] hover:bg-[#f7f9f6]">İptal</a>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold transition cursor-pointer">
                    Saat Dilimini Kaydet
                </button>
            </div>
        </form>
    </div>
@endsection
