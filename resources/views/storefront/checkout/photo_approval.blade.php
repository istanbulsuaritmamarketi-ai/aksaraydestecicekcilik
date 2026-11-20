@extends('layouts.storefront')

@section('title', 'Çiçeğiniz Hazırlandı! Fotoğraf Onayı — Deste Çiçekçilik')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 sm:py-12">

        {{-- BİLGİLENDİRME / BAŞARI ALERTLERİ --}}
        @if(session('approval_status'))
            <div class="mb-6 p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 shadow-sm space-y-1">
                <div class="flex items-center gap-2 font-bold text-sm text-emerald-800">
                    <span class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center text-xs">✓</span>
                    <span>Çiçeğiniz Onaylandı!</span>
                </div>
                <p class="text-xs text-emerald-800/90 leading-relaxed pl-8">
                    {{ session('approval_status') }}
                </p>
            </div>
        @endif

        @if(session('revision_status'))
            <div class="mb-6 p-5 rounded-2xl bg-sky-50 border border-sky-200 text-sky-900 shadow-sm space-y-1">
                <div class="flex items-center gap-2 font-bold text-sm text-sky-800">
                    <span class="w-6 h-6 rounded-full bg-sky-600 text-white flex items-center justify-center text-xs">ℹ</span>
                    <span>Düzeltme Talebiniz Alındı</span>
                </div>
                <p class="text-xs text-sky-800/90 leading-relaxed pl-8">
                    {{ session('revision_status') }}
                </p>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- BAŞLIK BÖLÜMÜ --}}
        <div class="text-center space-y-2 mb-8">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-brand-50 text-brand-800 border border-brand-200">
                <span>🌸</span>
                <span>Atölyeden Canlı Fotoğraf Onayı</span>
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-brand-900 tracking-tight">
                Çiçeğiniz Özenle Hazırlandı!
            </h1>
            <p class="text-xs sm:text-sm text-muted max-w-xl mx-auto leading-relaxed">
                Deste Çiçekçilik Aksaray atölyemizde usta eller tarafından taze taze hazırlanan çiçeğinizin gerçek fotoğrafını inceleyebilir ve tek tıkla onaylayabilirsiniz.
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
                <div class="relative group rounded-xl overflow-hidden border border-line bg-surface">
                    <img
                        src="{{ asset($order->proof_photo_path) }}"
                        alt="Hazırlanan Çiçek - #{{ $order->order_number }}"
                        class="w-full max-h-[500px] object-contain mx-auto"
                    >
                    <a
                        href="{{ asset($order->proof_photo_path) }}"
                        target="_blank"
                        class="absolute bottom-3 right-3 px-3 py-1.5 rounded-lg bg-black/70 hover:bg-black text-white text-xs font-semibold backdrop-blur-sm transition flex items-center gap-1.5"
                    >
                        <span>Tam Boyut Aç ↗</span>
                    </a>
                </div>
            @else
                <div class="py-16 text-center space-y-3 bg-surface rounded-xl border border-dashed border-line">
                    <div class="text-4xl">🌷</div>
                    <h3 class="text-sm font-bold text-ink">Çiçeğiniz Atölyede Hazırlanıyor</h3>
                    <p class="text-xs text-muted max-w-md mx-auto">
                        Ustam buketinizi şu anda özenle hazırlıyor. Fotoğraf yüklendiğinde bu ekranda otomatik olarak görünecektir.
                    </p>
                </div>
            @endif

            {{-- Çiçek Kart Notu Önizlemesi --}}
            @if($order->card_note)
                <div class="p-4 rounded-xl bg-[#faf6ed] border border-[#e9dec9] text-[#422e1b] space-y-1">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-[#8c7355]">
                        💌 Bukete İliştirilecek Kart Notunuz:
                    </div>
                    <p class="font-serif italic text-xs leading-relaxed">
                        "{{ $order->card_note }}"
                    </p>
                    <div class="text-right text-[11px] font-sans font-semibold text-[#6e543e]">
                        — {{ $order->display_sender_name }}
                    </div>
                </div>
            @endif
        </div>

        {{-- MÜŞTERİ AKSİYON PANELİ --}}
        @if($order->proof_photo_path && in_array($order->status, [\App\Enums\OrderStatus::PhotoReview, \App\Enums\OrderStatus::Preparing], true))
            <div x-data="{ showRevisionForm: false }" class="bg-white rounded-2xl border border-line p-5 sm:p-6 shadow-sm mb-6 space-y-4">
                <h3 class="text-sm font-bold text-ink text-center">
                    Çiçeğinizi beğendiniz mi? Dağıtım için onayınızı verin:
                </h3>

                {{-- Onay Butonu --}}
                <form action="{{ route('checkout.approval.process', $order->order_number) }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="approve">
                    <button
                        type="submit"
                        class="w-full h-13 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-extrabold text-sm shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 cursor-pointer"
                    >
                        <svg class="w-5 h-5 text-leaf-300" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span>Harika, Çiçeğimi Onaylıyorum!</span>
                    </button>
                    <p class="text-[11px] text-center text-muted mt-1.5">
                        Onayınızın hemen ardından çiçeğiniz kuryemize teslim edilecek ve alıcısına ulaştırılacaktır.
                    </p>
                </form>

                {{-- Revizyon / Düzeltme İsteği Butonu & Akordeon --}}
                <div class="pt-2 border-t border-line text-center">
                    <button
                        type="button"
                        @click="showRevisionForm = !showRevisionForm"
                        class="text-xs font-semibold text-muted hover:text-brand-800 underline cursor-pointer"
                    >
                        <span x-show="!showRevisionForm">Çiçek üzerinde bir değişiklik veya düzeltme mi istiyorsunuz?</span>
                        <span x-show="showRevisionForm">▲ Düzeltme formunu kapat</span>
                    </button>

                    <div x-show="showRevisionForm" x-cloak class="mt-4 text-left p-4 rounded-xl bg-surface border border-line space-y-3">
                        <label for="revision_note" class="block text-xs font-semibold text-ink">
                            Ustamıza İletmek İstediğiniz Düzeltme Notu:
                        </label>
                        <form action="{{ route('checkout.approval.process', $order->order_number) }}" method="POST">
                            @csrf
                            <input type="hidden" name="action" value="revise">
                            <textarea
                                id="revision_note"
                                name="revision_note"
                                rows="3"
                                required
                                placeholder="Örn: Kurdele rengini pudra pembe yapabilir misiniz? / Yanına biraz daha yeşillik eklenebilir mi?"
                                class="w-full p-3 rounded-xl border border-line text-xs text-ink focus:border-brand-600 focus:ring-brand-600 bg-white"
                            ></textarea>
                            <button
                                type="submit"
                                class="mt-2 h-10 px-5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs transition cursor-pointer"
                            >
                                Düzeltme Notunu Ustaya İlet
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @elseif($order->status === \App\Enums\OrderStatus::Approved)
            <div class="bg-emerald-50 rounded-2xl border border-emerald-200 p-6 text-center space-y-2 mb-6">
                <span class="text-3xl">✓</span>
                <h3 class="text-base font-extrabold text-emerald-900">Çiçeğinizi Onayladınız</h3>
                <p class="text-xs text-emerald-800 max-w-md mx-auto leading-relaxed">
                    Onayınız atölyemize ulaştı. Buketiniz özenle paketlendi ve Aksaray içi kuryemizle yola çıkmaya hazır.
                </p>
                <div class="pt-2">
                    <a href="{{ route('checkout.track', $order->order_number) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-800 hover:underline">
                        <span>Canlı Sipariş Takip Ekranına Git</span>
                        <span>→</span>
                    </a>
                </div>
            </div>
        @endif

        {{-- DOĞRUDAN WHATSAPP İLETİŞİM BUTONU --}}
        <div class="text-center">
            @php
                $cleanWhatsApp = preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412');
                $waMsg = "Merhaba Yunus Usta, #" . $order->order_number . " numaralı siparişimin fotoğrafı hakkında görüşmek istiyorum.";
            @endphp
            <a
                href="https://wa.me/{{ $cleanWhatsApp }}?text={{ urlencode($waMsg) }}"
                target="_blank"
                rel="noopener"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#25D366] hover:bg-[#20ba5a] text-white text-xs font-bold transition shadow-sm"
            >
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.299.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.087-.179.182-.077.357.101.174.449.741.964 1.2.662.59 1.221.773 1.394.86.173.087.275.072.376-.043.101-.116.433-.506.549-.68.116-.173.231-.144.39-.087s1.011.477 1.184.564.289.13.332.202c.043.073.043.419-.101.824z"/></svg>
                <span>Usta ile WhatsApp'tan Görüş</span>
            </a>
        </div>

    </div>
@endsection
