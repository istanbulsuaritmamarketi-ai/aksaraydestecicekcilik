<?php

namespace App\Services;

use App\Models\FeatureFlag;

class AiCardNoteService
{
    /**
     * @return array{note: string, alternatives: list<string>}
     */
    public function generate(string $category, string $tone = 'samimi', ?string $recipientName = null, ?string $keywords = null): array
    {
        $pool = $this->getTemplates($category, $tone);

        if (empty($pool)) {
            $pool = $this->getTemplates('romantik', 'samimi');
        }

        shuffle($pool);

        $recipientClean = $recipientName ? trim($recipientName) : null;
        $processed = array_map(function (string $template) use ($recipientClean, $keywords) {
            $text = $template;
            if ($recipientClean) {
                if (str_contains($text, '{isim}')) {
                    $text = str_replace(['{isim}', '{isim},', '{isim}!'], [$recipientClean, "{$recipientClean},", "{$recipientClean}!"], $text);
                } else {
                    $text = "Sevgili {$recipientClean}, " . lcfirst($text);
                }
            } else {
                $text = str_replace(['{isim}, ', '{isim}! ', '{isim} '], '', $text);
            }

            if ($keywords && trim($keywords) !== '') {
                // Özel anahtar kelime veya anı ekleme desteği
                $text .= ' ' . trim($keywords);
            }

            return trim($text);
        }, $pool);

        $primary = array_shift($processed);
        $alternatives = array_slice($processed, 0, 3);

        return [
            'note' => $primary,
            'alternatives' => array_values($alternatives),
        ];
    }

    public function isEnabled(): bool
    {
        return FeatureFlag::enabled('ai_card_note', true);
    }

