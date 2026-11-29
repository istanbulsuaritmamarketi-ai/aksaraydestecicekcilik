@extends('layouts.storefront')

@section('title', 'Hesabım — ' . ($siteSettings['site_name'] ?? 'Deste Çiçekçilik'))

@section('content')
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-line">
            <div>
                <h1 class="text-2xl font-bold text-ink">Hoş geldiniz, {{ $user->name }}</h1>
                <p class="text-sm text-muted mt-1">{{ $user->phone ?: $user->email }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('checkout.track') }}" class="h-10 px-4 rounded-lg bg-surface hover:bg-brand-50 border border-line text-sm font-semibold text-ink inline-flex items-center transition">
                    Sipariş Sorgula
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="h-10 px-4 rounded-lg border border-line hover:border-rose-brand-600/40 text-sm font-semibold text-rose-brand-600 transition cursor-pointer">
                        Güvenli Çıkış
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="rounded-xl border border-line bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-muted">Aktif Siparişler</p>
                <p class="text-2xl font-bold text-ink mt-2">{{ $activeOrdersCount }}</p>
                <p class="text-xs text-muted mt-1">Hazırlık ve dağıtım aşamasındaki siparişleriniz</p>
            </div>
            <div class="rounded-xl border border-line bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-muted">Toplam Sipariş</p>
                <p class="text-2xl font-bold text-ink mt-2">{{ $totalOrdersCount }}</p>
                <p class="text-xs text-muted mt-1">Geçmiş ve güncel tüm siparişleriniz</p>
            </div>
            <div class="rounded-xl border border-line bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-muted">Hesap Türü</p>
                <p class="text-2xl font-bold text-brand-600 mt-2">{{ $user->role->label() }}</p>
                <p class="text-xs text-muted mt-1">{{ $siteSettings['city'] ?? 'Aksaray' }} — {{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }}</p>
            </div>
        </div>

        {{-- Sipariş Geçmişi Listesi --}}
        <div class="rounded-2xl border border-line bg-white overflow-hidden">
            <div class="px-5 py-4 border-b border-line flex items-center justify-between">
                <h2 class="text-sm font-bold text-ink">Siparişlerim</h2>
                <span class="text-xs text-muted">{{ $totalOrdersCount }} kayıt</span>
            </div>

            @if($orders->isEmpty())
                <div class="p-8 text-center space-y-3">
                    <p class="text-sm text-muted">Henüz hesabınıza kayıtlı bir sipariş bulunmuyor.</p>
                    <a href="{{ route('home') }}" class="inline-flex items-center justify-center h-10 px-5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition">
                        Çiçekleri İncele
                    </a>
                </div>
            @else
                <div class="divide-y divide-line">
                    @foreach($orders as $order)
                        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-surface/60 transition">
                            <div class="space-y-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono font-bold text-sm text-brand-900">#{{ $order->order_number }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $order->status->badgeClasses() }}">
                                        {{ $order->status->label() }}
                                    </span>
                                    <span class="text-xs text-muted">{{ $order->created_at->format('d.m.Y H:i') }}</span>
                                </div>
                                <p class="text-xs text-ink font-medium truncate">
                                    {{ $order->items->pluck('product_name')->implode(', ') ?: 'Çiçek Siparişi' }}
                                </p>
                                <p class="text-xs text-muted">
                                    Alıcı: <strong class="text-ink">{{ $order->recipient_name }}</strong> ({{ $order->delivery_district }})
                                </p>
                            </div>

                            <div class="flex items-center justify-between sm:justify-end gap-4 shrink-0">
                                <span class="font-bold text-sm text-ink">{{ $order->formatted_total }}</span>
                                <a href="{{ route('checkout.track', $order->order_number) }}" class="h-9 px-3.5 rounded-lg bg-brand-50 hover:bg-brand-600 text-brand-700 hover:text-white text-xs font-bold inline-flex items-center transition">
                                    Canlı Takip ↗
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
