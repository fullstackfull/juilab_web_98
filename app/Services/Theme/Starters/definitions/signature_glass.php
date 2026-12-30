<?php

use App\Services\Theme\AuraIdentity;

return [
    'home' => [
        '@first_screen' => [],
        ['category_grid', ['title' => ['fr' => 'Parcourir par catégorie', 'it' => 'Scegli per categoria', 'en' => 'Shop by category', 'ar' => 'تسوّق حسب القسم'], 'style' => 'tiles', 'limit' => 8, 'columns' => 4]],
        ['product_slider', ['eyebrow' => ['fr' => 'La gamme ' . AuraIdentity::NAME, 'it' => 'La gamma ' . AuraIdentity::NAME, 'en' => 'The ' . AuraIdentity::NAME . ' range', 'ar' => 'تشكيلة جوفيلاب'], 'title' => ['fr' => 'Meilleures ventes', 'it' => 'I più venduti', 'en' => 'Best sellers', 'ar' => 'الأكثر مبيعًا'], 'source' => 'best_selling', 'style' => 'rail', 'limit' => 10]],
        ['flash_deal', ['style' => 'banner']],
        ['product_slider', ['title' => ['fr' => 'Nouveautés', 'it' => 'Nuovi arrivi', 'en' => 'New arrivals', 'ar' => 'وصل حديثًا'], 'source' => 'new_arrival', 'style' => 'grid', 'limit' => 8, 'columns' => 4]],
        '@collections' => ['section_motion' => 'rise'],
        ['category_showcase', ['category_id' => ['category' => 'skin'], 'style' => 'rail']],
        ['category_showcase', ['category_id' => ['category' => 'hair'], 'style' => 'rail', 'banner' => false]],
        '@story' => [],
        ['category_showcase', ['category_id' => ['category' => 'makeup'], 'style' => 'rail']],
        ['category_showcase', ['category_id' => ['category' => 'fragrance'], 'style' => 'rail', 'banner' => false]],
        ['category_showcase', ['category_id' => ['category' => 'body'], 'style' => 'grid', 'limit' => 4, 'columns' => 4, 'banner' => false]],
        ['coupon_strip', ['title' => ['fr' => 'Coupons en cours', 'it' => 'Coupon attivi', 'en' => 'Coupons running now', 'ar' => 'قسائم سارية'], 'style' => 'tickets']],
        '@trust' => ['section_glass' => 'glass'],
        '@newsletter' => [],
    ],
    'header' => ['@announcement' => []],
    'pages' => [
        'offers' => [],
        'skin-care-guide' => ['banner_strip' => ['section_glass' => 'glass']],
        'gifts' => [],
        'our-story' => [],
        'help' => [],
    ],
];
