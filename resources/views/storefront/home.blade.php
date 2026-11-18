@extends('layouts.storefront')

@section('content')
    {{-- Kampanya Odaklı Vitrin Çerçevesi (Faz 1 Temel İskelet) --}}
    <section class="bg-surface border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-7 space-y-5">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-50 border border-brand-200 text-brand-700 text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-leaf-500"></span>
                        <span>{{ $siteSettings['city'] ?? 'Aksaray' }} İçi Günlük Taze Çiçek Teslimatı</span>
                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight text-ink leading-[1.15]">
                        Taze çiçek, aynı gün özenli teslimat.
                    </h1>

                    <p class="text-base text-muted max-w-xl leading-relaxed">
                        {{ $siteSettings['site_owner'] ?? 'Deste Çiçekçilik Yunus Kargın' }} atölyesinde günlük hazırlanan gül buketleri, orkideler ve özel aranjmanlar. Kuryeye çıkmadan önce hazırlanan çiçeğin fotoğrafını görüp onaylayın.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a
                            href="https://wa.me/{{ $siteSettings['whatsapp_number'] ?? '905412158412' }}"
                            target="_blank"
                            rel="noopener"
                            class="h-11 px-6 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold inline-flex items-center gap-2 transition"
                        >
                            <span>WhatsApp ile İletişim</span>
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                        </a>
                        @guest
                            <a href="{{ route('login') }}" class="h-11 px-5 rounded-lg border border-line bg-white hover:border-brand-600/40 text-sm font-semibold text-ink inline-flex items-center transition">
                                Üye Girişi
                            </a>
                        @endguest
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-2xl bg-white border border-line p-6 space-y-4">
                        <div class="flex items-center justify-between border-b border-line pb-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-brand-600">Deste Güvencesi</span>
                            <span class="text-xs font-semibold text-rose-brand-600 bg-rose-brand-50 px-2.5 py-0.5 rounded-md">Fotoğraf Onaylı</span>
                        </div>
                        <ul class="space-y-3 text-sm text-ink">
                            <li class="flex items-start gap-3">
                                <span class="w-5 h-5 rounded-full bg-brand-50 text-brand-600 inline-flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 5 5L20 7"/></svg>
                                </span>
                                <span>Aksaray içi aynı gün planlı teslimat</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-5 h-5 rounded-full bg-brand-50 text-brand-600 inline-flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 5 5L20 7"/></svg>
                                </span>
                                <span>Sipariş kuryeye verilmeden önce canlı fotoğraf onayı</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-5 h-5 rounded-full bg-brand-50 text-brand-600 inline-flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 5 5L20 7"/></svg>
                                </span>
                                <span>Üyelik zorunluluğu olmadan hızlı sipariş akışı</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Katalog Alanı (Faz 8'de gerçek katalog PDF'inden doldurulacak) --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="rounded-2xl border border-dashed border-line bg-surface p-8 text-center max-w-2xl mx-auto space-y-2">
            <p class="text-xs font-bold uppercase tracking-wider text-brand-600">Katalog Hazırlık Durumu</p>
            <h2 class="text-xl font-bold text-ink">Ürün kataloğu yakında yayında</h2>
            <p class="text-sm text-muted">
                Faz 1 çekirdek kurulumu tamamlandı. Gerçek Deste Çiçekçilik ürün ve görselleri planlandığı gibi Faz 8 aşamasında doğrudan katalogdan aktarılacaktır.
            </p>
        </div>
    </section>
@endsection
