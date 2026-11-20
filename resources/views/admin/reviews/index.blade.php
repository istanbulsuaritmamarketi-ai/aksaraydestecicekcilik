@extends('layouts.admin')

@section('title', 'Müşteri Yorumları — Deste Çiçekçilik Yönetim')
@section('page_title', 'Müşteri & Google Yorum Yönetimi')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Yeni Yorum Ekleme Formu --}}
    <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 shadow-xs">
        <h3 class="text-sm font-bold text-[#18201a] mb-4">Yeni Değerlendirme / Yorum Ekle</h3>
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

            <button type="submit" class="w-full h-9 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition">
                Yorumu Kaydet
            </button>
        </form>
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
