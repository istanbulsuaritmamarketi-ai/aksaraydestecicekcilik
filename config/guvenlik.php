<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Sızmış şifreler
    |--------------------------------------------------------------------------
    |
    | Bu şifreler bir dönem herkese açık kod deposunda düz yazıyla durdu; burada
    | yalnızca SHA-256 özetleri vardır. Yönetim yetkisi olan hesaplar bunlarla
    | giriş yapamaz. Yeni şifre vermek için: php artisan admin:sifre
    |
    */

    'sizan_sifreler' => [
        '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9',
        '5e17870c28b4ebcda16f3f2ac2d8a2a99257130187f3ca95949b6a264c4e4715',
        '5e884898da28047151d0e56f8dc6292773603d0d6aabbdd62a11ef721d1542d8',
        '7e87f5620fe3a9116edbfd7d792d0bacfb604d709ab93979d1858be757dfb224',
        '88c0b8ebc957661c2a9205333a2ebcbcb06394b6290edfc7020cf071e870e885',
        '8c6976e5b5410415bde908bd4dee15dfb167a9c873fc4bb8a81f6f2ab448a918',
        '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92',
        'd437ef7edcc6315a10ded3c67c8f0bfe82971788210e1a3cc8ef9104981ae3f7',
        'de806c0abcf02c08967d705ad5ce9b17bab4e85b1eee07dc8cf7331a8741ba6e',
    ],

    /*
    |--------------------------------------------------------------------------
    | İlk yönetici şifresi
    |--------------------------------------------------------------------------
    |
    | Tohumlayıcılar yönetici hesabını ilk kez oluştururken bunu kullanır.
    | Boş bırakılırsa rastgele bir şifre üretilir ve ekrana yazılır.
    |
    */

    'ilk_yonetici_sifresi' => env('ILK_YONETICI_SIFRESI'),

];
