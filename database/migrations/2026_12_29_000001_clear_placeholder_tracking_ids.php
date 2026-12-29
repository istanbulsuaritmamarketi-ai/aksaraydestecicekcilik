<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Örnek kurulumdan kalan uydurma kimlikler: ziyaret bilgisi başkasına ait olabilecek hesaplara gidiyordu. */
    private const ORNEK_KIMLIKLER = [
        'google_analytics_id' => 'G-DESTECICEK2026',
        'meta_pixel_id' => '123456789012345',
        'google_ads_id' => 'AW-987654321',
    ];

    public function up(): void
    {
        foreach (self::ORNEK_KIMLIKLER as $anahtar => $deger) {
            DB::table('settings')->where('key', $anahtar)->where('value', $deger)->update(['value' => '']);
        }
    }

    public function down(): void
    {
        // Uydurma kimlikler bilerek geri yüklenmez.
    }
};
