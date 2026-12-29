<?php

// The flat, dense page the storefront had before: the banners of the shop, then shelf after shelf.
return [
    'home' => [
        ['store_banner', ['banner_type' => 'Main Banner', 'layout' => 'carousel', 'height' => 380]],
        ['category_grid', ['title' => ['fr' => 'Catégories', 'it' => 'Categorie', 'en' => 'Categories', 'ar' => 'الأقسام'], 'style' => 'circles', 'limit' => 8, 'columns' => 8]],
        ['flash_deal', ['style' => 'strip']],
        ['product_slider', ['title' => ['fr' => 'Produits à la une', 'it' => 'Prodotti in evidenza', 'en' => 'Featured products', 'ar' => 'منتجات مميزة'], 'source' => 'featured', 'style' => 'grid', 'limit' => 10, 'columns' => 5]],
        ['featured_deal', ['style' => 'rail']],
        ['deal_of_the_day', ['style' => 'split']],
        ['product_slider', ['title' => ['fr' => 'Meilleures ventes', 'it' => 'I più venduti', 'en' => 'Best sellers', 'ar' => 'الأكثر مبيعًا'], 'source' => 'best_selling', 'style' => 'rail', 'limit' => 12]],
        ['store_banner', ['banner_type' => 'Footer Banner', 'layout' => 'grid', 'columns' => 2, 'height' => 220]],
        ['product_slider', ['title' => ['fr' => 'Nouveautés', 'it' => 'Nuovi arrivi', 'en' => 'New arrivals', 'ar' => 'وصل حديثًا'], 'source' => 'new_arrival', 'style' => 'rail', 'limit' => 12]],
        ['category_showcase', ['category_id' => ['category' => 'skin'], 'style' => 'grid', 'limit' => 5]],
        ['category_showcase', ['category_id' => ['category' => 'hair'], 'style' => 'grid', 'limit' => 5]],
        ['product_slider', ['title' => ['fr' => 'Les mieux notés', 'it' => 'I più apprezzati', 'en' => 'Top rated', 'ar' => 'الأعلى تقييمًا'], 'source' => 'top_rated', 'style' => 'list', 'limit' => 6]],
        '@trust' => ['style' => 'boxed'],
    ],
    'header' => [],
    'pages' => [
        'offers' => ['product_slider' => ['style' => 'grid'], 'coupon_strip' => ['style' => 'strip'], 'featured_deal' => ['style' => 'rail']],
        'help' => ['faq' => ['style' => 'panel']],
    ],
];
