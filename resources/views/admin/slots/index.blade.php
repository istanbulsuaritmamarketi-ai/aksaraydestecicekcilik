@extends('layouts.admin')

@section('title', 'Teslimat Saat Dilimleri — Deste Çiçekçilik')
@section('page_title', 'Teslimat Saat Dilimleri')

@section('header_actions')
    <a href="{{ route('admin.slots.create') }}" class="h-9 px-4 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold inline-flex items-center gap-1.5 transition">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
        <span>Yeni Saat Dilimi</span>
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-[#e5e9e4] overflow-hidden">
        <div class="p-4 border-b border-[#e5e9e4] flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-[#18201a]">Teslimat Aralıkları ({{ $slots->count() }})</h2>
                <p class="text-xs text-[#59645b]">Sipariş tamamlama aşamasında müşteriye sunulan teslimat aralıkları ve VIP / ekspres ücretleri.</p>
            </div>
            <span class="text-xs text-[#59645b]">Aynı gün ve ileri tarih siparişlerinde geçerlidir</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#f7f9f6] text-xs font-semibold text-[#59645b] border-b border-[#e5e9e4]">
                    <tr>
                        <th class="py-3 px-4 w-12 text-center">Sıra</th>
                        <th class="py-3 px-4">Aralık Başlığı</th>
                        <th class="py-3 px-4 text-center">Başlangıç</th>
                        <th class="py-3 px-4 text-center">Bitiş</th>
                        <th class="py-3 px-4 text-right">Ek Hizmet Ücreti</th>
                        <th class="py-3 px-4 text-center">VIP Durumu</th>
                        <th class="py-3 px-4 text-center">Durum</th>
                        <th class="py-3 px-4 text-right">İşlemler</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eef1ed]">
                    @forelse($slots as $slot)
                        <tr class="hover:bg-[#fafbfa]">
                            <td class="py-3 px-4 text-center font-mono text-xs text-[#59645b]">{{ $slot->sort_order }}</td>
                            <td class="py-3 px-4 font-bold text-[#18201a]">
                                {{ $slot->title }}
                            </td>
                            <td class="py-3 px-4 text-center font-mono text-xs text-[#18201a]">
                                {{ $slot->start_time }}
                            </td>
                            <td class="py-3 px-4 text-center font-mono text-xs text-[#18201a]">
                                {{ $slot->end_time }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                @if($slot->extra_fee == 0)
                                    <span class="text-xs text-[#59645b]">Standart (0 ₺)</span>
                                @else
                                    <span class="font-bold text-brand-700">+{{ number_format($slot->extra_fee, 2, ',', '.') }} ₺</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($slot->is_vip)
                                    <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        VIP Özel Saat
                                    </span>
                                @else
                                    <span class="text-xs text-[#59645b]">Normal</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <form method="POST" action="{{ route('admin.slots.toggle', $slot) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded-md text-xs font-semibold transition cursor-pointer {{ $slot->is_active ? 'bg-brand-50 text-brand-600 hover:bg-brand-100' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                                        {{ $slot->is_active ? 'Aktif' : 'Pasif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('admin.slots.edit', $slot) }}" class="p-1.5 rounded-md hover:bg-[#f0f2ef] text-[#18201a]" title="Düzenle">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.slots.destroy', $slot) }}" onsubmit="return confirm('Bu saat dilimini silmek istediğinizden emin misiniz?')" class="inline">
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
                            <td colspan="8" class="py-8 text-center text-sm text-[#59645b]">Henüz saat dilimi eklenmemiş.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
