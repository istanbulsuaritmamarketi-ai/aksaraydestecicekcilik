@extends('layouts.storefront')

@section('title', 'Mesafeli Satış Sözleşmesi — Deste Çiçekçilik Aksaray')
@section('meta_description', 'Deste Çiçekçilik mesafeli satış sözleşmesi. Canlı çiçek teslimatı, alıcı hakları ve 6502 sayılı kanun bilgilendirmesi.')

@section('content')
<div class="bg-surface py-8 border-b border-line">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-muted mb-3 font-medium">
            <a href="{{ route('home') }}" class="hover:text-ink">Ana Sayfa</a>
            <span>/</span>
            <span class="text-brand-700 font-semibold">Mesafeli Satış Sözleşmesi</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-ink font-display">Mesafeli Satış Sözleşmesi</h1>
        <p class="text-xs text-muted mt-1">Son Güncelleme: 1 Ocak {{ date('Y') }}</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-white rounded-2xl border border-line p-6 sm:p-10 shadow-xs space-y-6 text-sm text-ink/90 leading-relaxed">
        @if(!empty($siteSettings['legal_distance_sales_content']))
            <div class="prose prose-sm sm:prose-base max-w-none text-ink leading-relaxed">
                {!! \Illuminate\Support\Str::markdown($siteSettings['legal_distance_sales_content'], ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
            </div>
        @else
            <section>
                <h2 class="text-base font-bold text-ink mb-2">MADDE 1 – TARAFLAR</h2>
                <div class="bg-surface p-4 rounded-xl border border-line space-y-1 text-xs">
                    <p><strong>SATICI:</strong> {{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }}</p>
                    <p><strong>Adres:</strong> {{ $siteSettings['address'] ?? 'Merkez / Aksaray' }}</p>
                    <p><strong>Telefon:</strong> {{ $siteSettings['phone'] ?? '+90 541 215 84 12' }}</p>
                    <p><strong>E-posta:</strong> {{ $siteSettings['email'] ?? 'info@destecicekcilik.com' }}</p>
                    @if(!empty($siteSettings['tax_office']))
                        <p><strong>Vergi Dairesi:</strong> {{ $siteSettings['tax_office'] }} @if(!empty($siteSettings['tax_number'])) (VKN: {{ $siteSettings['tax_number'] }}) @endif</p>
                    @endif
                    @if(!empty($siteSettings['mersis_number']))
                        <p><strong>MERSİS No:</strong> {{ $siteSettings['mersis_number'] }}</p>
                    @endif
                    @if(!empty($siteSettings['trade_registry_number']))
                        <p><strong>Ticaret Sicil No:</strong> {{ $siteSettings['trade_registry_number'] }}</p>
                    @endif
                </div>
                <p class="mt-2 text-xs text-muted"><strong>ALICI:</strong> {{ request()->getHost() }} alan adı üzerinden sipariş veren gerçek veya tüzel kişi (Müşteri).</p>
            </section>

            <section>
                <h2 class="text-base font-bold text-ink mb-2">MADDE 2 – KONU</h2>
                <p>
                    İşbu sözleşmenin konusu, ALICI'nın SATICI'ya ait internet sitesinden elektronik ortamda siparişini yaptığı, taze kesme çiçek, saksı bitkisi, aranjman ve çiçekçilik ürünlerinin satışı ve teslimi ile ilgili olarak 6502 sayılı Tüketicinin Korunması Hakkında Kanun ve Mesafeli Sözleşmeler Yönetmeliği hükümleri gereğince tarafların hak ve yükümlülüklerinin saptanmasıdır.
                </p>
            </section>

            <section>
                <h2 class="text-base font-bold text-ink mb-2">MADDE 3 – SÖZLEŞME KONUSU ÜRÜN VE TESLİMAT</h2>
                <p>
                    Ürünlerin cinsi, türü, miktarı, rengi, vergiler dahil satış bedeli sipariş özetinde ve ALICI'ya gönderilen elektronik onayda belirtilmiştir.
                </p>
                <p class="mt-2">
                    Teslimat, {{ $siteSettings['city'] ?? 'Aksaray' }} ili sınırları içerisinde ALICI'nın sipariş formunda belirttiği teslimat adresine, seçilen tarih ve saat diliminde SATICI'nın özel kuryesi tarafından elden yapılır.
                </p>
            </section>

            <section class="p-4 rounded-xl bg-amber-50/70 border border-amber-200">
                <h2 class="text-base font-bold text-amber-900 mb-2">MADDE 4 – CAYMA HAKKI VE CANLI ÇİÇEK İSTİSNASI</h2>
                <p class="text-xs text-amber-950/90 leading-relaxed">
                    6502 sayılı Tüketicinin Korunması Hakkında Kanun ve Mesafeli Sözleşmeler Yönetmeliği'nin 15/ç maddesi uyarınca; <strong>"Çabuk bozulabilen veya son kullanma tarihi geçebilecek malların teslimine ilişkin sözleşmelerde tüketici cayma hakkını kullanamaz."</strong>
                </p>
                <p class="mt-2 text-xs text-amber-950/90 leading-relaxed">
                    Kesme çiçekler, buketler ve canlı bitkiler doğası gereği çabuk bozulabilen hassas ürünler kapsamında olduğundan, hazırlanıp yola çıkan veya teslim edilen çiçeklerde keyfi cayma hakkı bulunmamaktadır.
                </p>
            </section>

            <section>
                <h2 class="text-base font-bold text-ink mb-2">MADDE 5 – TAZELİK &amp; HASAR GARANTİSİ</h2>
                <p>
                    Cayma hakkı istisnasına rağmen, {{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }} müşteri memnuniyeti esasıyla çalışır. Alıcıya teslim edilen çiçeğin:
                </p>
                <ul class="list-disc pl-5 mt-2 space-y-1 text-xs text-ink/80">
                    <li>Taşıma esnasında hasar görmüş olması,</li>
                    <li>Vazosu veya ambalajının kırık/yırtık olması,</li>
                    <li>Görseldeki ürün türünden belirgin derecede farklı veya solmuş olması</li>
                </ul>
                <p class="mt-2 text-xs">
                    durumunda, teslimat anında veya en geç <strong>2 saat içinde</strong> WhatsApp destek hattımıza ({{ $siteSettings['phone'] ?? '+90 541 215 84 12' }}) fotoğraf gönderilmesi halinde, derhal <strong>aynı gün ücretsiz yenisiyle değişim</strong> veya talep halinde <strong>ücret iadesi</strong> yapılır.
                </p>
            </section>

            <section>
                <h2 class="text-base font-bold text-ink mb-2">MADDE 6 – ATÖLYE HAZIRLIK VE CANLI TAKİP</h2>
                <p>
                    SATICI, hazırladığı siparişin canlı atölye fotoğrafını ve teslimat aşamalarını ALICI'ya iletilen canlı takip ekranı veya WhatsApp/SMS hattı üzerinden paylaşır.
                </p>
            </section>

            <section>
                <h2 class="text-base font-bold text-ink mb-2">MADDE 7 – YETKİLİ MAHKEME</h2>
                <p>
                    İşbu sözleşmeden doğabilecek uyuşmazlıklarda, Bakanlıkça ilan edilen değere kadar Tüketici Hakem Heyetleri, bu değerin üzerinde ise <strong>{{ $siteSettings['city'] ?? 'Aksaray' }} Tüketici Mahkemeleri ve İcra Daireleri</strong> yetkilidir.
                </p>
            </section>
        @endif
    </div>
</div>
@endsection
