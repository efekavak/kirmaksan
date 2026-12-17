<?php
declare(strict_types=1);

/**
 * İçerik okuma (panel tarafı) — content/{tr,en}/*.json. Sitenin kendi okuyucusu app/veri.php › icerik().
 * Content::load yayındakileri verir (taslak hizmet, gizli SSS düşer); ham okuma panelin icerik_oku()'su (admin/cekirdek/icerik.php).
 */

final class Content
{
    private static array $cache = [];

    public static function load(string $file, ?string $lang = null): array
    {
        $lang = in_array($lang, MK_LANGS, true) ? $lang : 'tr';
        $key  = $lang . '/' . $file;
        if (isset(self::$cache[$key])) {
            return self::$cache[$key];
        }
        $path = MK_CONTENT . '/' . $lang . '/' . basename($file) . '.json';
        $data = is_file($path) ? json_decode((string) file_get_contents($path), true) : null;
        if (!is_array($data)) {
            $data = [];
        }
        return self::$cache[$key] = self::yayindakiler($file, $data);
    }

    private static function yayindakiler(string $file, array $data): array
    {
        if ($file === 'urunler' && isset($data['urunler'])) {
            $data['urunler'] = array_values(array_filter($data['urunler'], static fn(array $u): bool => ($u['durum'] ?? 'yayinda') === 'yayinda'));
        }
        return $data;
    }

    /** Noktalı yol ile derin okuma: Content::get('home', 'meta.title') */
    public static function get(string $file, string $path, mixed $fallback = ''): mixed
    {
        $node = self::load($file);
        foreach (explode('.', $path) as $seg) {
            if (!is_array($node) || !array_key_exists($seg, $node)) {
                return $fallback;
            }
            $node = $node[$seg];
        }
        return $node;
    }
}
