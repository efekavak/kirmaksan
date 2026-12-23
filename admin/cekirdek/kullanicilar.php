<?php
declare(strict_types=1);

/**
 * Panel kullanıcıları — storage/panel-kullanicilar.json (depo dışı, web'den kapalı).
 *
 * Dosya yoksa tek hesap app/panel-hesap.php'den (pcfg('giris')) okunur; ilk değişiklikte
 * (ör. ilk girişte "son giriş" yazılırken) dosyaya geçer. Parolalar yalnız password_hash().
 * Her hesabın 'surum'u var: şifre değişince, hesap pasifleşince ya da "Oturumları kapat"
 * denince artar; o hesabın açık oturumları bir sonraki istekte düşer (oturum_acik()).
 */

/**
 * Yerel geliştirme: istek bu makineden ve localhost adıyla geliyorsa panel şifresiz açılır
 * (giriş formunda alanlar boş bırakılınca). Canlıda REMOTE_ADDR döngü adresi olmadığı için
 * her zaman false; orada kurulum anahtarı + şifre akışı aynen geçerli.
 */
function panel_yerel(): bool
{
    return in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true)
        && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
}

function kullanici_dosyasi(): string
{
    return MK_ROOT . '/storage/panel-kullanicilar.json';
}

/** @return list<array{id: string, ad: string, kullanici: string, eposta: string, hash: string, aktif: bool, son_giris: int, surum: int}> */
function kullanicilar(): array
{
    $dosya = kullanici_dosyasi();
    if (is_file($dosya)) {
        $liste = json_decode((string) file_get_contents($dosya), true);
        if (is_array($liste)) {
            return array_values($liste);
        }
    }
    $hesap = pcfg('giris');
    if (empty($hesap['hash']) && !panel_yerel()) {
        return [];
    }
    return [[
        'id' => 'k1', 'ad' => (string) ($hesap['ad'] ?? $hesap['kullanici']), 'kullanici' => (string) $hesap['kullanici'], 'eposta' => '',
        'hash' => (string) $hesap['hash'], 'aktif' => true, 'son_giris' => 0, 'surum' => 1,
    ]];
}

function kullanicilari_yaz(array $liste): void
{
    $dosya  = kullanici_dosyasi();
    $gecici = $dosya . '.' . bin2hex(random_bytes(4)) . '.tmp';
    $json   = json_encode(array_values($liste), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false || @file_put_contents($gecici, $json . "\n", LOCK_EX) === false) {
        throw new RuntimeException('Kullanıcılar kaydedilemedi: storage/ klasörünün yazma izni olmalı.');
    }
    @chmod($gecici, 0600);   // parola özetleri: yalnız sunucu kullanıcısı okur
    if (!@rename($gecici, $dosya)) {
        @unlink($gecici);
        throw new RuntimeException('Kullanıcılar kaydedilemedi.');
    }
}

/** Kullanıcı adına göre (büyük/küçük harf duyarsız) hesabın listedeki sırası; yoksa null. */
function kullanici_sirasi(array $liste, string $kullanici): ?int
{
    foreach ($liste as $i => $k) {
        if (mb_strtolower((string) $k['kullanici']) === mb_strtolower(trim($kullanici))) {
            return $i;
        }
    }
    return null;
}

function kullanici_bul(string $kullanici): ?array
{
    $liste = kullanicilar();
    $i     = kullanici_sirasi($liste, $kullanici);
    return $i === null ? null : $liste[$i];
}

/** Şifre kuralı: en az 10 karakter, en az bir harf ve bir rakam. Uygunsa null. */
function kullanici_sifre_hatasi(string $sifre): ?string
{
    if (mb_strlen($sifre) < 10 || !preg_match('/\pL/u', $sifre) || !preg_match('/\d/', $sifre)) {
        return 'Şifre en az 10 karakter olmalı; en az bir harf ve bir rakam içermeli.';
    }
    return null;
}

function kullanici_bilgi_denetle(string $ad, string $eposta): void
{
    if ($ad === '' || mb_strlen($ad) > 80) {
        throw new RuntimeException('Ad soyad girin (en fazla 80 karakter).');
    }
    if ($eposta !== '' && !filter_var($eposta, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('E-posta geçerli bir adres olmalı.');
    }
}
