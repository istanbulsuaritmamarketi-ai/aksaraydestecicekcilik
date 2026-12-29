@extends('layouts.storefront')

@section('title', 'Çiçeğiniz Hazırlandı! — Deste Çiçekçilik')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 sm:py-12">

        {{-- BAŞLIK BÖLÜMÜ --}}
        <div class="text-center space-y-2 mb-8">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Atölyeden Canlı Hazırlık Fotoğrafı</span>
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-brand-900 tracking-tight">
                Çiçeğiniz Özenle Hazırlandı!
            </h1>
            <p class="text-xs sm:text-sm text-muted max-w-xl mx-auto leading-relaxed">
                Deste Çiçekçilik Aksaray atölyemizde siparişiniz usta eller tarafından taze taze hazırlandı ve kuryemize teslim edilerek yola çıktı.
            </p>
        </div>

        {{-- SİPARİŞ ÖZET KARTI --}}
        <div class="bg-surface rounded-2xl border border-line p-4 sm:p-5 mb-6 text-xs grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div>
                <span class="text-muted block">Sipariş No:</span>
                <strong class="text-ink font-mono text-sm">#{{ $order->order_number }}</strong>
            </div>
            <div>
                <span class="text-muted block">Alıcı:</span>
                <strong class="text-ink">{{ $order->recipient_name }}</strong>
            </div>
            <div>
                <span class="text-muted block">Bölge:</span>
                <strong class="text-ink">{{ $order->delivery_district }} / {{ $order->delivery_city }}</strong>
            </div>
            <div>
                <span class="text-muted block">Teslimat Saati:</span>
                <strong class="text-brand-800">{{ $order->delivery_time_slot }}</strong>
            </div>
        </div>

        {{-- HAZIRLANAN ÇİÇEK FOTOĞRAFI VİTRİNİ --}}
        <div class="bg-white rounded-2xl border border-line p-4 sm:p-6 shadow-sm mb-6 space-y-4">
            @if($order->proof_photo_path)
                <div class="relative group rounded-2xl overflow-hidden border border-line bg-stone-50 flex items-center justify-center min-h-[320px]">
                    <img
                        src="{{ $order->proof_photo_url }}"
                        alt="Hazırlanan Çiçek - #{{ $order->order_number }}"
                        class="w-full max-h-[520px] object-contain mx-auto block"
                        loading="eager"
                    >
                    <a
                        href="{{ $order->proof_photo_url }}"
                        target="_blank"
                        class="absolute bottom-3 right-3 px-3 py-1.5 rounded-lg bg-black/75 hover:bg-black text-white text-xs font-semibold backdrop-blur-sm transition flex items-center gap-1.5 shadow-md"
                    >
                        <span>Tam Boyut İncele ↗</span>
                    </a>
                </div>
            @else
                <div class="py-16 text-center space-y-3 bg-surface rounded-xl border border-dashed border-line">
                    <div class="text-4xl">🌷</div>
                    <h3 class="text-sm font-bold text-ink">Çiçeğiniz Atölyede Hazırlanıyor</h3>
                    <p class="text-xs text-muted max-w-md mx-auto">
                        Ustam buketinizi şu anda özenle hazırlıyor. Fotoğraf çekildiğinde bu ekranda anında görünecektir.
                    </p>
                </div>
            @endif

            {{-- Çiçek Kart Notu Önizlemesi --}}
            @if($order->card_note)
                <div class="p-4 rounded-xl bg-[#faf6ed] border border-[#e9dec9] text-[#422e1b] space-y-1">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-[#8c7355]">
                        💌 Bukete İliştirilen Kart Notunuz:
                    </div>
                    <p class="font-serif italic text-xs sm:text-sm leading-relaxed">
                        "{{ $order->card_note }}"
                    </p>
                    <div class="text-right text-[11px] font-sans font-semibold text-[#6e543e]">
                        — {{ $order->display_sender_name }}
                    </div>
                </div>
            @endif
        </div>

        {{-- CANLI TAKİP & İLETİŞİM AKSİYONLARI --}}
        <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 shadow-sm mb-6 text-center space-y-4">
            <div class="space-y-1">
                <h3 class="text-sm font-bold text-ink">Kuryemiz Dağıtımda</h3>
                <p class="text-xs text-muted max-w-md mx-auto">
                    Çiçeğiniz Aksaray içi özel korumalı kuryemizle yola çıktı. Teslimat durumunu anlık olarak takip edebilirsiniz.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
                <a
                    href="{{ route('checkout.track', $order->order_number) }}"
                    class="w-full sm:w-auto h-12 px-6 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-sm transition flex items-center justify-center gap-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    <span>Canlı Sipariş Takip Ekranına Git</span>
                </a>

                @php
                    $cleanWhatsApp = preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412');
                    $waMsg = "Merhaba, #" . $order->order_number . " numaralı çiçeğimin fotoğrafını gördüm, elinize sağlık! Teslimat hakkında bilgi alabilir miyim?";
                @endphp
                <a
                    href="https://wa.me/{{ \App\Support\Telefon::wa($cleanWhatsApp) }}?text={{ urlencode($waMsg) }}"
                    target="_blank"
                    rel="noopener"
                    class="w-full sm:w-auto h-12 px-6 rounded-xl bg-[#25D366] hover:bg-[#20ba5a] text-white text-xs font-bold transition shadow-sm flex items-center justify-center gap-2"
                >
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.299.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.087-.179.182-.077.357.101.174.449.741.964 1.2.662.59 1.221.773 1.394.86.173.087.275.072.376-.043.101-.116.433-.506.549-.68.116-.173.231-.144.39-.087s1.011.477 1.184.564.289.13.332.202c.043.073.043.419-.101.824z"/></svg>
                    <span>WhatsApp'tan Yaz</span>
                </a>
            </div>
        </div>

    </div>
@endsection
