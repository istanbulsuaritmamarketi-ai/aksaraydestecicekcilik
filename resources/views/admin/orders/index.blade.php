@extends('layouts.admin')

@section('title', 'Siparişler & Dağıtım — Deste Çiçekçilik Yönetim')
@section('page_title', 'Sipariş & Dağıtım Yönetimi')

@section('content')
    {{-- Arama & Filtre Çubuğu --}}
    <div class="bg-white rounded-xl border border-[#e5e9e4] p-4 mb-5">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            <div>
                <label for="q" class="block text-xs font-semibold text-[#59645b] mb-1">Sipariş No, Müşteri veya Alıcı Ara</label>
                <input
                    type="text"
                    id="q"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Örn: DST-2026..., Ahmet..."
                    class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                >
            </div>

            <div>
                <label for="status" class="block text-xs font-semibold text-[#59645b] mb-1">Sipariş Durumu</label>
                <select
                    id="status"
                    name="status"
                    class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                >
                    <option value="">Tüm Durumlar</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st->value }}" {{ request('status') === $st->value ? 'selected' : '' }}>
                            {{ $st->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="date" class="block text-xs font-semibold text-[#59645b] mb-1">Teslimat Tarihi</label>
                <input
                    type="date"
                    id="date"
                    name="date"
                    value="{{ request('date') }}"
                    class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                >
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="h-10 px-4 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold transition cursor-pointer flex-1">
                    Filtrele
                </button>
                @if(request()->hasAny(['q', 'status', 'date']))
                    <a href="{{ route('admin.orders.index') }}" class="h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs font-semibold text-[#59645b] hover:bg-[#f7f9f6] flex items-center justify-center">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Siparişler Tablosu (Toplu Seçim & Bölmeli Fiş Baskı Destekli) --}}
    <div
        class="bg-white rounded-xl border border-[#e5e9e4] overflow-hidden"
        x-data="{
            selectedOrders: [],
            selectAll: false,
            toggleAll() {
                if (this.selectAll) {
                    this.selectedOrders = Array.from(document.querySelectorAll('.order-checkbox')).map(el => el.value);
                } else {
                    this.selectedOrders = [];
                }
            }
        }"
    >
        <div class="p-4 border-b border-[#e5e9e4] flex items-center justify-between flex-wrap gap-2">
            <div class="flex items-center gap-3">
                <h2 class="text-sm font-bold text-[#18201a]">
                    Tüm Siparişler
                    @if($orders->total() > 0)
                        <span class="text-xs font-normal text-[#59645b]">({{ $orders->total() }} sipariş)</span>
                    @endif
                </h2>
                
                {{-- Toplu Yazdırma & Toplu Silme Butonları (Seçim Yapılınca Belirir) --}}
                <div x-show="selectedOrders.length > 0" x-cloak style="display: none;" class="flex items-center gap-2">
                    <a
                        :href="'{{ route('admin.orders.bulk_print') }}?order_ids=' + selectedOrders.join(',')"
                        target="_blank"
                        class="h-8 px-3 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-sm transition cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Seçilenleri Yazdır (<span x-text="selectedOrders.length"></span>)</span>
                    </a>

                    <form
                        method="POST"
                        action="{{ route('admin.orders.bulk_destroy') }}"
                        onsubmit="return confirm('Seçili siparişleri kalıcı olarak silmek istediğinizden emin misiniz?')"
                        class="inline"
                    >
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="order_ids" :value="selectedOrders.join(',')">
                        <button
                            type="submit"
                            class="h-8 px-3 rounded-lg bg-rose-brand-600 hover:bg-rose-brand-700 text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-sm transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                            <span>Seçilenleri Sil (<span x-text="selectedOrders.length"></span>)</span>
                        </button>
                    </form>
                </div>
            </div>

            <span class="text-xs text-[#59645b]">4'lü / 8 Bölmeli Perforajlı Kağıt Baskısı</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#f7f9f6] text-xs font-semibold text-[#59645b] border-b border-[#e5e9e4]">
                    <tr>
                        <th class="py-3 px-3 w-8 text-center">
                            <input
                                type="checkbox"
                                x-model="selectAll"
                                @change="toggleAll()"
                                class="rounded border-gray-300 text-brand-600 focus:ring-brand-500 cursor-pointer"
                                title="Tümünü Seç / Kaldır"
                            >
                        </th>
                        <th class="py-3 px-4">Sipariş No</th>
                        <th class="py-3 px-4">Teslimat Tarihi &amp; Saat</th>
                        <th class="py-3 px-4">Alıcı &amp; Bölge</th>
                        <th class="py-3 px-4">Müşteri</th>
                        <th class="py-3 px-4 text-right">Tutar</th>
                        <th class="py-3 px-4 text-center">Ödeme</th>
                        <th class="py-3 px-4 text-center">Durum</th>
                        <th class="py-3 px-4 text-right">İşlemler</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eef1ed]">
                    @forelse($orders as $order)
                        <tr class="hover:bg-[#fafbfa]">
                            <td class="py-3 px-3 text-center">
                                <input
                                    type="checkbox"
                                    value="{{ $order->id }}"
                                    x-model="selectedOrders"
                                    class="order-checkbox rounded border-gray-300 text-brand-600 focus:ring-brand-500 cursor-pointer"
                                >
                            </td>
                            <td class="py-3 px-4 font-mono text-xs font-bold text-brand-900">
                                <a href="{{ route('admin.orders.show', $order) }}" class="hover:underline">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td class="py-3 px-4 text-xs">
                                <p class="font-bold text-[#18201a]">{{ \Illuminate\Support\Carbon::parse($order->delivery_date)->format('d.m.Y') }}</p>
                                <p class="text-[11px] text-[#59645b]">{{ $order->delivery_time_slot }}</p>
                            </td>
                            <td class="py-3 px-4 text-xs">
                                <p class="font-bold text-[#18201a]">{{ $order->recipient_name }}</p>
                                <p class="text-[11px] text-[#59645b] truncate max-w-xs">{{ $order->delivery_district }} ({{ $order->recipient_phone }})</p>
                            </td>
                            <td class="py-3 px-4 text-xs">
                                <p class="font-medium text-[#18201a]">{{ $order->customer_name }}</p>
                                <p class="text-[11px] text-[#59645b]">{{ $order->customer_phone }}</p>
                            </td>
                            <td class="py-3 px-4 text-right font-bold text-[#18201a] whitespace-nowrap">
                                {{ $order->formatted_total }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ $order->payment_status->badgeClasses() }}">
                                    {{ $order->payment_status->label() }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $order->status->badgeClasses() }}">
                                    {{ $order->status->label() }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    {{-- Bölmeli A4 Fiş & Kart Notu Yazdır --}}
                                    <a
                                        href="{{ route('admin.orders.print_a4', $order) }}"
                                        target="_blank"
                                        class="h-8 px-2.5 rounded-lg border border-[#e5e9e4] hover:bg-[#f0f2ef] text-brand-900 text-xs font-semibold inline-flex items-center gap-1 transition"
                                        title="Bölmeli Fiş & Kart Notu Yazdır"
                                    >
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                        <span>Fiş Bas</span>
                                    </a>

                                    <a href="{{ route('admin.orders.show', $order) }}" class="h-8 px-2.5 rounded-lg bg-brand-50 hover:bg-brand-100 text-brand-700 text-xs font-semibold inline-flex items-center transition">
                                        Detay
                                    </a>

                                    <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" onsubmit="return confirm('#{{ $order->order_number }} numaralı siparişi silmek istediğinizden emin misiniz?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="h-8 w-8 rounded-lg hover:bg-rose-brand-50 text-rose-brand-600 inline-flex items-center justify-center transition cursor-pointer" title="Siparişi Sil">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-sm text-[#59645b]">
                                Henüz sipariş bulunmuyor.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="p-4 border-t border-[#e5e9e4]">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
