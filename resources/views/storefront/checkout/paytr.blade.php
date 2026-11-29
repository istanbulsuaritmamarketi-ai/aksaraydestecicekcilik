@extends('layouts.storefront')

@section('title', 'Güvenli Kartla Ödeme — PayTR')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 sm:py-12">
    {{-- Üst Başlık & Sipariş Tutarı --}}
    <div class="bg-white rounded-2xl border border-line p-5 mb-6 flex flex-col sm:flex-row items-center justify-between gap-4 shadow-xs">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-brand-50 flex items-center justify-center text-brand-700 font-bold">
                🔒
            </div>
            <div>
                <h1 class="text-base font-bold text-ink">PayTR 256-Bit SSL 3D Secure Güvenli Ödeme</h1>
                <p class="text-xs text-muted">Sipariş No: <strong class="text-ink">#{{ $order->order_number }}</strong> — Alıcı: {{ $order->recipient_name }}</p>
            </div>
        </div>

        <div class="text-right">
            <span class="text-xs text-muted block">Ödenecek Tutar</span>
            <span class="text-xl font-black text-brand-900">{{ $order->formatted_total }}</span>
        </div>
    </div>

    {{-- PayTR iFrame veya Hata Alanı --}}
    @if(!empty($paytrError) || empty($token))
        <div class="bg-white rounded-2xl border border-rose-brand-200 p-6 sm:p-8 shadow-sm text-center space-y-4">
            <div class="w-12 h-12 mx-auto rounded-full bg-rose-brand-50 text-rose-brand-600 flex items-center justify-center">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
            </div>
            <div class="space-y-1 max-w-lg mx-auto">
                <h2 class="text-base font-bold text-ink">Ödeme Sayfası Başlatılamadı</h2>
                <p class="text-xs sm:text-sm text-rose-brand-700 bg-rose-brand-50 border border-rose-brand-100 rounded-xl p-3">
                    {{ $paytrError ?? 'PayTR ödeme oturumu alınamadı.' }}
                </p>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                <a href="{{ route('checkout.paytr.iframe', $order->order_number) }}" class="h-10 px-5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold inline-flex items-center transition">
                    Tekrar Dene
                </a>
                <a href="{{ route('checkout.track', $order->order_number) }}" class="h-10 px-5 rounded-xl border border-line hover:bg-surface text-ink text-xs font-semibold inline-flex items-center transition">
                    Sipariş Durumunu Gör
                </a>
            </div>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-line p-4 sm:p-6 shadow-sm min-h-[500px]">
            <script src="https://www.paytr.com/js/iframeResizer.min.js"></script>
            <iframe
                src="https://www.paytr.com/odeme/guvenli/{{ $token }}"
                id="paytriframe"
                frameborder="0"
                scrolling="no"
                style="width: 100%; min-height: 520px; border: none;"
            ></iframe>
            <script>iFrameResize({},'#paytriframe');</script>
        </div>
    @endif

    <div class="mt-4 text-center text-xs text-muted flex items-center justify-center gap-2">
        <svg class="w-4 h-4 text-leaf-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z" clip-rule="evenodd"/></svg>
        <span>Kart bilgileriniz Deste Çiçekçilik sunucularında tutulmaz, doğrudan BDDK lisanslı PayTR 3D Secure altyapısıyla şifrelenir.</span>
    </div>
</div>
@endsection
