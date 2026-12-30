<?php

// For the days a shop celebrates. It names no occasion, no date and no offer: those are the shop's to fill in, and what it runs appears by itself.
return [
    'home' => [
        ['hero_banner', ['hero_style' => 'immersive', 'height' => 600, 'height_mobile' => 520], [
            ['slide', ['image' => ['picture' => 'wide-sand'], 'eyebrow' => ['fr' => 'Pour vos beaux jours', 'it' => 'Per i tuoi giorni belli', 'en' => 'For your beautiful days', 'ar' => 'لأيامكم الجميلة'], 'title' => ['fr' => 'Une joie à offrir', 'it' => 'Una gioia da regalare', 'en' => 'A joy worth giving', 'ar' => 'فرحة تستحق أن تُهدى'], 'button_text' => ['fr' => 'Choisir un cadeau', 'it' => 'Scegli un regalo', 'en' => 'Choose a gift', 'ar' => 'اختر هدية'], 'link' => ['to' => 'page', 'of' => 'gifts'], 'align' => 'center', 'overlay' => 66]],
        ]],
        ['flash_deal', ['style' => 'banner', 'countdown' => true]],
        ['banner_mosaic', ['height' => 260], [
            ['mosaic_tile', ['image' => ['picture' => 'tall-forest'], 'span' => 'large', 'title' => ['fr' => 'Offrir un soin', 'it' => 'Regali di cura', 'en' => 'Care gifts', 'ar' => 'هدايا العناية'], 'link' => ['to' => 'category', 'of' => 'skin']]],
            ['mosaic_tile', ['image' => ['picture' => 'tall-ivory'], 'span' => 'square', 'title' => ['fr' => 'Pour le corps', 'it' => 'Per il corpo', 'en' => 'For the body', 'ar' => 'للجسم'], 'link' => ['to' => 'category', 'of' => 'body']]],
            ['mosaic_tile', ['image' => ['picture' => 'tall-sage'], 'span' => 'square', 'title' => ['fr' => 'Pour les cheveux', 'it' => 'Per i capelli', 'en' => 'For the hair', 'ar' => 'للشعر'], 'link' => ['to' => 'category', 'of' => 'hair']]],
            ['mosaic_tile', ['image' => ['picture' => 'wide-ivory'], 'span' => 'wide', 'title' => ['fr' => 'Tous les cadeaux', 'it' => 'Tutti i regali', 'en' => 'All gifts', 'ar' => 'كل الهدايا'], 'link' => ['to' => 'page', 'of' => 'gifts']]],
        ]],
        ['deal_of_the_day', ['style' => 'card']],
        ['product_slider', ['title' => ['fr' => 'Meilleures ventes', 'it' => 'I più venduti', 'en' => 'Best sellers', 'ar' => 'الأكثر مبيعًا'], 'source' => 'best_selling', 'style' => 'grid', 'limit' => 10, 'columns' => 5]],
        ['coupon_strip', ['title' => ['fr' => 'Coupons en cours', 'it' => 'Coupon attivi', 'en' => 'Coupons running now', 'ar' => 'قسائم سارية'], 'style' => 'tickets']],
        ['clearance_sale', ['title' => ['fr' => 'Déstockage', 'it' => 'Fine serie', 'en' => 'Clearance', 'ar' => 'التصفيات'], 'style' => 'rail']],
        ['category_grid', ['style' => 'cards', 'limit' => 6, 'columns' => 3]],
        ['category_showcase', ['category_id' => ['category' => 'skin'], 'style' => 'rail']],
        '@trust' => ['columns' => 2],
        '@newsletter' => ['style' => 'panel'],
    ],
    'header' => ['@announcement' => ['text' => ['fr' => 'Trouvez un cadeau sur la page cadeaux', 'it' => 'Trova un regalo nella pagina dei regali', 'en' => 'Find a present on the gifts page', 'ar' => 'اختر هديتك من صفحة الهدايا'], 'link' => ['to' => 'page', 'of' => 'gifts']]],
    'pages' => [
        'gifts' => ['interest_tiles' => ['style' => 'rail'], 'split_banner' => ['section_scheme' => 'brand']],
        'offers' => ['deal_of_the_day' => ['style' => 'card'], 'clearance_sale' => ['style' => 'rail']],
        'our-story' => [],
        'help' => [],
    ],
];
