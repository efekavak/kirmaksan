<?php
declare(strict_types=1);

/**
 * İletişim formu kaydı (Kırmaksan, 2026-12-17). Gönderi ÖNCE storage/teklifler.jsonl'e yazılır (panel › Gelen Kutusu
 * okur), sonra bildirim e-postası gider: panelde SMTP ayarlıysa onunla (app/panel/eposta.php), değilse PHP mail().
 * E-posta gitmese de talep kaybolmaz; ziyaretçiye "alındı" denir. Aynı IP'den 10 dakikada en fazla 5 gönderi.
 */

defined('MK_ROOT') || define('MK_ROOT', dirname(__DIR__));
defined('MK_FORM_TO') || define('MK_FORM_TO', 'info@kirmaksan.com.tr');
defined('MK_FORM_LOG') || define('MK_FORM_LOG', MK_ROOT . '/storage/teklifler.jsonl');
require_once __DIR__ . '/panel/eposta.php';
date_default_timezone_set('Europe/Istanbul');

/** Aynı IP'nin son 10 dakikadaki gönderi sayısı sınırı aşıldı mı? (IP özetle tutulur, açık yazılmaz) */
function form_sinirda(): bool
{
    $dosya = MK_ROOT . '/storage/form-sinir.json';
    $ip    = substr(hash('sha256', (string) ($_SERVER['REMOTE_ADDR'] ?? '')), 0, 16);
    $v     = is_file($dosya) ? json_decode((string) file_get_contents($dosya), true) : [];
    $v     = is_array($v) ? $v : [];
    $simdi = time();
    foreach ($v as $k => $zamanlar) {
        $v[$k] = array_values(array_filter((array) $zamanlar, static fn($z): bool => is_int($z) && $z > $simdi - 600));
        if ($v[$k] === []) unset($v[$k]);
    }
    $dolu = count($v[$ip] ?? []) >= 5;
    if (!$dolu) {
        $v[$ip][] = $simdi;
    }
    @file_put_contents($dosya, (string) json_encode($v), LOCK_EX);
    return $dolu;
}

/** Talebi kaydeder ve bildirimi gönderir. Kayıt yazılamazsa false (ziyaretçiye hata gösterilir). */
function form_kaydet(array $form, string $dil): bool
{
    $kayit = [
        'name' => $form['ad'], 'phone' => $form['telefon'], 'email' => $form['eposta'], 'service' => '',
        'message' => $form['mesaj'], 'time' => date('c'), 'page' => 'iletisim', 'lang' => $dil, 'kvkk' => true,
    ];
    if (!is_dir(MK_ROOT . '/storage')) {
        @mkdir(MK_ROOT . '/storage', 0775, true);
    }
    if (@file_put_contents(MK_FORM_LOG, json_encode($kayit, JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND | LOCK_EX) === false) {
        return false;
    }
    @chmod(MK_FORM_LOG, 0660);

    $konu  = 'Web sitesi mesajı: ' . $form['ad'];
    $metin = "Ad Soyad: {$form['ad']}\nTelefon: {$form['telefon']}\nE-posta: {$form['eposta']}\nDil: " . strtoupper($dil)
           . "\n\n{$form['mesaj']}\n\nBu mesaj panelde Gelen Kutusu'nda da kayıtlı.\n";
    $ayar  = eposta_ayarlari();
    try {
        $alicilar = eposta_adresleri((string) $ayar['alicilar']) ?: [MK_FORM_TO];
        if (eposta_hazir($ayar)) {
            eposta_gonder($alicilar, $konu, $metin, $form['eposta'] !== '' ? $form['eposta'] : null, $ayar);
        } else {
            $basliklar = 'Content-Type: text/plain; charset=UTF-8';
            if ($form['eposta'] !== '') $basliklar .= "\r\nReply-To: " . str_replace(["\r", "\n"], '', $form['eposta']);
            @mail(implode(', ', $alicilar), eposta_baslik($konu), $metin, $basliklar);
        }
    } catch (RuntimeException) {
        // Bildirim gitmedi: talep kayıtlı, panel e-posta sağlık kartında hata görünür.
    }
    return true;
}
