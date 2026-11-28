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

    {{-- PayTR iFrame Alanı --}}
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

    <div class="mt-4 text-center text-xs text-muted flex items-center justify-center gap-2">
        <svg class="w-4 h-4 text-leaf-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z" clip-rule="evenodd"/></svg>
        <span>Kart bilgileriniz Deste Çiçekçilik sunucularında tutulmaz, doğrudan BDDK lisanslı PayTR 3D Secure altyapısıyla şifrelenir.</span>
    </div>
</div>
@endsection
