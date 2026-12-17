<?php
declare(strict_types=1);

/**
 * E-posta gönderimi — kütüphanesiz SMTP istemcisi (STARTTLS / SSL, AUTH LOGIN, UTF-8).
 *
 * Ayarlar storage/eposta.json'da (depoya girmez, web'den kapalı; SMTP şifresi içerir) ve yalnız
 * panelden (Site Ayarları › E-posta) yazılır. Son gönderimin sonucu storage/eposta-durum.json'a
 * düşer: paneldeki sağlık kartı ve "Bekleyen işler" oradan okur. Gönderim hatası çağıranı
 * durdurmaz — teklif formu talebi zaten dosyaya yazmış olur.
 */

const EPOSTA_AYAR  = MK_ROOT . '/storage/eposta.json';
const EPOSTA_DURUM = MK_ROOT . '/storage/eposta-durum.json';
const EPOSTA_SURE  = 10;   // bağlantı ve her yanıt için saniye

/** Kayıtlı ayarlar, eksik anahtar varsayılanıyla. */
function eposta_ayarlari(): array
{
    $v = is_file(EPOSTA_AYAR) ? json_decode((string) file_get_contents(EPOSTA_AYAR), true) : null;
    return (is_array($v) ? $v : []) + [
        'acik' => false, 'sunucu' => '', 'port' => 587, 'guvenlik' => 'tls', 'kullanici' => '', 'sifre' => '',
        'gonderen' => '', 'gonderen_ad' => 'Kırmaksan', 'alicilar' => MK_FORM_TO,
    ];
}

/** Gönderim açık ve en az sunucu + gönderen adresi yazılı mı. */
function eposta_hazir(?array $ayar = null): bool
{
    $a = $ayar ?? eposta_ayarlari();
    return !empty($a['acik']) && $a['sunucu'] !== '' && filter_var($a['gonderen'], FILTER_VALIDATE_EMAIL) !== false;
}

/** "a@x.com, b@y.com" → geçerli adresler. */
function eposta_adresleri(string $metin): array
{
    $liste = array_filter(array_map('trim', preg_split('/[,;\s]+/', $metin) ?: []));
    return array_values(array_filter($liste, static fn(string $a): bool => filter_var($a, FILTER_VALIDATE_EMAIL) !== false));
}

function eposta_durum(): array
{
    $v = is_file(EPOSTA_DURUM) ? json_decode((string) file_get_contents(EPOSTA_DURUM), true) : null;
    return is_array($v) ? $v : [];
}

function eposta_durum_yaz(bool $ok, string $not): void
{
    $d = eposta_durum();
    $d[$ok ? 'son_basari' : 'son_hata'] = ['zaman' => time(), 'not' => mb_substr($not, 0, 300)];
    $d['son_sonuc'] = $ok ? 'basari' : 'hata';
    @file_put_contents(EPOSTA_DURUM, (string) json_encode($d, JSON_UNESCAPED_UNICODE), LOCK_EX);
    @chmod(EPOSTA_DURUM, 0660);
}

/** Başlık değeri: satır sonu atılır (başlık enjeksiyonu), Türkçe karakter varsa MIME kodlanır. */
function eposta_baslik(string $s): string
{
    $s = trim(str_replace(["\r", "\n"], ' ', $s));
    return preg_match('/[^\x20-\x7e]/', $s) ? '=?UTF-8?B?' . base64_encode($s) . '?=' : $s;
}

/**
 * Düz metin e-posta gönderir. Hata olursa sunucunun yanıtıyla RuntimeException fırlatır
 * (şifre iletiye girmez). Sonuç durum dosyasına yazılır.
 */
function eposta_gonder(array $alicilar, string $konu, string $metin, ?string $yanitla = null, ?array $ayar = null): void
{
    $a = $ayar ?? eposta_ayarlari();
    try {
        if (!eposta_hazir($a)) {
            throw new RuntimeException('E-posta gönderimi ayarlı değil ya da kapalı.');
        }
        $alicilar = array_values(array_filter($alicilar, static fn($x): bool => is_string($x) && filter_var($x, FILTER_VALIDATE_EMAIL) !== false));
        if ($alicilar === []) {
            throw new RuntimeException('Geçerli alıcı adresi yok.');
        }
        smtp_gonder($a, $alicilar, $konu, $metin, $yanitla !== null && filter_var($yanitla, FILTER_VALIDATE_EMAIL) ? $yanitla : null);
    } catch (RuntimeException $h) {
        eposta_durum_yaz(false, $h->getMessage());
        throw $h;
    }
    eposta_durum_yaz(true, 'Gönderildi: ' . implode(', ', $alicilar));
}

