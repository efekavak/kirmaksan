<?php
declare(strict_types=1);

/**
 * Eski site (WordPress) → yeni adres, 301. Kaynak: .seokome/yonlendirme.md.
 * Anahtar: eski adres (başta ve sonda / olmadan). Yalnız sondaki /'ı farklı olan adresler burada değil,
 * index.php'deki genel kural tek adımda halleder.
 * Karar bekleyenler EKLENMEDİ: /kariyer, /ar/…, /gr/…, iki yazının makine sayfasıyla birleşmesi.
 */
function km_yonlendirmeler(): array
{
    return [
        'iletisime-gec'                              => 'iletisim',
        'zeytinyagi-uretim-tesisi'                   => 'zeytinyagi-tesisleri',
        'butik-zeytinyagi-uretim-tesisleri'          => 'zeytinyagi-tesisleri/butik',
        'orta-olcekli-zeytinyagi-uretim-tesisleri'   => 'zeytinyagi-tesisleri/orta-olcekli',
        'orta-olcekli-zeytinyagi-uretim-tesisi'      => 'zeytinyagi-tesisleri/orta-olcekli',
        'buyuk-olcekli-zeytinyagi-uretim-tesisleri'  => 'zeytinyagi-tesisleri/buyuk-olcekli',
        'pirina-fabrikalari'                         => 'pirina-tesisleri',
        'dekantorler'                                => 'makineler/dekantor',
        'separatorler'                               => 'makineler/separator',
        'malaksor'                                   => 'makineler/malaksor',
        'kirici'                                     => 'makineler/kirici',
        'zeytin-yikama-makinesi'                     => 'makineler/yikama',
        'zeytin-renk-ayirma-makinasi'                => 'makineler/renk-ayirma',
        'hakkimizda'                                 => 'kurumsal',
        'category/blog'                              => 'blog',
    ];
}
