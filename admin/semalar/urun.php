<?php
/** Tek ürün — content/<dil>/urunler.json › urunler[<sıra>]. $arg['urun'] ürünün kimliğidir (dekantor …). */
$key = (string) ($arg['urun'] ?? '');
$i   = km_urun_sirasi($key);
if ($i === null) {
    throw new RuntimeException('Ürün bulunamadı; silinmiş olabilir.');
}
$u = "urunler.$i";
$gruplar = array_column(icerik_oku('urunler')['gruplar'] ?? [], 'baslik', 'key');
return [
    'dosya'    => 'urunler',
    'duzen'    => 'wp',
    'site'     => '/urunler/' . $key,
    'aciklama' => 'Ürün sayfasının metinleri, modelleri ve görselleri.',
    'yayinla'  => [
        ['yol' => "$u.durum", 'tip' => 'secim', 'etiket' => 'Durum', 'secenekler' => ['yayinda' => 'Yayında — sitede ve menüde görünür', 'taslak' => 'Taslak — sitede görünmez']],
        ['yol' => "$u.grup", 'tip' => 'secim', 'etiket' => 'Grup', 'secenekler' => $gruplar],
    ],
    'bolumler' => [
        'genel' => [
            'baslik'  => 'Genel',
            'acik'    => true,
            'nerede'  => 'Sayfanın başı, menüdeki satır ve ürün kartı.',
            'alanlar' => [
                ['yol' => "$u.ad", 'tip' => 'metin', 'etiket' => 'Ürünün adı', 'h1' => true, 'seo_rol' => 'baslik_yedek', 'zorunlu' => true, 'max' => 60],
                ['yol' => "$u.ozellik", 'tip' => 'metin', 'etiket' => 'Kısa özellik', 'yarim' => true, 'max' => 60, 'ipucu' => 'Menüde adın altında; ör. 50 – 850 kg/saat'],
                ['yol' => "$u.kisa", 'tip' => 'uzun', 'etiket' => 'Kart metni', 'seo_rol' => 'aciklama_yedek', 'satir' => 2, 'max' => 200, 'ipucu' => 'Ürün kartlarında görünen tek cümle.'],
                ['yol' => "$u.hakkinda", 'tip' => 'metin', 'etiket' => 'Tanıtım başlığı', 'zorunlu' => true, 'max' => 80, 'ipucu' => 'ör. Dekantör Hakkında'],
                ['yol' => "$u.ozet", 'tip' => 'uzun', 'etiket' => 'Tanıtım özeti', 'satir' => 3, 'max' => 600],
                km_paragraflar("$u.giris", 'Tanıtım paragrafları'),
            ],
        ],
        'gorsel' => [
            'baslik'  => 'Ürün Görseli',
            'yer'     => 'yan',
            'nerede'  => 'Sayfanın başındaki büyük görsel ve menüdeki küçük görsel.',
            'alanlar' => [
                ['yol' => "$u.gorsel", 'tip' => 'gorsel', 'etiket' => 'Ürün görseli', 'zorunlu' => true],
                ['yol' => "$u.beyaz", 'tip' => 'onay', 'etiket' => 'Görselin zemini beyaz', 'ipucu' => 'İşaretliyse görsel beyaz kutuda, kenarları kırpılmadan basılır.'],
                ['yol' => "$u.menu_gorsel", 'tip' => 'gorsel', 'etiket' => 'Menü görseli', 'zorunlu' => true, 'ipucu' => 'Ürünler açılır menüsünde ürünün üstüne gelince görünür.'],
            ],
        ],
        'ozellikler' => [
            'baslik'  => 'Özellikler',
            'nerede'  => 'Tanıtımın altındaki onay işaretli maddeler ve seçenek listesi. Boş liste sitede görünmez.',
            'alanlar' => [
                ['yol' => "$u.ozellikler", 'tip' => 'liste_metin', 'etiket' => 'Öne çıkan özellikler', 'oge' => 'Özellik', 'max' => 120, 'max_oge' => 10],
                ['yol' => "$u.secenek.baslik", 'tip' => 'metin', 'etiket' => 'Seçenek listesinin başlığı', 'max' => 60],
                ['yol' => "$u.secenek.liste", 'tip' => 'liste_metin', 'etiket' => 'Seçenekler', 'oge' => 'Seçenek', 'max' => 120, 'max_oge' => 12],
            ],
        ],
        'modeller' => [
            'baslik'  => 'Modeller',
            'nerede'  => 'Soldaki model listesi, sağda seçilen modelin görseli ve metni.',
            'alanlar' => [
                ['yol' => "$u.modeller", 'tip' => 'liste', 'etiket' => 'Modeller', 'oge' => 'Model', 'max_oge' => 20, 'yeni' => ['ad' => '', 'ozellik' => '', 'metin' => '', 'gorsel' => ''], 'alanlar' => [
                    ['yol' => 'ad', 'tip' => 'metin', 'etiket' => 'Model adı', 'yarim' => true, 'zorunlu' => true, 'max' => 60],
                    ['yol' => 'ozellik', 'tip' => 'metin', 'etiket' => 'Kısa özellik', 'yarim' => true, 'max' => 60],
                    ['yol' => 'metin', 'tip' => 'uzun', 'etiket' => 'Metin', 'satir' => 3, 'max' => 800],
                    ['yol' => 'gorsel', 'tip' => 'gorsel', 'etiket' => 'Görsel', 'ipucu' => 'Boşsa ürün görseli kullanılır.'],
                ]],
            ],
        ],
        'detay' => [
            'baslik'  => 'Detaylar',
            'nerede'  => 'Başlıklı açıklama blokları (ör. Hat Nasıl Çalışır?).',
            'alanlar' => [
                ['yol' => "$u.detay", 'tip' => 'liste', 'etiket' => 'Bloklar', 'oge' => 'Blok', 'max_oge' => 10, 'yeni' => ['baslik' => '', 'paragraflar' => []], 'alanlar' => [
                    ['yol' => 'baslik', 'tip' => 'metin', 'etiket' => 'Başlık', 'zorunlu' => true, 'max' => 80],
                    km_paragraflar('paragraflar', 'Paragraflar', true),
                ]],
            ],
        ],
        'parcalar' => [
            'baslik'  => 'Hat Bileşenleri ve Teknik Tablolar',
            'nerede'  => 'Kaydırmalı bileşen görselleri ve altındaki teknik tablo görselleri.',
            'alanlar' => [
                ['yol' => "$u.parcalar", 'tip' => 'liste', 'izgara' => true, 'etiket' => 'Bileşenler', 'oge' => 'Bileşen', 'max_oge' => 30, 'yeni' => ['ad' => '', 'gorsel' => ''], 'alanlar' => [
                    ['yol' => 'gorsel', 'tip' => 'gorsel', 'etiket' => 'Görsel', 'zorunlu' => true],
                    ['yol' => 'ad', 'tip' => 'metin', 'etiket' => 'Adı', 'zorunlu' => true, 'max' => 80],
                ]],
                ['yol' => "$u.tablolar", 'tip' => 'liste', 'izgara' => true, 'etiket' => 'Teknik tablolar', 'oge' => 'Tablo', 'max_oge' => 10, 'yeni' => ['ad' => '', 'gorsel' => ''], 'alanlar' => [
                    ['yol' => 'gorsel', 'tip' => 'gorsel', 'etiket' => 'Tablo görseli', 'zorunlu' => true],
                    ['yol' => 'ad', 'tip' => 'metin', 'etiket' => 'Başlığı', 'zorunlu' => true, 'max' => 120],
                ]],
            ],
        ],
        'galeri' => [
            'baslik'  => 'Galeri',
            'nerede'  => 'Sayfanın sonundaki fotoğraflar. Boşsa bölüm görünmez.',
            'alanlar' => [
                ['yol' => "$u.galeri", 'tip' => 'liste', 'izgara' => true, 'etiket' => 'Fotoğraflar', 'oge' => 'Fotoğraf', 'max_oge' => 30, 'yeni' => ['gorsel' => ''], 'alanlar' => [
                    ['yol' => 'gorsel', 'tip' => 'gorsel', 'etiket' => 'Fotoğraf', 'zorunlu' => true],
                ]],
            ],
        ],
        'seo' => km_seo_bolumu("$u.seo"),
    ],
];
