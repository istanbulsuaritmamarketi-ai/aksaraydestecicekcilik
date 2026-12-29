@extends('layouts.storefront')

@section('title', 'Ön Bilgilendirme Formu — Deste Çiçekçilik Aksaray')
@section('meta_description', 'Deste Çiçekçilik sipariş öncesi tüketici ön bilgilendirme koşulları.')

@section('content')
<div class="bg-surface py-8 border-b border-line">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-muted mb-3 font-medium">
            <a href="{{ route('home') }}" class="hover:text-ink">Ana Sayfa</a>
            <span>/</span>
            <span class="text-brand-700 font-semibold">Ön Bilgilendirme Formu</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-ink font-display">Ön Bilgilendirme Formu</h1>
        <p class="text-xs text-muted mt-1">Sipariş Öncesi Yasal Bilgilendirme</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-white rounded-2xl border border-line p-6 sm:p-10 shadow-xs space-y-6 text-sm text-ink/90 leading-relaxed">
        @if(!empty($siteSettings['legal_pre_information_content']))
            <div class="prose prose-sm sm:prose-base max-w-none text-ink leading-relaxed">
                {!! \Illuminate\Support\Str::markdown($siteSettings['legal_pre_information_content'], ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
            </div>
        @else
            <section>
                <h2 class="text-base font-bold text-ink mb-2">1. SATICI BİLGİLERİ</h2>
                <div class="bg-surface p-4 rounded-xl border border-line text-xs space-y-1">
                    <p><strong>Unvan:</strong> {{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }}</p>
                    <p><strong>Adres:</strong> {{ $siteSettings['address'] ?? 'Merkez / Aksaray' }}</p>
                    <p><strong>Telefon / WhatsApp:</strong> {{ $siteSettings['phone'] ?? '+90 541 215 84 12' }}</p>
                    <p><strong>E-posta:</strong> {{ $siteSettings['email'] ?? 'info@destecicekcilik.com' }}</p>
                    @if(!empty($siteSettings['tax_office']))
                        <p><strong>Vergi Dairesi &amp; No:</strong> {{ $siteSettings['tax_office'] }} @if(!empty($siteSettings['tax_number'])) ({{ $siteSettings['tax_number'] }}) @endif</p>
                    @endif
                    @if(!empty($siteSettings['mersis_number']))
                        <p><strong>MERSİS No:</strong> {{ $siteSettings['mersis_number'] }}</p>
                    @endif
                </div>
            </section>

            <section>
                <h2 class="text-base font-bold text-ink mb-2">2. ÜRÜN VE TESLİMAT BİLGİLERİ</h2>
                <p>
                    Sipariş edilen çiçeklerin temel nitelikleri, adedi, KDV dahil satış fiyatı ve teslimat kurye ücreti sepette ve ödeme onay ekranında alıcıya ayrıntılı olarak gösterilmektedir.
                </p>
                <p class="mt-2 text-xs text-muted">
                    Teslimatlar, alıcının siparişte seçtiği {{ $siteSettings['city'] ?? 'Aksaray' }} teslimat bölgesine ve randevu saat dilimine uygun olarak özel çiçek taşıma kuryemiz ile gerçekleştirilir.
                </p>
            </section>

            <section>
                <h2 class="text-base font-bold text-ink mb-2">3. ÖDEME YÖNTEMLERİ</h2>
                <p>
                    Alıcı; <strong>PayTR Güvenli Sanal POS</strong> (Kredi Kartı / Banka Kartı tek çekim ve taksit), <strong>Banka Havalesi / EFT</strong> veya <strong>Kapıda Nakit / Kredi Kartı POS</strong> ile ödeme yapabilir.
                </p>
            </section>

            <section>
                <h2 class="text-base font-bold text-ink mb-2">4. CAYMA HAKKI İSTİSNASI</h2>
                <p class="text-xs text-muted leading-relaxed">
                    6502 sayılı Kanun gereği çabuk bozulabilen taze kesme çiçek ürünlerinde mevzuat gereği cayma hakkı bulunmamaktadır. Ancak ürünün hasarlı veya taahhüt edilenden farklı ulaşması durumunda derhal yenisi ile telafi garantimiz mevcuttur.
                </p>
            </section>
        @endif
    </div>
</div>
@endsection
