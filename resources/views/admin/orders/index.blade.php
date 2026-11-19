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
                    placeholder="Örn: DST-2026..., Yunus..."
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

    {{-- Siparişler Tablosu --}}
    <div class="bg-white rounded-xl border border-[#e5e9e4] overflow-hidden">
        <div class="p-4 border-b border-[#e5e9e4] flex items-center justify-between">
            <h2 class="text-sm font-bold text-[#18201a]">
                Tüm Siparişler
                @if($orders->total() > 0)
                    <span class="text-xs font-normal text-[#59645b]">({{ $orders->total() }} sipariş)</span>
                @endif
            </h2>
            <span class="text-xs text-[#59645b]">A4 Fiş &amp; Kart Notu Baskısı Desteklenir</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#f7f9f6] text-xs font-semibold text-[#59645b] border-b border-[#e5e9e4]">
                    <tr>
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
                                    {{-- A4 Fiş & Kart Notu Yazdır --}}
                                    <a
                                        href="{{ route('admin.orders.print_a4', $order) }}"
                                        target="_blank"
                                        class="h-8 px-2.5 rounded-lg border border-[#e5e9e4] hover:bg-[#f0f2ef] text-brand-900 text-xs font-semibold inline-flex items-center gap-1 transition"
                                        title="A4 Fiş & Kart Notu Yazdır"
                                    >
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24-1.026-.541-2.09-.91-3.176C5.062 8.44 4.5 6.75 4.5 6.75s1.69 0 3.903.81c1.086.369 2.15.67 3.176.91m0 0a30.06 30.06 0 0 1 8.841-2.12c.328 1.107.58 2.247.747 3.41M11.579 8.47c-.24 1.026-.541 2.09-.91 3.176m0 0a30.06 30.06 0 0 0-8.841 2.12c.328 1.107.58 2.247.747 3.41m8.094-5.53a30.06 30.06 0 0 1 8.841 2.12c-.328 1.107-.58 2.247-.747 3.41m-8.094-5.53c.24-1.026.541-2.09.91-3.176M6 18h12M6 21h12"/></svg>
                                        <span>A4 Yazdır</span>
                                    </a>

                                    <a href="{{ route('admin.orders.show', $order) }}" class="h-8 px-2.5 rounded-lg bg-brand-50 hover:bg-brand-100 text-brand-700 text-xs font-semibold inline-flex items-center transition">
                                        Detay
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-sm text-[#59645b]">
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
