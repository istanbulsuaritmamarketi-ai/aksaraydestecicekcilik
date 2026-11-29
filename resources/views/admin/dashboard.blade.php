@extends('layouts.admin')

@section('title', 'Genel Bakış — Deste Çiçekçilik Yönetim')
@section('page_title', 'Yönetim Paneli — Atölye Operasyon Merkezi')

@section('content')
<div class="space-y-8">

    {{-- Üst Hoş Geldiniz & Hızlı Kısayol Başlığı --}}
    <div class="bg-gradient-to-r from-brand-900 via-brand-800 to-brand-900 rounded-3xl p-6 sm:p-8 text-white shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-1.5">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-300">Aksaray Canlı Atölye Sistemi</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                Hoş Geldiniz, {{ auth()->user()->name ?? 'Yönetici' }}
            </h1>
            <p class="text-xs sm:text-sm text-white/70 max-w-xl">
                Deste Çiçekçilik operasyon merkezindesiniz. Sipariş akışını, atölye hazırlıklarını, kurye dağıtımlarını ve mezat stoklarını buradan anlık olarak yönetebilirsiniz.
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0 flex-wrap sm:flex-nowrap">
            <a
                href="{{ route('craftsman.index') }}"
                target="_blank"
                class="h-11 px-4.5 rounded-xl bg-leaf-500 hover:bg-leaf-600 text-brand-950 font-bold text-xs transition inline-flex items-center gap-2 shadow-sm"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0 1 12 15a9.065 9.065 0 0 1-6.23-.693L5 14.5m14.8.8 1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0 1 12 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5"/></svg>
                <span>Usta KDS Ekranı</span>
            </a>

            <a
                href="{{ route('home') }}"
                target="_blank"
                class="h-11 px-4 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-xs transition inline-flex items-center gap-2 border border-white/10"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                <span>Canlı Vitrin</span>
            </a>
        </div>
    </div>

    {{-- 4 Ana Metrik Kartı (KPIs) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        {{-- 1. Bugünün Cirosu & Sipariş --}}
        <div class="bg-white rounded-2xl border border-line p-5 shadow-xs flex items-center justify-between gap-4">
            <div class="space-y-1">
                <span class="text-xs font-semibold text-muted uppercase tracking-wider block">Bugünkü Ciro</span>
                <p class="text-xl sm:text-2xl font-extrabold text-ink">
                    {{ number_format($todayRevenue, 2, ',', '.') }} ₺
                </p>
                <p class="text-xs text-brand-700 font-bold flex items-center gap-1">
                    <span>{{ $todayOrdersCount }}</span>
                    <span class="font-normal text-muted">sipariş bugün</span>
                </p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            </div>
        </div>

        {{-- 2. Atölye Hazırlığı & Canlı Fotoğraf --}}
        <div class="bg-white rounded-2xl border border-line p-5 shadow-xs flex items-center justify-between gap-4">
            <div class="space-y-1">
                <span class="text-xs font-semibold text-muted uppercase tracking-wider block">Atölyede Hazırlanan</span>
                <p class="text-xl sm:text-2xl font-extrabold text-ink">
                    {{ $preparingOrdersCount + $photoReviewOrdersCount }}
                </p>
                <p class="text-xs text-amber-700 font-semibold flex items-center gap-1.5">
                    <span>{{ $preparingOrdersCount }} Hazırlıkta</span>
                    <span>•</span>
                    <span class="{{ $photoReviewOrdersCount > 0 ? 'text-rose-600 font-bold animate-pulse' : '' }}">{{ $photoReviewOrdersCount }} Fotoğrafı Eklendi</span>
                </p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z"/><circle cx="12" cy="13" r="3.75"/></svg>
            </div>
        </div>

        {{-- 3. Kuryede & Dağıtımda --}}
        <div class="bg-white rounded-2xl border border-line p-5 shadow-xs flex items-center justify-between gap-4">
            <div class="space-y-1">
                <span class="text-xs font-semibold text-muted uppercase tracking-wider block">Kuryede Dağıtımda</span>
                <p class="text-xl sm:text-2xl font-extrabold text-ink">
                    {{ $onDeliveryOrdersCount }}
                </p>
                <p class="text-xs text-muted flex items-center gap-1">
                    <span class="font-bold text-emerald-700">{{ $deliveredTodayCount }}</span>
                    <span>sipariş bugün teslim edildi</span>
                </p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.25V3.375c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v10.875"/></svg>
            </div>
        </div>

        {{-- 4. Bu Ayki Toplam Ciro --}}
        <div class="bg-white rounded-2xl border border-line p-5 shadow-xs flex items-center justify-between gap-4">
            <div class="space-y-1">
                <span class="text-xs font-semibold text-muted uppercase tracking-wider block">Bu Ayki Ciro ({{ \Illuminate\Support\Carbon::now()->locale('tr')->translatedFormat('F') }})</span>
                <p class="text-xl sm:text-2xl font-extrabold text-ink">
                    {{ number_format($monthRevenue, 2, ',', '.') }} ₺
                </p>
                <p class="text-xs text-muted flex items-center gap-1">
                    <span class="font-bold text-ink">{{ $monthOrdersCount }}</span>
                    <span>sipariş (Toplam: {{ $totalOrdersCount }})</span>
                </p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/></svg>
            </div>
        </div>

    </div>

    {{-- Kritik Operasyonel Bildirimler (Fotoğraf Onayı / Havale Bekleyenler) --}}
    @if($urgentPhotoReviews->isNotEmpty() || $unpaidBankTransfers > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @if($urgentPhotoReviews->isNotEmpty())
                <div class="bg-amber-50/70 border border-amber-200 rounded-2xl p-4.5 flex items-start gap-3.5">
                    <span class="w-8 h-8 rounded-xl bg-amber-500 text-white flex items-center justify-center font-bold text-sm shrink-0 mt-0.5">📸</span>
                    <div class="space-y-1 min-w-0 flex-1">
                        <h4 class="text-xs font-bold text-amber-950 uppercase tracking-wider">
                            Fotoğrafı Eklenen &amp; Hazırlanan Siparişler ({{ $urgentPhotoReviews->count() }})
                        </h4>
                        <p class="text-xs text-amber-900 leading-relaxed">
                            Atölyede çiçeği hazırlanıp fotoğrafı yüklenen ve kurye teslimine hazır siparişler:
                        </p>
                        <div class="flex items-center gap-2 pt-1 flex-wrap">
                            @foreach($urgentPhotoReviews as $ur)
                                <a
                                    href="{{ route('admin.orders.show', $ur) }}"
                                    class="px-2.5 py-1 rounded-lg bg-white border border-amber-300 text-xs font-bold text-amber-950 hover:bg-amber-100 transition inline-flex items-center gap-1"
                                >
                                    <span>#{{ $ur->order_number }}</span>
                                    <span class="text-muted font-normal">({{ $ur->recipient_name }})</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            @if($unpaidBankTransfers > 0)
                <div class="bg-blue-50/70 border border-blue-200 rounded-2xl p-4.5 flex items-start gap-3.5">
                    <span class="w-8 h-8 rounded-xl bg-blue-600 text-white flex items-center justify-center font-bold text-sm shrink-0 mt-0.5">💳</span>
                    <div class="space-y-1 min-w-0 flex-1">
                        <h4 class="text-xs font-bold text-blue-950 uppercase tracking-wider">
                            Havale / EFT Onayı Bekleyenler ({{ $unpaidBankTransfers }})
                        </h4>
                        <p class="text-xs text-blue-900 leading-relaxed">
                            Banka hesabınıza gelen EFT/Havale kontrol edilip sipariş onaylanmalıdır.
                        </p>
                        <a
                            href="{{ route('admin.orders.index', ['payment_status' => 'pending']) }}"
                            class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-700 hover:text-blue-900 hover:underline pt-1"
                        >
                            <span>Ödeme Bekleyen Siparişleri İncele →</span>
                        </a>
                    </div>
                </div>
            @endif
        </div>
    @endif

    {{-- Son Siparişler Tablosu --}}
    <div class="bg-white rounded-3xl border border-line shadow-xs overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-line flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-base font-extrabold text-ink">Son Siparişler &amp; Canlı Akış</h3>
                <p class="text-xs text-muted mt-0.5">Mağazanıza gelen en son çiçek siparişleri ve anlık durumları</p>
            </div>

            <a
                href="{{ route('admin.orders.index') }}"
                class="px-4 py-2 rounded-xl border border-line hover:bg-surface text-xs font-bold text-ink transition inline-flex items-center gap-1.5 self-start sm:self-auto"
            >
                <span>Tüm Siparişleri Gör ({{ $totalOrdersCount }})</span>
                <svg class="w-4 h-4 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-surface/70 border-b border-line text-muted uppercase tracking-wider text-[11px] font-bold">
                        <th class="py-3 px-5">Sipariş No &amp; Tarih</th>
                        <th class="py-3 px-5">Müşteri / Alıcı</th>
                        <th class="py-3 px-5">Teslimat Bilgisi</th>
                        <th class="py-3 px-5">Tutar &amp; Ödeme</th>
                        <th class="py-3 px-5">Durum</th>
                        <th class="py-3 px-5 text-right">Aksiyonlar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($recentOrders as $order)
                        <tr class="hover:bg-surface/50 transition">
                            <td class="py-4 px-5">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-extrabold text-brand-900 hover:text-brand-600 block">
                                    {{ $order->order_number }}
                                </a>
                                <span class="text-[11px] text-muted">{{ $order->created_at->format('d.m.Y H:i') }}</span>
                            </td>
                            <td class="py-4 px-5">
                                <span class="font-bold text-ink block">{{ $order->customer_name }}</span>
                                <span class="text-[11px] text-muted">Alıcı: {{ $order->recipient_name }}</span>
                            </td>
                            <td class="py-4 px-5">
                                <span class="font-semibold text-ink block">{{ $order->delivery_district ?? 'Aksaray Merkez' }}</span>
                                <span class="text-[11px] text-brand-700 font-bold">
                                    {{ $order->delivery_date ? $order->delivery_date->format('d.m.Y') : 'Aynı Gün' }}
                                    @if($order->delivery_time_slot)
                                        <span class="text-muted font-normal">({{ $order->delivery_time_slot }})</span>
                                    @endif
                                </span>
                            </td>
                            <td class="py-4 px-5">
                                <span class="font-extrabold text-ink block">{{ number_format($order->total_amount, 2, ',', '.') }} ₺</span>
                                <span class="text-[10px] text-muted">{{ $order->payment_method->label() }}</span>
                            </td>
                            <td class="py-4 px-5">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold border {{ $order->status->badgeClasses() }}">
                                    {{ $order->status->label() }}
                                </span>
                            </td>
                            <td class="py-4 px-5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a
                                        href="{{ route('admin.orders.show', $order) }}"
                                        class="px-2.5 py-1 rounded-lg bg-surface hover:bg-brand-50 border border-line text-xs font-bold text-brand-800 transition"
                                    >
                                        İncele
                                    </a>
                                    <a
                                        href="{{ route('admin.orders.print_a4', $order) }}"
                                        target="_blank"
                                        title="A4 Fiş & Kart Yazdır"
                                        class="p-1.5 rounded-lg border border-line hover:bg-surface text-muted hover:text-ink transition"
                                    >
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24-1.22.61-2.33 1.83-2.33h7.9c1.22 0 2.07 1.11 1.83 2.33l-1.05 5.34a2 2 0 0 1-1.96 1.63H9.73a2 2 0 0 1-1.96-1.63l-1.05-5.34Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-xs text-muted">
                                Henüz sipariş bulunmuyor. Yeni siparişler geldikçe burada listelenecektir.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Alt İki Kolon: Katalog & Mezat Durumu + Hızlı Kısayollar --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        {{-- Sol Kolon: Atölye Mezat & Katalog Durumu (7 Kolon) --}}
        <div class="lg:col-span-7 bg-white rounded-3xl border border-line p-5 sm:p-6 shadow-xs space-y-5">
            <h3 class="text-sm font-bold text-ink uppercase tracking-wider border-b border-line pb-3 flex items-center justify-between">
                <span>Atölye &amp; Mezat Durumu</span>
                <span class="text-xs font-semibold text-brand-700">Aksaray Mezat</span>
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Kendi Buketini Tasarla Mezat Stoğu --}}
                <div class="p-4 rounded-2xl bg-surface/70 border border-line/70 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-ink">Buket Mezat Stoğu</span>
                        <span class="w-6 h-6 rounded-lg bg-brand-100 text-brand-800 text-xs font-bold flex items-center justify-center">✂️</span>
                    </div>
                    <p class="text-xl font-extrabold text-brand-900">{{ $bouquetItemCount }} Malzeme</p>
                    <p class="text-[11px] text-muted">
                        Çiçekler, dolgular, kurdeleler. Minimum dal şartı: <strong class="text-brand-800">{{ $minBouquetStems }} dal</strong>.
                    </p>
                    <a href="{{ route('admin.custom_bouquet.index') }}" class="text-xs font-bold text-brand-700 hover:underline inline-block pt-1">
                        Mezat Malzemelerini Yönet →
                    </a>
                </div>

                {{-- Hazır Çiçek & Ürün Kataloğu --}}
                <div class="p-4 rounded-2xl bg-surface/70 border border-line/70 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-ink">Vitrin Ürün Kataloğu</span>
                        <span class="w-6 h-6 rounded-lg bg-leaf-100 text-leaf-800 text-xs font-bold flex items-center justify-center">🌹</span>
                    </div>
                    <p class="text-xl font-extrabold text-brand-900">{{ $productCount }} Ürün</p>
                    <p class="text-[11px] text-muted">
                        Vazo, kutu, orkide ve isteme çiçekleri WebP fotoğraflarla yayında.
                    </p>
                    <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-brand-700 hover:underline inline-block pt-1">
                        Ürünleri ve Fiyatları Yönet →
                    </a>
                </div>

                {{-- Müşteri Yorumları & Google Puanı --}}
                <div class="p-4 rounded-2xl bg-surface/70 border border-line/70 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-ink">Müşteri Yorumları</span>
                        <span class="w-6 h-6 rounded-lg bg-amber-100 text-amber-800 text-xs font-bold flex items-center justify-center">⭐</span>
                    </div>
                    <p class="text-xl font-extrabold text-brand-900">{{ $totalReviewsCount }} Yorum</p>
                    <p class="text-[11px] text-muted">
                        @if($pendingReviewsCount > 0)
                            <span class="text-rose-600 font-bold">{{ $pendingReviewsCount }} yeni yorum onay bekliyor!</span>
                        @else
                            Google &amp; site içi tüm yorumlar onaylı ve vitrinde yayında.
                        @endif
                    </p>
                    <a href="{{ route('admin.reviews.index') }}" class="text-xs font-bold text-brand-700 hover:underline inline-block pt-1">
                        Yorumları ve Google Senkronunu Aç →
                    </a>
                </div>

                {{-- Kayıtlı Müşteri Portalı --}}
                <div class="p-4 rounded-2xl bg-surface/70 border border-line/70 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-ink">Kayıtlı Müşteriler</span>
                        <span class="w-6 h-6 rounded-lg bg-blue-100 text-blue-800 text-xs font-bold flex items-center justify-center">👤</span>
                    </div>
                    <p class="text-xl font-extrabold text-brand-900">{{ $customerCount }} Müşteri</p>
                    <p class="text-[11px] text-muted">
                        SMS/Telefon ile tek adımda kayıt olan yerel Aksaray müşterileri.
                    </p>
                    <span class="text-[11px] text-emerald-700 font-bold inline-block pt-1">
                        ✓ Müşteri Paneli Aktif
                    </span>
                </div>
            </div>
        </div>

        {{-- Sağ Kolon: Hızlı Operasyonel Kısayollar (5 Kolon) --}}
        <div class="lg:col-span-5 bg-white rounded-3xl border border-line p-5 sm:p-6 shadow-xs space-y-4">
            <h3 class="text-sm font-bold text-ink uppercase tracking-wider border-b border-line pb-3">
                Hızlı Operasyon Kısayolları
            </h3>

            <div class="space-y-2.5">
                <a
                    href="{{ route('craftsman.index') }}"
                    target="_blank"
                    class="p-3.5 rounded-2xl border border-line hover:border-brand-300 hover:bg-brand-50/30 transition flex items-center justify-between group"
                >
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-leaf-100 text-leaf-800 flex items-center justify-center font-bold text-sm">✂️</span>
                        <div>
                            <p class="text-xs font-bold text-ink group-hover:text-brand-900 transition">Usta KDS Ekranı (Atölye)</p>
                            <p class="text-[11px] text-muted">Çiçek hazırlama, fotoğraf yükleme ve kurye çıkışı</p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-muted group-hover:text-brand-700 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                </a>

                <a
                    href="{{ route('admin.prices.index') }}"
                    class="p-3.5 rounded-2xl border border-line hover:border-brand-300 hover:bg-brand-50/30 transition flex items-center justify-between group"
                >
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-sm">📈</span>
                        <div>
                            <p class="text-xs font-bold text-ink group-hover:text-brand-900 transition">Özel Gün Toplu Fiyatlandırma</p>
                            <p class="text-[11px] text-muted">Sevgililer Günü, Anneler Günü tek tıkla % artış ve geri alma</p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-muted group-hover:text-brand-700 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                </a>

                <a
                    href="{{ route('admin.regions.index') }}"
                    class="p-3.5 rounded-2xl border border-line hover:border-brand-300 hover:bg-brand-50/30 transition flex items-center justify-between group"
                >
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-blue-100 text-blue-800 flex items-center justify-center font-bold text-sm">📍</span>
                        <div>
                            <p class="text-xs font-bold text-ink group-hover:text-brand-900 transition">Aksaray Teslimat Bölgeleri</p>
                            <p class="text-[11px] text-muted">Merkez, TOKİ, ASÜ, OSB ve Sultanhanı kurye ücretleri</p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-muted group-hover:text-brand-700 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                </a>

                <a
                    href="{{ route('admin.settings.index') }}"
                    class="p-3.5 rounded-2xl border border-line hover:border-brand-300 hover:bg-brand-50/30 transition flex items-center justify-between group"
                >
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-gray-100 text-gray-800 flex items-center justify-center font-bold text-sm">⚙️</span>
                        <div>
                            <p class="text-xs font-bold text-ink group-hover:text-brand-900 transition">Mağaza &amp; İletişim Ayarları</p>
                            <p class="text-[11px] text-muted">WhatsApp numarası, IBAN bilgisi, vergi ve sosyal medya</p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-muted group-hover:text-brand-700 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                </a>
            </div>
        </div>

    </div>

</div>
@endsection
