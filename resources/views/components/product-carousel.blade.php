@props([
    'title',
    'subtitle' => null,
    'badge' => null,
    'viewAllUrl' => null,
    'products',
    'bgClass' => 'bg-white',
])

@if($products->isNotEmpty())
    <section {{ $attributes->merge(['class' => "py-10 sm:py-12 {$bgClass} border-b border-line"]) }} x-data="{
        kayar: false,
        olc() {
            const track = this.$refs.track;
            this.kayar = track.scrollWidth > track.clientWidth + 4;
        },
        scrollBy(dir) {
            const track = this.$refs.track;
            if (!track) return;
            const step = Math.max(260, track.clientWidth * 0.75);
            track.scrollBy({ left: dir * step, behavior: 'smooth' });
        }
    }" x-init="$nextTick(() => olc())" @resize.window.debounce.200ms="olc()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between gap-4 mb-6">
                <div>
                    @if($badge)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-rose-brand-50 text-rose-brand-600 border border-rose-brand-100 mb-1.5">
                            {{ $badge }}
                        </span>
                    @endif
                    <h2 class="text-lg sm:text-2xl font-extrabold text-brand-900 tracking-tight">{{ $title }}</h2>
                    @if($subtitle)
                        <p class="text-xs sm:text-sm text-muted mt-0.5">{{ $subtitle }}</p>
                    @endif
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    @if($viewAllUrl)
                        <a href="{{ $viewAllUrl }}" class="text-xs sm:text-sm font-bold text-brand-700 hover:text-brand-900 underline underline-offset-4 transition mr-1">
                            Tümünü Gör
                        </a>
                    @endif
                    <button
                        type="button"
                        x-show="kayar"
                        x-cloak
                        @click="scrollBy(-1)"
                        aria-label="Önceki ürünler"
                        class="hidden sm:inline-flex w-9 h-9 rounded-full border border-line bg-white hover:border-brand-600/50 text-ink items-center justify-center shadow-2xs transition cursor-pointer"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg>
                    </button>
                    <button
                        type="button"
                        x-show="kayar"
                        x-cloak
                        @click="scrollBy(1)"
                        aria-label="Sonraki ürünler"
                        class="hidden sm:inline-flex w-9 h-9 rounded-full border border-line bg-white hover:border-brand-600/50 text-ink items-center justify-center shadow-2xs transition cursor-pointer"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <div
                x-ref="track"
                class="flex gap-3.5 sm:gap-5 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-2 [&::-webkit-scrollbar]:hidden"
                style="scrollbar-width: none;"
            >
                @foreach($products as $product)
                    <div class="w-[47%] sm:w-[31%] lg:w-[23.5%] xl:w-[19%] shrink-0 snap-start">
                        <x-product-card :product="$product" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
