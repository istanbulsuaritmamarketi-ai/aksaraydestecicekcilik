<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Online satış anahtarı
    |--------------------------------------------------------------------------
    |
    | ETBİS kaydı tamamlanana kadar kapalıdır: ürünler görünür; fiyat, sepet,
    | ödeme, kupon ve kampanyalar gösterilmez, satış adresleri çalışmaz.
    |
    | Satışı açmak için .env dosyasına SATIS_ACIK=true yazıp
    | "php artisan optimize:clear" komutunu çalıştırın.
    |
    */

    'satis_acik' => (bool) env('SATIS_ACIK', false),

];