    /**
     * @return list<string>
     */
    private function getTemplates(string $category, string $tone): array
    {
        $templates = [
            'romantik' => [
                'samimi' => [
                    '{isim}, hayatımın en güzel kokusu, en taze baharısın. Her anımda yanımda olduğun için çok teşekkür ederim.',
                    'Gözlerine her baktığımda baharı yeniden karşılıyorum {isim}. İyi ki varsın, iyi ki benimlesin.',
                    'Bu çiçekler senin güzelliğinin yanında sönük kalsa da, sana olan sevgimi fısıldasın istedim. Seni çok seviyorum {isim}.',
                    'Kalbimin en özel yerinde açan en nadide çiçeğimsin {isim}. Varlığın her günümü aydınlatıyor.',
                    'Gülüşünle güzelleşen dünyamda seninle her an bir mucize. Seni her geçen gün daha çok seviyorum.',
                ],
                'siirsel' => [
                    'Gökyüzünden düşen en zarif yağmur damlası gibi değdin ömrüme {isim}. Çiçekler solar ama sana olan aşkım ebedi kalır.',
                    'Bir çiçeğin toprağa, rüzgarın denize sevdası gibi... Varlığın ruhuma en güzel şiir {isim}.',
                    'Zaman geçer, yapraklar dökülür; fakat senin kalbimde yeşerttiğin sevda her mevsim bahar kalır.',
                    'Kelimelerin yetmediği yerde kokular konuşurmuş... Bu buket ruhumun sana duyduğu derin hayranlığın resmidir.',
                ],
                'kisa' => [
                    'Seni çok seviyorum {isim}. İyi ki benimlesin.',
                    'Her anımda, her nefesimde sen varsın.',
                    'Hayatımın en güzel çiçeğine, sonsuz sevgimle...',
                    'Gülüşün ömrüme bahar, seni çok seviyorum.',
                ],
                'resmi' => [
                    'Birlikte paylaştığımız her kıymetli an için teşekkür eder, sevgilerimi sunarım.',
                    'Hayatıma kattığınız güzellikler ve nezaketiniz için en içten duygularımla...',
                ],
            ],

            'dogum_gunu' => [
                'samimi' => [
                    'Yeni yaşın sana sağlık, mutluluk ve kalbinden geçen tüm güzellikleri getirsin {isim}. Doğum günün kutlu olsun!',
                    'Dünyaya gelişinle etrafına saçtığın neşe hiç eksilmesin {isim}. Birlikte nice güzel yaşlara!',
                    'Hayatın bu çiçekler gibi rengarenk, taptaze ve huzur dolu olsun. İyi ki doğdun, iyi ki varsın {isim}!',
                    'Gülümsemen hiç solmasın, her yeni yaşın bir öncekinden çok daha güzel olsun. Mutlu yıllar!',
                ],
                'siirsel' => [
                    'Zamanın akıp giden nehrinde ömrüne konan her yeni gün sana tazelik ve bereket getirsin {isim}. Doğum günün kutlu olsun.',
                    'Açan her çiçek gibi ömrünün bu yeni sayfası da zarafet ve umutla dolsun. Nice aydınlık yaşlara.',
                ],
                'kisa' => [
                    'Doğum günün kutlu olsun {isim}, nice mutlu yaşlara!',
                    'Yeni yaşın sağlık ve huzur getirsin. İyi ki doğdun!',
                    'En güzel yaşın olsun {isim}. Mutlu yıllar!',
                ],
                'resmi' => [
                    'Yeni yaşınızı en içten dileklerimle kutlar, sağlık ve başarı dolu bir yıl temenni ederim.',
                    'Doğum gününüz kutlu olsun; yeni yaşınızın size ve ailenize esenlik getirmesini dilerim.',
                ],
            ],

            'ozur' => [
                'samimi' => [
                    '{isim}, seni kırdığım her saniye için çok üzgünüm. Lütfen bu çiçeklerin kokusuyla kırgınlığımızı geride bırakalım.',
                    'İstemeden üzdüğüm o güzel kalbini yeniden kazanmak için buradayım {isim}. Özür dilerim, beni affet.',
                    'Bazen kelimeler yanlış çıkar ama kalbimdeki sevgi hep aynı. Kalbini kırdığım için çok pişmanım, affet beni.',
                ],
                'siirsel' => [
                    'Kırılan bir dalı onarmanın zarafetiyle geldim kapına {isim}. Affın bahar gibi sarsın gönlümüzü.',
                    'Gözlerindeki hüznün sebebi olduğum için kalbim buruk... Bu taze güller samimi pişmanlığımın elçisi olsun.',
                ],
                'kisa' => [
                    'Seni kırdığım için çok özür dilerim {isim}. Lütfen beni affet.',
                    'Kalbini kırdığım için çok üzgünüm. Seni seviyorum.',
                ],
                'resmi' => [
                    'Yaşanan aksaklık ve yanlış anlaşılmadan dolayı derin üzüntülerimi bildirir, anlayışınızı rica ederim.',
                ],
            ],

            'tebrik' => [
                'samimi' => [
                    'Yeni işin ve başarın sana uğur getirsin {isim}! Hak ettiğin yerdesin, gurur duyuyorum seninle.',
                    'Emeklerinin karşılığını aldığın bu harika adımı gönülden kutlarım. Yeni görevinde sonsuz başarılar!',
                    'Başarılarının devamını dilerim {isim}. Yolun her zaman açık ve aydınlık olsun!',
                ],
                'siirsel' => [
                    'Alın terinin ve azminin yeşerdiği bu kutlu yolda adımların daima zafere çıksın {isim}. Tebrik ederim.',
                ],
                'kisa' => [
                    'Tebrik eder, başarılarının devamını dilerim {isim}!',
                    'Yeni görevin hayırlı ve uğurlu olsun.',
                ],
                'resmi' => [
                    'Yeni görevinizi tebrik eder, çalışma hayatınızda üstün başarılar temenni ederim.',
                    'Kazanmış olduğunuz bu kıymetli başarıyı en içten dileklerimle kutlar, saygılar sunarım.',
                ],
            ],

            'anne_baba' => [
                'samimi' => [
                    'Canım annem, karşılıksız sevgin ve şefkatin ömrümün en büyük sığınağı. İyi ki varsın, seni çok seviyorum.',
                    'Dünyanın en tatlı annesine... Emeklerin ve duaların için teşekkür ederim, kokun hep üzerimde olsun.',
                    'Canım babam, dağ gibi arkamda durduğun her gün için minnettarım. Varlığın gücüm.',
                ],
                'siirsel' => [
                    'Cennetin kokusunu ellerinde taşıyan canım annem... Varlığın ruhumun en derin huzurudur.',
                ],
                'kisa' => [
                    'Canım annem, seni çok seviyorum. İyi ki varsın!',
                    'Dünyanın en fedakar annesine, sevgilerimle...',
                ],
                'resmi' => [
                    'Kıymetli büyüğüm, üzerimizdeki sonsuz emeğiniz ve sevginiz için hürmetlerimi sunarım.',
                ],
            ],

            'gecmis_olsun' => [
                'samimi' => [
                    '{isim}, çok geçmiş olsun. Bu çiçekler sana moral ve şifa getirsin, en kısa zamanda eski enerjinle aramıza dön!',
                    'Hemen iyileşip güzel gülüşünle ortamı aydınlatmanı sabırsızlıkla bekliyoruz. Acil şifalar dilerim {isim}.',
                ],
                'siirsel' => [
                    'Baharın toprağa can verdiği gibi, bu taze tomurcuklar da bedenine tez elden şifa ve ferahlık getirsin.',
                ],
                'kisa' => [
                    'Çok geçmiş olsun {isim}, acil şifalar dilerim.',
                    'Tez vakitte sağlığına kavuşmanı temenni ederim.',
                ],
                'resmi' => [
                    'Geçmiş olsun dileklerimi sunar, en kısa sürede sağlığınıza kavuşmanızı temenni ederim.',
                ],
            ],

            'tesekkur' => [
                'samimi' => [
                    'İçtenliğin, desteğin ve yanımda oluşun için kalpten teşekkür ederim {isim}. İyi ki varsın!',
                    'Bana kattığın her güzel an ve değerli yardımın için çok teşekkür ederim.',
                ],
                'siirsel' => [
                    'Gönül bahçeme kattığın zarafet ve nezaket için şükranlarımla {isim}.',
                ],
                'kisa' => [
                    'Her şey için çok teşekkür ederim {isim}!',
                    'Desteğiniz ve nezaketiniz için teşekkürler.',
                ],
                'resmi' => [
                    'Göstermiş olduğunuz yakın ilgi ve nazik destek için teşekkür eder, saygılarımı sunarım.',
                ],
            ],
        ];

        return $templates[$category][$tone] ?? $templates['romantik']['samimi'];
    }
}
