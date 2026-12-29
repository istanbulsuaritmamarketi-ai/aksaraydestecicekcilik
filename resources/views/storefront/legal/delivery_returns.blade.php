@extends('layouts.storefront')

@section('title', 'Teslimat ve İade Şartları — Deste Çiçekçilik Aksaray')
@section('meta_description', 'Aksaray içi aynı gün çiçek teslimatı saatleri, kurye bölgeleri ve taze çiçek iade/telafi koşulları.')

@section('content')
<div class="bg-surface py-8 border-b border-line">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-muted mb-3 font-medium">
            <a href="{{ route('home') }}" class="hover:text-ink">Ana Sayfa</a>
            <span>/</span>
            <span class="text-brand-700 font-semibold">Teslimat ve İade</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-ink font-display">Teslimat ve İade Koşulları</h1>
        <p class="text-xs text-muted mt-1">Aksaray İçi Güvenli Teslimat Prensiplerimiz</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-white rounded-2xl border border-line p-6 sm:p-10 shadow-xs space-y-6 text-sm text-ink/90 leading-relaxed">
        @if(!empty($siteSettings['legal_delivery_returns_content']))
            <div class="prose prose-sm sm:prose-base max-w-none text-ink leading-relaxed">
                {!! \Illuminate\Support\Str::markdown($siteSettings['legal_delivery_returns_content'], ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
            </div>
        @else
            <section>
                <h2 class="text-base font-bold text-ink mb-2">1. TESLİMAT SAATLERİ VE PLANLAMA</h2>
                <p>
                    {{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }} olarak haftanın her günü <strong>{{ $siteSettings['working_hours'] ?? '08:30 – 22:00' }}</strong> saatleri arasında teslimat yapmaktayız.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-3">
                    <div class="p-3 rounded-xl bg-surface border border-line text-xs">
                        <span class="font-bold text-ink block">Sabah Kuşağı</span>
                        <span class="text-muted">09:00 – 12:00</span>
                    </div>
                    <div class="p-3 rounded-xl bg-surface border border-line text-xs">
                        <span class="font-bold text-ink block">Öğle / İkindi</span>
                        <span class="text-muted">13:00 – 17:00</span>
                    </div>
                    <div class="p-3 rounded-xl bg-surface border border-line text-xs">
                        <span class="font-bold text-ink block">Akşam Kuşağı</span>
                        <span class="text-muted">18:00 – 21:30</span>
                    </div>
                </div>
            </section>

            <section>
                <h2 class="text-base font-bold text-ink mb-2">2. ALICININ ADRESTE BULUNAMAMASI</h2>
                <p class="text-xs text-muted leading-relaxed">
                    Alıcının adreste bulunamaması durumunda, alıcı telefonla aranarak teyit alınır. Alıcının onayıyla çiçek kapı komşusuna, bina güvenliğine veya iş yeri resepsiyonuna teslim edilebilir. Teslimat bilgisi derhal sipariş verene bildirilir.
                </p>
            </section>

            <section>
                <h2 class="text-base font-bold text-ink mb-2">3. İPTAL ŞARTLARI</h2>
                <p class="text-xs text-muted leading-relaxed">
                    Siparişinizi, teslimat saatinden <strong>en az 2 saat önce</strong> WhatsApp veya telefon hattımızdan iptal edebilirsiniz. Çiçek hazırlandıktan ve kurye yola çıktıktan sonra iptal kabul edilmemektedir.
                </p>
            </section>

            <section class="p-4 rounded-xl bg-brand-50 border border-brand-200">
                <h2 class="text-base font-bold text-brand-900 mb-2">4. %100 TAZELİK VE HASAR DEĞİŞİM GARANTİSİ</h2>
                <p class="text-xs text-brand-950/90 leading-relaxed">
                    {{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }} güvencesiyle; teslim edilen çiçeğin tazeliğinden memnun kalmazsanız veya kurye taşımasında bir hasar meydana gelmişse, teslimattan sonraki <strong>2 saat içinde</strong> bize ulaştığınız takdirde derhal aynı gün yenisi hazırlanıp ücretsiz teslim edilir.
                </p>
            </section>
        @endif
    </div>
</div>
@endsection
