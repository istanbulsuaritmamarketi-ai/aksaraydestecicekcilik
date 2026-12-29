@extends('layouts.storefront')

@section('title', 'İletişim & Atölye Adresi — Deste Çiçekçilik Aksaray')
@section('meta_description', ($siteSettings['site_name'] ?? 'Deste Çiçekçilik') . ' iletişim bilgileri, atölye adresi, telefon ve WhatsApp sipariş hattı.')

@section('content')
<div class="bg-surface py-8 border-b border-line">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-muted mb-3 font-medium">
            <a href="{{ route('home') }}" class="hover:text-ink">Ana Sayfa</a>
            <span>/</span>
            <span class="text-brand-700 font-semibold">İletişim &amp; Künye</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-ink font-display">İletişim &amp; Atölyemiz</h1>
@satisacik
        <p class="text-xs sm:text-sm text-muted mt-1">Aksaray Merkez'de taze çiçek atölyemiz ve hızlı sipariş hattımız</p>
@else
        <p class="text-xs sm:text-sm text-muted mt-1">Aksaray Merkez'de taze çiçek atölyemiz ve iletişim bilgilerimiz</p>
@endsatisacik
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- İletişim Bilgileri Kartları --}}
        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-line p-6 shadow-xs">
                <span class="text-xs font-bold uppercase tracking-wider text-leaf-500">Atölye &amp; Mağaza</span>
                <h3 class="text-base font-bold text-ink mt-1">{{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }}</h3>
                <p class="text-xs text-muted mt-2 leading-relaxed">
                    {{ $siteSettings['address'] ?? 'Taşpazar Mah. Atatürk Bulvarı No:42/A, Merkez / Aksaray' }}
                </p>
                <div class="mt-4 pt-4 border-t border-line/60 flex items-center justify-between text-xs">
                    <span class="text-muted">Çalışma Saatleri:</span>
                    <span class="font-bold text-ink">{{ $siteSettings['working_hours'] ?? 'Her Gün 08:30 – 22:00' }}</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-line p-6 shadow-xs">
                <span class="text-xs font-bold uppercase tracking-wider text-leaf-500">Doğrudan Hatlar</span>
                <div class="mt-3 space-y-3">
                    <a
                        href="tel:{{ preg_replace('/\D/', '', $siteSettings['phone'] ?? '05412158412') }}"
                        class="flex items-center gap-3 p-3 rounded-xl bg-surface hover:bg-brand-50 border border-line transition group"
                    >
                        <div class="w-9 h-9 rounded-lg bg-brand-600 text-white flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] text-muted block">Hemen Ara</span>
                            <span class="text-xs font-bold text-ink group-hover:text-brand-700 font-mono">{{ $siteSettings['phone'] ?? '+90 541 215 84 12' }}</span>
                        </div>
                    </a>

@satisacik
                    <a
                        href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412')) }}?text={{ urlencode('Merhaba, çiçek siparişi hakkında görüşmek istiyorum.') }}"
                        target="_blank"
                        rel="noopener"
                        class="flex items-center gap-3 p-3 rounded-xl bg-leaf-500/10 hover:bg-leaf-500/20 border border-leaf-500/30 transition group"
                    >
                        <div class="w-9 h-9 rounded-lg bg-leaf-500 text-white flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] text-muted block">WhatsApp 7/24</span>
                            <span class="text-xs font-bold text-ink group-hover:text-leaf-500 font-mono">+90 541 215 84 12</span>
                        </div>
                    </a>
@else
                    <a
                        href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412')) }}?text={{ urlencode('Merhaba, ürünleriniz hakkında bilgi almak istiyorum.') }}"
                        target="_blank"
                        rel="noopener"
                        class="flex items-center gap-3 p-3 rounded-xl bg-leaf-500/10 hover:bg-leaf-500/20 border border-leaf-500/30 transition group"
                    >
                        <div class="w-9 h-9 rounded-lg bg-leaf-500 text-white flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] text-muted block">WhatsApp Bilgi Hattı</span>
                            <span class="text-xs font-bold text-ink group-hover:text-leaf-500 font-mono">{{ $siteSettings['phone'] ?? '+90 541 215 84 12' }}</span>
                        </div>
                    </a>
