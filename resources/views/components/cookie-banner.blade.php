<div
    x-data="{
        show: false,
        init() {
            // WhatsApp düğmesi kutunun altında kalmasın: kutunun yüksekliği kadar yukarı kayar.
            new ResizeObserver(() => document.documentElement.style.setProperty('--cerez', this.$root.offsetHeight + 'px')).observe(this.$root);

            if (!localStorage.getItem('deste_cookie_consent')) {
                // Sayfa yüklendikten 1 saniye sonra yumuşakça belirsin
                setTimeout(() => { this.show = true; }, 1000);
            }
        },
        acceptAll() {
            localStorage.setItem('deste_cookie_consent', 'all');
            this.show = false;
            window.dispatchEvent(new Event('cerez-kabul'));
        },
        acceptEssential() {
            localStorage.setItem('deste_cookie_consent', 'essential');
            this.show = false;
        }
    }"
    x-show="show"
    @cerez-ayar.window="show = true"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-8"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-8"
    x-cloak
    class="fixed bottom-24 md:bottom-4 left-4 right-4 sm:left-auto sm:right-6 sm:max-w-md z-50 bg-white/95 backdrop-blur-md rounded-2xl border border-line shadow-2xl p-5 text-ink space-y-3"
>
    <div class="flex items-start gap-3">
        <div class="w-9 h-9 rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
        </div>
        <div class="space-y-1">
            <h4 class="text-xs font-bold text-brand-900 uppercase tracking-wider">Çerez &amp; Gizlilik Tercihleri</h4>
            <p class="text-xs text-muted leading-relaxed">
                Ziyaretleri ölçmek ve reklamlarımızı iyileştirmek için çerez kullanmak istiyoruz. Kabul etmezseniz yalnızca zorunlu çerezler çalışır.
            </p>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] pt-1">
        <a href="{{ route('legal.kvkk') }}" class="text-brand-700 hover:underline font-semibold">
            KVKK Aydınlatma Metni
        </a>
        <div class="flex items-center gap-2">
            <button
                type="button"
                @click="acceptEssential()"
                class="px-3 py-1.5 rounded-lg border border-line hover:bg-surface text-ink text-xs font-semibold transition cursor-pointer whitespace-nowrap"
            >
                Yalnızca Zorunlu
            </button>
            <button
                type="button"
                @click="acceptAll()"
                class="px-3.5 py-1.5 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition shadow-xs cursor-pointer whitespace-nowrap"
            >
                Kabul Et
            </button>
        </div>
    </div>
</div>
