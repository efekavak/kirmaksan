<?php
/** Blog sayfası — content/<dil>/blog-sayfa.json. Yazılar Blog menüsünde. */
return [
    'dosya'    => 'blog-sayfa',
    'duzen'    => 'wp',
    'site'     => '/blog',
    'aciklama' => 'Blog sayfasının başlığı ve Google görünümü. Yazılar Blog menüsünden yönetilir.',
    'bolumler' => [
        'ust' => km_ust_bolumu(),
        'seo' => km_seo_bolumu(),
    ],
];
