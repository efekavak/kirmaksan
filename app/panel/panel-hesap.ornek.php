<?php
declare(strict_types=1);

/**
 * ÖRNEK — bu dosyayı app/panel/panel-hesap.php olarak kopyalayıp doldurun.
 * Gerçek dosya depoya girmez; parolanın hash'i yalnızca sunucuda durur.
 *
 * Hash üretimi:
 *   php -r 'echo password_hash("<sifre>", PASSWORD_BCRYPT);'
 */

return [
    'kullanici' => 'kirmaksan',
    'hash'      => '',           // password_hash() çıktısı — BOŞ bırakılırsa giriş kapalı
    'ad'        => 'Kırmaksan',
    'rol'       => 'yonetici',
];
