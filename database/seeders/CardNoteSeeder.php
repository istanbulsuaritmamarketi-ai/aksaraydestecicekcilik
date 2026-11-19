<?php

namespace Database\Seeders;

use App\Models\CardNote;
use Illuminate\Database\Seeder;

class CardNoteSeeder extends Seeder
{
    public function run(): void
    {
        $notes = [
            // Aşk & Sevgiliye
            [
                'category' => 'Aşk & Sevgiliye',
                'title' => 'Kalbimin En Güzel Çiçeği',
                'content' => 'Gözlerinin güzelliği yanında bu çiçekler sönük kalsa da, sana olan sevgimin küçük bir ifadesi. Seni çok seviyorum.',
                'sort_order' => 1,
            ],
            [
                'category' => 'Aşk & Sevgiliye',
                'title' => 'Her Günüm Seninle Güzel',
                'content' => 'Hayatıma kattığın tüm renkler ve huzur için teşekkür ederim. İyi ki varsın, hep yanımda kal.',
                'sort_order' => 2,
            ],
            [
                'category' => 'Aşk & Sevgiliye',
                'title' => 'Günün Neşesi Olsun',
                'content' => 'Gününün bu çiçekler kadar taze ve neşe dolu geçmesi dileğiyle... Aklım da kalbim de hep sende.',
                'sort_order' => 3,
            ],

            // Doğum Günü
            [
                'category' => 'Doğum Günü',
                'title' => 'İyi ki Doğdun Hayatıma',
                'content' => 'Yeni yaşın sana tüm güzellikleri, sağlığı ve mutluluğu getirsin. Doğum günün kutlu olsun, iyi ki varsın!',
                'sort_order' => 1,
            ],
            [
                'category' => 'Doğum Günü',
                'title' => 'Tüm Dileklerin Gerçek Olsun',
                'content' => 'Pastandaki mumları üflerken tuttuğun tüm güzel dileklerin gerçeğe dönüştüğü harika bir yaş dilerim.',
                'sort_order' => 2,
            ],

            // Özür Dilerim
            [
                'category' => 'Özür Dilerim',
                'title' => 'Beni Affet Lütfen',
                'content' => 'Seni kırmak dünyada isteyeceğim en son şeydi. Lütfen kalbini kırdığım için beni bağışla, seni çok seviyorum.',
                'sort_order' => 1,
            ],
            [
                'category' => 'Özür Dilerim',
                'title' => 'Yeniden Gülümsemen İçin',
                'content' => 'Biten bir tartışmanın yerine, yüzünde yeniden açacak tatlı bir tebessüm bırakabilmek umuduyla...',
                'sort_order' => 2,
            ],

            // Tebrik & Yeni İş
            [
                'category' => 'Tebrik & Yeni İş',
                'title' => 'Yeni Görevinde Başarılar',
                'content' => 'Yeni adımında ve kariyer yolculuğunda üstün başarılar dilerim. Hak ettiğin güzel yerdesin, yolun daima açık olsun.',
                'sort_order' => 1,
            ],
            [
                'category' => 'Tebrik & Yeni İş',
                'title' => 'Gurur Duyuyoruz',
                'content' => 'Emeğinin karşılığını aldığın bu güzel başarıyı en içten dileklerimizle kutlar, daim olmasını dileriz.',
                'sort_order' => 2,
            ],

            // Anneler & Özel Gün
            [
                'category' => 'Anneler & Aile',
                'title' => 'Canım Anneme',
                'content' => 'Dünyanın en şefkatli, en fedakar ve en güzel annesine... Varlığın başımızın tacı, iyi ki varsın canım annem.',
                'sort_order' => 1,
            ],
            [
                'category' => 'Anneler & Aile',
                'title' => 'Huzurumuz Sen',
                'content' => 'Bize öğrettiğin tüm güzellikler ve karşılıksız sevgin için teşekkür ederiz. Seni çok seviyoruz.',
                'sort_order' => 2,
            ],

            // Geçmiş Olsun
            [
                'category' => 'Geçmiş Olsun',
                'title' => 'Acil Şifalar Dilerim',
                'content' => 'En kısa sürede sağlığına kavuşup aramıza dönmen dileğiyle. Çok geçmiş olsun, dualarımız seninle.',
                'sort_order' => 1,
            ],
        ];

        foreach ($notes as $note) {
            CardNote::updateOrCreate(
                ['title' => $note['title'], 'category' => $note['category']],
                [
                    'content' => $note['content'],
                    'sort_order' => $note['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