@endsatisacik
                </div>
            </div>
        </div>

        {{-- Harita ve Konum Görsel Alanı --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-line p-6 shadow-xs flex flex-col justify-between">
            <div>
@satisacik
                <h3 class="text-base font-bold text-ink">Aksaray Şehir Haritası &amp; Teslimat Merkezi</h3>
                <p class="text-xs text-muted mt-1 leading-relaxed">
                    Atölyemiz Aksaray'ın merkezinde, Taşpazar Mahallesi Atatürk Bulvarı üzerindedir. Tüm merkez mahallelere kuryelerimiz ortalama 45 dakika içerisinde ulaşmaktadır.
                </p>
@else
                <h3 class="text-base font-bold text-ink">Aksaray Şehir Haritası &amp; Atölye Konumu</h3>
                <p class="text-xs text-muted mt-1 leading-relaxed">
                    Atölyemiz Aksaray'ın merkezinde, Taşpazar Mahallesi Atatürk Bulvarı üzerindedir. Ürünlerimizi yerinde görmek için atölyemizi ziyaret edebilirsiniz.
                </p>
@endsatisacik

            @if(!empty($siteSettings['google_maps_embed']))
                <div class="mt-4 rounded-xl overflow-hidden border border-line aspect-video bg-surface shadow-xs">
                    <iframe
                        src="{{ $siteSettings['google_maps_embed'] }}"
                        class="w-full h-full border-0"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Deste Çiçekçilik Aksaray Harita Konumu"
                    ></iframe>
                </div>
            @else
                <div class="mt-4 rounded-xl overflow-hidden border border-line aspect-video bg-surface flex flex-col items-center justify-center p-6 text-center">
                    <div class="w-12 h-12 rounded-full bg-brand-100 text-brand-700 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                    </div>
                    <h4 class="text-sm font-bold text-ink">{{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }} — {{ $siteSettings['city'] ?? 'Aksaray' }}</h4>
                    <p class="text-xs text-muted mt-1 max-w-md">
                        {{ $siteSettings['address'] ?? 'Taşpazar Mah. Atatürk Bulvarı No:42/A, Aksaray' }}
                    </p>
                    <a
                        href="{{ $siteSettings['google_maps_url'] ?? 'https://maps.google.com/?q=Deste+Cicekcilik+Aksaray' }}"
                        target="_blank"
                        rel="noopener"
                        class="mt-4 px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition inline-flex items-center gap-2"
                    >
                        Google Haritalarda Aç
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25"/></svg>
                    </a>
                </div>
            @endif
            </div>

@satisacik
            <div class="mt-6 pt-4 border-t border-line/60 grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                <div class="p-2">
                    <span class="text-[10px] text-muted block">Merkez Teslimat</span>
                    <span class="text-xs font-bold text-brand-700">45 – 60 Dk</span>
                </div>
                <div class="p-2">
                    <span class="text-[10px] text-muted block">Fotoğraf Onayı</span>
                    <span class="text-xs font-bold text-brand-700">Yola Çıkmadan</span>
                </div>
                <div class="p-2">
                    <span class="text-[10px] text-muted block">Ödeme Kolaylığı</span>
                    <span class="text-xs font-bold text-brand-700">Online &amp; Kapıda</span>
                </div>
                <div class="p-2">
                    <span class="text-[10px] text-muted block">Tazelik</span>
                    <span class="text-xs font-bold text-brand-700">%100 Garanti</span>
                </div>
            </div>
@endsatisacik
        </div>
    </div>
</div>
@endsection
