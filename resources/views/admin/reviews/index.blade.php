@extends('layouts.admin')

@section('title', 'Müşteri Yorumları — Deste Çiçekçilik Yönetim')
@section('page_title', 'Müşteri & Google Yorum Yönetimi')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Sol Sütun: Google Senkronu & Yeni Yorum Ekleme --}}
    <div class="space-y-6">
        {{-- Google Yorum Senkronizasyon Kartı --}}
        <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 shadow-xs space-y-3">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-amber-500" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                <h3 class="text-sm font-bold text-[#18201a]">Google Canlı Yorum Senkronu</h3>
            </div>
            <p class="text-xs text-[#59645b] leading-relaxed">
                Google Haritalar işletme profilinizdeki yeni müşteri yorumlarını tek tıkla sitenize çeker. (Place ID ve API Key bilgileri <a href="{{ route('admin.settings.index') }}" class="text-brand-600 underline font-semibold">Site Ayarları</a>'ndan tanımlanır.)
            </p>
            <form method="POST" action="{{ route('admin.reviews.sync_google') }}">
                @csrf
                <button
                    type="submit"
                    class="w-full h-10 px-4 rounded-lg bg-surface hover:bg-brand-50 border border-line hover:border-brand-600/40 text-brand-900 text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer"
                >
                    <svg class="w-4 h-4 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                    <span>Google'dan Yorumları Çek</span>
                </button>
            </form>
        </div>

        {{-- Yeni Yorum Ekleme Formu --}}
        <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 shadow-xs">
            <h3 class="text-sm font-bold text-[#18201a] mb-4">Manuel Değerlendirme Ekle</h3>
            <form method="POST" action="{{ route('admin.reviews.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-[#18201a] mb-1">Müşteri Adı *</label>
                    <input type="text" name="customer_name" required placeholder="Örn: Mustafa K." class="w-full h-9 px-3 rounded-lg border border-[#e5e9e4] text-xs">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-[#18201a] mb-1">Puan (1-5) *</label>
                        <select name="rating" class="w-full h-9 px-3 rounded-lg border border-[#e5e9e4] text-xs">
                            <option value="5" selected>5 Yıldız ★★★★★</option>
                            <option value="4">4 Yıldız ★★★★☆</option>
                            <option value="3">3 Yıldız ★★★☆☆</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#18201a] mb-1">Kaynak *</label>
                        <select name="source" class="w-full h-9 px-3 rounded-lg border border-[#e5e9e4] text-xs">
                            <option value="google" selected>Google Haritalar</option>
                            <option value="store">Web Sitesi</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#18201a] mb-1">Bölge / Mahalle</label>
                    <input type="text" name="district" placeholder="Örn: Aksaray Merkez, Paşacık" class="w-full h-9 px-3 rounded-lg border border-[#e5e9e4] text-xs">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#18201a] mb-1">Müşteri Yorumu *</label>
                    <textarea name="comment" rows="3" required placeholder="Çiçekler çok tazeydi..." class="w-full p-3 rounded-lg border border-[#e5e9e4] text-xs"></textarea>
                </div>

                <button type="submit" class="w-full h-9 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition cursor-pointer">
                    Yorumu Kaydet
                </button>
            </form>
        </div>
    </div>

    {{-- Mevcut Yorumlar Tablosu --}}
    <div class="lg:col-span-2 bg-white rounded-xl border border-[#e5e9e4] overflow-hidden shadow-xs">
        <div class="p-4 border-b border-[#e5e9e4] flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#18201a]">Yayındaki Yorumlar ({{ $reviews->total() }})</h3>
            <span class="text-xs text-[#59645b]">Google Puanı: 4.9 ★★★★★</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#f7f9f6] text-[#59645b] font-semibold border-b border-[#e5e9e4]">
                    <tr>
                        <th class="py-3 px-4">Müşteri &amp; Bölge</th>
                        <th class="py-3 px-4">Puan</th>
                        <th class="py-3 px-4">Yorum</th>
                        <th class="py-3 px-4 text-center">Durum</th>
                        <th class="py-3 px-4 text-right">İşlem</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eef1ed]">
                    @foreach($reviews as $rev)
                        <tr class="hover:bg-[#fafbfa]">
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="font-bold text-[#18201a] block">{{ $rev->customer_name }}</span>
                                <span class="text-[11px] text-[#59645b]">{{ $rev->district ?: 'Aksaray' }} ({{ strtoupper($rev->source) }})</span>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap text-amber-500 font-bold">
                                {{ $rev->rating }} / 5 ★
                            </td>
                            <td class="py-3 px-4">
                                <p class="line-clamp-2 text-[#18201a] italic">"{{ $rev->comment }}"</p>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <form method="POST" action="{{ route('admin.reviews.toggle', $rev) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $rev->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                                        {{ $rev->is_active ? 'Yayında' : 'Gizli' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <form method="POST" action="{{ route('admin.reviews.destroy', $rev) }}" onsubmit="return confirm('Bu yorumu silmek istediğinize emin misiniz?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold">Sil</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $reviews->links() }}
        </div>
    </div>
</div>
@endsection
