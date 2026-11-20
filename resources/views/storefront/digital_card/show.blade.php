<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <title>{{ $digitalCard->title }} — Deste Çiçekçilik Özel Dijital Kartı</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,400;1,600&display=swap" rel="stylesheet">
    @vite(['resources/css/storefront.css', 'resources/js/storefront.js'])
    <style>
        body {
            background: linear-gradient(135deg, #fdfbf7 0%, #f4ede2 100%);
            color: #2b1f14;
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
        }

        .serif-font {
            font-family: 'Playfair Display', Georgia, serif;
        }

        /* Uçuşan Gül Yaprakları Animasyonu */
        .petal {
            position: fixed;
            background: radial-gradient(circle, #fbcfe8 0%, #f472b6 100%);
            border-radius: 150% 0 150% 0;
            opacity: 0.6;
            pointer-events: none;
            z-index: 1;
            animation: fall linear infinite;
        }

        @keyframes fall {
            0% {
                transform: translate(0, -10px) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 0.7;
            }
            90% {
                opacity: 0.7;
            }
            100% {
                transform: translate(100px, 100vh) rotate(360deg);
                opacity: 0;
            }
        }
    </style>
</head>
<body class="flex flex-col items-center justify-center p-4 sm:p-6 relative overflow-x-hidden">

    {{-- Arka Plan Uçuşan Gül Yaprakları (Dekoratif) --}}
    <div class="petal" style="left: 10%; width: 15px; height: 15px; animation-duration: 8s; animation-delay: 0s;"></div>
    <div class="petal" style="left: 30%; width: 20px; height: 20px; animation-duration: 11s; animation-delay: 2s;"></div>
    <div class="petal" style="left: 60%; width: 14px; height: 14px; animation-duration: 9s; animation-delay: 1s;"></div>
    <div class="petal" style="left: 85%; width: 18px; height: 18px; animation-duration: 12s; animation-delay: 3s;"></div>

    <div x-data="{ opened: false }" class="w-full max-w-lg z-10 my-auto">

        {{-- ZARF GÖRÜNÜMÜ (İLK AÇILIŞ KAPALI DURUM) --}}
        <div
            x-show="!opened"
            @click="opened = true"
            class="bg-white rounded-3xl p-8 sm:p-10 border border-[#e8ddcd] shadow-2xl text-center space-y-6 cursor-pointer transform hover:scale-[1.02] transition duration-300"
        >
            <div class="w-16 h-16 rounded-full bg-[#fbf5eb] border border-[#e4d3bc] mx-auto flex items-center justify-center text-3xl shadow-inner animate-bounce">
                💌
            </div>

            <div class="space-y-2">
                <span class="text-[11px] uppercase tracking-widest text-[#8c7355] font-bold block">
                    Deste Çiçekçilik • Aksaray
                </span>
                <h1 class="serif-font text-2xl sm:text-3xl font-bold text-[#1f6f43]">
                    Sana Özel Bir Sürpriz Var
                </h1>
                <p class="text-xs text-[#705e4e] max-w-xs mx-auto leading-relaxed">
                    Değerli <strong>{{ $digitalCard->recipient_name }}</strong>, sana gönderilen çiçeğe iliştirilmiş özel mektubu okumak için zarfa dokun.
                </p>
            </div>

            <div class="pt-2">
                <span class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#1f6f43] text-white text-xs font-bold shadow-lg hover:bg-[#185a36] transition">
                    <span>Mektubu &amp; Mesajı Aç</span>
                    <span>→</span>
                </span>
            </div>
        </div>

        {{-- AÇILMIŞ MEKTUP KARTI --}}
        <div
            x-show="opened"
            x-cloak
            x-transition:enter="transition ease-out duration-500"
            x-transition:enter-start="opacity-0 transform scale-95"
            x-transition:enter-end="opacity-100 transform scale-100"
            class="bg-white rounded-3xl border-2 border-[#2d5a3c] shadow-2xl p-6 sm:p-10 space-y-6 relative overflow-hidden"
        >
            {{-- İç Çerçeve --}}
            <div class="border border-[#ecdcc4] rounded-2xl p-6 sm:p-8 space-y-6 bg-[#fdfcf9] relative">

                {{-- Üst Damga & Başlık --}}
                <div class="text-center space-y-1 border-b border-[#ecdcc4] pb-4">
                    <div class="text-2xl">🌸</div>
                    <div class="serif-font text-base sm:text-lg font-bold text-[#1f6f43] tracking-wider uppercase">
                        DESTE ÇİÇEKÇİLİK
                    </div>
                    <div class="text-[10px] uppercase tracking-widest text-[#8c7355]">
                        Kişiye Özel Dijital Çiçek Kartı
                    </div>
                </div>

                {{-- Hitap --}}
                <div class="serif-font text-lg sm:text-xl font-bold text-[#2b1f14] italic">
                    Değerli {{ $digitalCard->recipient_name }},
                </div>

                {{-- Mesaj Gövdesi --}}
                <div class="serif-font text-base sm:text-lg text-[#3b2b1d] leading-relaxed italic text-center py-2 px-2">
                    "{{ $digitalCard->message }}"
                </div>

                {{-- MEDYA OYNATICI (YOUTUBE / SPOTIFY) --}}
                @if($digitalCard->media_url)
                    @php
                        $mediaUrl = $digitalCard->media_url;
                        $isYouTube = str_contains($mediaUrl, 'youtube.com') || str_contains($mediaUrl, 'youtu.be');
                        $isSpotify = str_contains($mediaUrl, 'spotify.com');
                    @endphp

                    @if($isYouTube)
                        <div class="rounded-xl overflow-hidden shadow-md border border-[#ecdcc4] aspect-video">
                            @php
                                preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $mediaUrl, $matches);
                                $ytId = $matches[1] ?? null;
                            @endphp
                            @if($ytId)
                                <iframe class="w-full h-full" src="https://www.youtube.com/embed/{{ $ytId }}" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                            @endif
                        </div>
                    @elseif($isSpotify)
                        <div class="rounded-xl overflow-hidden shadow-sm border border-[#ecdcc4]">
                            @php
                                $spotifyEmbed = str_replace('open.spotify.com/', 'open.spotify.com/embed/', $mediaUrl);
                            @endphp
                            <iframe src="{{ $spotifyEmbed }}" width="100%" height="80" frameborder="0" allowtransparency="true" allow="encrypted-media"></iframe>
                        </div>
                    @endif
                @endif

                {{-- İMZA / GÖNDERİCİ --}}
                <div class="pt-4 border-t border-[#ecdcc4] flex items-center justify-between text-xs">
                    <span class="text-[#8c7355] text-[11px]">
                        {{ $digitalCard->created_at->format('d.m.Y') }}
                    </span>
                    <div class="serif-font font-bold text-sm text-[#2b1f14]">
                        Sevgilerle,<br>
                        <span class="text-[#1f6f43]">{{ $digitalCard->sender_name ?: 'Bir Dostunuz' }}</span>
                    </div>
                </div>

            </div>

            {{-- ALT BİLGİ & ÇİÇEKÇİLİK LOGOSU --}}
            <div class="text-center pt-2 space-y-3">
                <p class="text-[11px] text-[#8c7355]">
                    Bu çiçek ve dijital kart mesajı <strong>Deste Çiçekçilik Aksaray</strong> atölyesinde özenle hazırlandı.
                </p>
                <div>
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-[#d8c8b0] text-xs font-semibold text-[#1f6f43] hover:bg-[#1f6f43] hover:text-white transition"
                    >
                        <span>Çiçek Kataloğumuzu İnceleyin</span>
                        <span>↗</span>
                    </a>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