function smtp_gonder(array $a, array $alicilar, string $konu, string $metin, ?string $yanitla): void
{
    $port = (int) $a['port'] ?: 587;
    $ssl  = $a['guvenlik'] === 'ssl';
    $baglam = stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true, 'SNI_enabled' => true, 'peer_name' => $a['sunucu']]]);
    $s = @stream_socket_client(($ssl ? 'ssl://' : 'tcp://') . $a['sunucu'] . ':' . $port, $no, $mesaj, EPOSTA_SURE, STREAM_CLIENT_CONNECT, $baglam);
    if ($s === false) {
        throw new RuntimeException("Sunucuya bağlanılamadı ({$a['sunucu']}:$port): " . ($mesaj ?: 'yanıt yok'));
    }
    stream_set_timeout($s, EPOSTA_SURE);

    // Çok satırlı yanıtı ("250-…" … "250 …") okur, kodu beklenenlerden biri değilse hata verir
    $oku = static function (array $beklenen) use ($s): string {
        $yanit = '';
        while (($satir = fgets($s, 1024)) !== false) {
            $yanit .= $satir;
            if (strlen($satir) < 4 || $satir[3] === ' ') {
                break;
            }
        }
        $kod = (int) substr($yanit, 0, 3);
        if (!in_array($kod, $beklenen, true)) {
            throw new RuntimeException('Sunucu reddetti: ' . (trim($yanit) !== '' ? trim(preg_replace('/\s+/', ' ', $yanit)) : 'zaman aşımı'));
        }
        return $yanit;
    };
    $yaz = static function (string $komut) use ($s): void {
        fwrite($s, $komut . "\r\n");
    };

    try {
        $oku([220]);
        $alan = substr((string) strrchr((string) $a['gonderen'], '@'), 1) ?: 'localhost';
        $yaz('EHLO ' . $alan);
        $ehlo = $oku([250]);
        if ($a['guvenlik'] === 'tls') {
            if (stripos($ehlo, 'STARTTLS') === false) {
                throw new RuntimeException('Sunucu STARTTLS desteklemiyor; güvenlik ayarını “SSL/TLS (465)” ya da “Yok” yapın.');
            }
            $yaz('STARTTLS');
            $oku([220]);
            if (!@stream_socket_enable_crypto($s, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new RuntimeException('Şifreli bağlantı kurulamadı (sertifika doğrulanamadı).');
            }
            $yaz('EHLO ' . $alan);
            $oku([250]);
        }
        if ($a['kullanici'] !== '') {
            $yaz('AUTH LOGIN');
            $oku([334]);
            $yaz(base64_encode((string) $a['kullanici']));
            $oku([334]);
            $yaz(base64_encode((string) $a['sifre']));
            try {
                $oku([235]);
            } catch (RuntimeException) {
                throw new RuntimeException('Kullanıcı adı veya şifre kabul edilmedi.');
            }
        }
        $yaz('MAIL FROM:<' . $a['gonderen'] . '>');
        $oku([250]);
        foreach ($alicilar as $al) {
            $yaz('RCPT TO:<' . $al . '>');
            $oku([250, 251]);
        }
        $yaz('DATA');
        $oku([354]);

        $basliklar = [
            'Date: ' . date('r'),
            'From: ' . eposta_baslik((string) $a['gonderen_ad']) . ' <' . $a['gonderen'] . '>',
            'To: ' . implode(', ', $alicilar),
            'Subject: ' . eposta_baslik($konu),
            'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . $alan . '>',
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: base64',
        ];
        if ($yanitla !== null) {
            $basliklar[] = 'Reply-To: ' . $yanitla;
        }
        // base64 gövde: satırlar 76 karakter, hiçbiri "." ile başlamaz (DATA sonu karışmaz)
        fwrite($s, implode("\r\n", $basliklar) . "\r\n\r\n" . rtrim(chunk_split(base64_encode(str_replace(["\r\n", "\r"], "\n", $metin)), 76, "\r\n")) . "\r\n.\r\n");
        $oku([250]);
        $yaz('QUIT');
    } finally {
        fclose($s);
    }
}
