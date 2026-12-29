<?php

// Round shapes and guidance: what to do first, then what to choose.
return [
    'home' => [
        ['hero_banner', ['hero_style' => 'split', 'height' => 540, 'height_mobile' => 480], [
            ['slide', ['image' => ['picture' => 'wide-sand'], 'eyebrow' => ['fr' => 'Chaque jour', 'it' => 'Ogni giorno', 'en' => 'Every day', 'ar' => 'كل يوم'], 'title' => ['fr' => 'Un moment à vous', 'it' => 'Un momento tutto tuo', 'en' => 'A moment of your own', 'ar' => 'لحظة لك وحدك'], 'subtitle' => ['fr' => 'Le soin en quelques gestes tranquilles.', 'it' => 'La cura in pochi gesti tranquilli.', 'en' => 'Care in a few quiet steps.', 'ar' => 'عناية في خطوات قليلة هادئة.'], 'button_text' => ['fr' => 'Découvrir les soins du corps', 'it' => 'Scopri la cura del corpo', 'en' => 'Discover body care', 'ar' => 'اكتشف العناية بالجسم'], 'link' => ['to' => 'category', 'of' => 'body']]],
            ['slide', ['image' => ['picture' => 'wide-sage'], 'title' => ['fr' => 'Votre routine commence ici', 'it' => 'La tua routine comincia qui', 'en' => 'A calm routine starts here', 'ar' => 'روتين هادئ يبدأ من هنا'], 'button_text' => ['fr' => 'Soins de la peau', 'it' => 'Cura della pelle', 'en' => 'Skin care', 'ar' => 'العناية بالبشرة'], 'link' => ['to' => 'category', 'of' => 'skin']]],
        ]],
        ['category_grid', ['style' => 'circles', 'limit' => 8, 'columns' => 8, 'alignment' => 'center']],
        '@routine' => ['section_motion' => 'zoom'],
        ['category_showcase', ['category_id' => ['category' => 'skin'], 'style' => 'rail', 'banner' => false]],
        '@collections' => ['style' => 'circles'],
        '@picks' => [],
        ['content_columns', ['style' => 'card', 'columns' => 2, 'vertical' => 'middle'], [
            ['column', ['image' => ['picture' => 'square-skin'], 'title' => ['fr' => 'Commencez par un produit', 'it' => 'Comincia da un prodotto', 'en' => 'Begin with one product', 'ar' => 'ابدأ بمنتج واحد'], 'body' => ['fr' => 'Choisissez-en un adapté à votre type de peau, puis ajoutez ce qui le complète.', 'it' => 'Scegline uno adatto al tuo tipo di pelle, poi aggiungi ciò che lo completa.', 'en' => 'Choose one that suits your skin type, then add what completes it.', 'ar' => 'اختر ما يناسب نوع بشرتك، ثم أضف ما يكمله.'], 'button_text' => ['fr' => 'Découvrir les soins de la peau', 'it' => 'Scopri la cura della pelle', 'en' => 'Discover skin care', 'ar' => 'اكتشف العناية بالبشرة'], 'link' => ['to' => 'category', 'of' => 'skin']]],
            ['column', ['image' => ['picture' => 'square-hair'], 'title' => ['fr' => 'Prendre soin de ses cheveux', 'it' => 'Capelli di cui ti prendi cura', 'en' => 'Hair you look after', 'ar' => 'شعر تعتني به'], 'body' => ['fr' => 'Shampooings et après-shampooings, selon votre type de cheveux.', 'it' => 'Shampoo e balsamo, in base al tipo di capelli.', 'en' => 'Shampoo and conditioner, by hair type.', 'ar' => 'غسول وبلسم بحسب نوع الشعر.'], 'button_text' => ['fr' => 'Soins des cheveux', 'it' => 'Cura dei capelli', 'en' => 'Hair care', 'ar' => 'العناية بالشعر'], 'link' => ['to' => 'category', 'of' => 'hair']]],
        ]],
        ['testimonials', ['title' => ['fr' => 'Les avis de nos clients', 'it' => 'Dalle recensioni dei clienti', 'en' => 'From our customers’ reviews', 'ar' => 'من تقييمات المتسوقين'], 'style' => 'cards']],
        '@trust' => ['style' => 'plain'],
        '@newsletter' => ['style' => 'panel'],
    ],
    'header' => ['@announcement' => []],
    'pages' => [
        'skin-care-guide' => ['routine' => ['show_numbers' => true, 'section_motion' => 'fade']],
        'gifts' => ['interest_tiles' => ['style' => 'circles']],
        'offers' => ['coupon_strip' => ['style' => 'cards']],
        'our-story' => [],
        'help' => ['faq' => ['style' => 'cards']],
    ],
];
