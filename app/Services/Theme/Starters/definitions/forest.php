<?php

use App\Services\Theme\AuraIdentity;

// Large scenes, full width, one after another.
return [
    'home' => [
        ['hero_banner', ['hero_style' => 'immersive', 'height' => 720, 'height_mobile' => 500, 'width' => 'full', 'padding_top' => 0], [
            ['slide', ['image' => ['picture' => 'wide-forest'], 'image_mobile' => ['photo' => 'fragrance', 'cut' => 'phone'], 'eyebrow' => ['fr' => AuraIdentity::NAME . ', le soir', 'it' => AuraIdentity::NAME . ', la sera', 'en' => AuraIdentity::NAME . ' Evening', 'ar' => 'جوفيلاب في المساء'], 'title' => ['fr' => 'Le soin de fin de journée', 'it' => 'La cura di fine giornata', 'en' => 'Care at the end of the day', 'ar' => 'عناية في آخر اليوم'], 'button_text' => ['fr' => 'Voir la gamme', 'it' => 'Vedi la gamma', 'en' => 'See the range', 'ar' => 'تصفّح التشكيلة'], 'link' => ['to' => 'collection', 'of' => 'all'], 'align' => 'center', 'overlay' => 60]],
        ]],
        ['product_slider', ['title' => ['fr' => 'Meilleures ventes', 'it' => 'I più venduti', 'en' => 'Best sellers', 'ar' => 'الأكثر مبيعًا'], 'source' => 'best_selling', 'style' => 'carousel', 'limit' => 10]],
        ['banner_strip', ['overlay' => 64, 'image' => ['picture' => 'wide-sand'], 'eyebrow' => ['fr' => 'Soins du corps', 'it' => 'Cura del corpo', 'en' => 'Body care', 'ar' => 'العناية بالجسم'], 'title' => ['fr' => 'La même attention, pour tout le corps', 'it' => 'La stessa cura, per tutto il corpo', 'en' => 'The same care, for the whole body', 'ar' => 'العناية نفسها للجسم كله'], 'link' => ['to' => 'category', 'of' => 'body'], 'button_text' => ['fr' => 'Découvrir les soins du corps', 'it' => 'Scopri la cura del corpo', 'en' => 'Discover body care', 'ar' => 'اكتشف العناية بالجسم'], 'width' => 'full', 'height' => 460]],
        ['category_showcase', ['category_id' => ['category' => 'body'], 'style' => 'rail', 'banner' => false]],
        ['category_grid', ['title' => ['fr' => 'Catégories', 'it' => 'Categorie', 'en' => 'Categories', 'ar' => 'الأقسام'], 'style' => 'circles', 'limit' => 8, 'columns' => 8]],
        '@collections' => ['height' => 380, 'columns' => 3, 'section_motion' => 'wipe'],
        ['featured_deal', ['style' => 'rail']],
        ['category_showcase', ['category_id' => ['category' => 'skin'], 'style' => 'grid', 'limit' => 8, 'columns' => 4]],
        '@trust' => ['style' => 'dark'],
        '@newsletter' => ['style' => 'split'],
    ],
    'header' => ['@announcement' => []],
    'pages' => [
        'offers' => ['flash_deal' => ['style' => 'strip'], 'deal_of_the_day' => ['style' => 'banner'], 'product_slider' => ['style' => 'carousel']],
        'gifts' => ['interest_tiles' => ['height' => 380], 'split_banner' => ['width' => 'full', 'height' => 560]],
        'our-story' => ['stats_bar' => ['style' => 'dark']],
        'help' => [],
    ],
];
