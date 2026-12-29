@extends('layouts.storefront')

@section('title', 'KVKK Aydınlatma Metni & Gizlilik — Deste Çiçekçilik Aksaray')
@section('meta_description', '6698 sayılı Kişisel Verilerin Korunması Kanunu uyarınca Deste Çiçekçilik müşteri ve alıcı veri işleme politikası.')

@section('content')
<div class="bg-surface py-8 border-b border-line">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-muted mb-3 font-medium">
            <a href="{{ route('home') }}" class="hover:text-ink">Ana Sayfa</a>
            <span>/</span>
            <span class="text-brand-700 font-semibold">KVKK &amp; Gizlilik Politikası</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-ink font-display">KVKK Aydınlatma Metni &amp; Gizlilik</h1>
        <p class="text-xs text-muted mt-1">6698 Sayılı Kanun Kapsamında Bilgilendirme</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-white rounded-2xl border border-line p-6 sm:p-10 shadow-xs space-y-6 text-sm text-ink/90 leading-relaxed">
        @if(!empty($siteSettings['legal_kvkk_content']))
            <div class="prose prose-sm sm:prose-base max-w-none text-ink leading-relaxed">
                {!! \Illuminate\Support\Str::markdown($siteSettings['legal_kvkk_content'], ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
            </div>
        @else
            <section>
                <h2 class="text-base font-bold text-ink mb-2">1. VERİ SORUMLUSU</h2>
                <p>
                    6698 sayılı Kişisel Verilerin Korunması Kanunu (“KVKK”) uyarınca, <strong>{{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }}</strong> olarak, veri sorumlusu sıfatıyla kişisel verilerinizi mevzuata uygun şekilde işlemekte ve korumaktayız.
                </p>
            </section>

            <section>
                <h2 class="text-base font-bold text-ink mb-2">2. İŞLENEN KİŞİSEL VERİLER</h2>
                <p>Sipariş ve üyelik süreçlerinde aşağıdaki verileriniz işlenmektedir:</p>
                <ul class="list-disc pl-5 mt-2 space-y-1 text-xs text-muted">
                    <li><strong>Kimlik Bilgileri:</strong> Gönderen ad-soyadı, Alıcı ad-soyadı.</li>
                    <li><strong>İletişim Bilgileri:</strong> Telefon numarası, teslimat adresi, e-posta adresi.</li>
                    <li><strong>Sipariş ve Ödeme Bilgileri:</strong> Sipariş detayları, ödeme yöntemi, kart notu mesajı. (Kredi kartı bilgileri sistemimizde tutulmaz, doğrudan BDDK lisanslı PayTR güvencesiyle işlenir).</li>
                </ul>
            </section>

            <section>
                <h2 class="text-base font-bold text-ink mb-2">3. KİŞİSEL VERİLERİN İŞLENME AMACI</h2>
                <p class="text-xs text-muted leading-relaxed">
                    Toplanan kişisel verileriniz; siparişin atölyede hazırlanması, teslimat kuryesi tarafından alıcıya ulaştırılması, sipariş bilgilendirme mesajlarının iletilmesi, yasal muhasebe ve faturalandırma yükümlülüklerinin yerine getirilmesi amacıyla işlenmektedir.
                </p>
            </section>

            <section>
                <h2 class="text-base font-bold text-ink mb-2">4. VERİLERİN AKTARIMI VE SAKLANMASI</h2>
                <p class="text-xs text-muted leading-relaxed">
                    Kişisel verileriniz hiçbir üçüncü tarafa ticari amaçla satılmaz veya devredilmez. Yalnızca teslimatın ifası için kurye personeline ve yasal zorunluluk halinde yetkili kamu kurumlarına aktarılır.
                </p>
            </section>

            <section>
                <h2 class="text-base font-bold text-ink mb-2">5. HAKLARINIZ</h2>
                <p class="text-xs text-muted leading-relaxed">
                    KVKK'nın 11. maddesi uyarınca dilediğiniz zaman verilerinizin işlenip işlenmediğini öğrenme, düzeltilmesini veya silinmesini talep etme hakkına sahipsiniz. Başvurularınızı <strong>{{ $siteSettings['email'] ?? 'info@destecicekcilik.com' }}</strong> e-posta adresimize iletebilirsiniz.
                </p>
            </section>
        @endif
    </div>
</div>
@endsection
