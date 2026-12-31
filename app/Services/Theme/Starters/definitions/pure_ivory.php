<?php

use App\Services\Theme\AuraIdentity;

// Few things on a page, and room around each of them.
return [
    'home' => [
        ['hero_banner', ['hero_style' => 'editorial', 'height' => 620, 'height_mobile' => 500, 'autoplay' => false, 'ken_burns' => false], [
            ['slide', ['image' => ['picture' => 'wide-ivory'], 'title' => ['fr' => 'Peu, mais bien choisi.', 'it' => 'Poco, scelto con cura.', 'en' => 'Less, chosen with care.', 'ar' => 'القليل... المنتقى بعناية.'], 'subtitle' => ['fr' => 'L’essentiel du soin, par ' . AuraIdentity::NAME . '.', 'it' => 'L’essenziale della cura, firmato ' . AuraIdentity::NAME . '.', 'en' => 'The essentials of care, by ' . AuraIdentity::NAME . '.', 'ar' => 'أساسيات العناية من جوفيلاب.'], 'button_text' => ['fr' => 'Commencer ici', 'it' => 'Comincia qui', 'en' => 'Start here', 'ar' => 'ابدأ من هنا'], 'link' => ['to' => 'collection', 'of' => 'featured'], 'text_color' => '#662d91', 'overlay' => 0]],
        ]],
        ['section_heading', ['title' => ['fr' => 'Place à l’essentiel', 'it' => 'Spazio all’essenziale', 'en' => 'Room for the essentials', 'ar' => 'مساحة لما هو أساسي'], 'subtitle' => ['fr' => 'Une petite sélection pour commencer, et tout le reste à portée de main.', 'it' => 'Una piccola selezione per cominciare, e tutto il resto a un passo.', 'en' => 'A small selection to begin with, and everything else one step away.', 'ar' => 'مجموعة صغيرة نبدأ بها، وكل ما تبقى على بعد خطوة.'], 'size' => 'display', 'alignment' => 'center', 'padding_bottom' => 0]],
        ['product_slider', ['source' => 'featured', 'style' => 'grid', 'limit' => 3, 'columns' => 3, 'view_all' => false]],
        '@story' => ['height' => 560],
        ['category_grid', ['style' => 'chips', 'limit' => 10, 'alignment' => 'center']],
        ['product_slider', ['title' => ['fr' => 'Nouveautés', 'it' => 'Nuovi arrivi', 'en' => 'New arrivals', 'ar' => 'وصل حديثًا'], 'source' => 'new_arrival', 'style' => 'spotlight', 'limit' => 5, 'heading_style' => 'editorial']],
        ['divider', ['style' => 'ornament', 'tone' => 'accent', 'length' => 30, 'alignment' => 'center']],
        '@trust' => ['style' => 'plain'],
        '@newsletter' => ['style' => 'inline', 'alignment' => 'center'],
    ],
    'header' => [],
    'pages' => [
        'skin-care-guide' => ['routine' => ['style' => 'timeline'], 'banner_strip' => ['height' => 460], 'content_columns' => ['style' => 'line']],
        'our-story' => ['image_gallery' => ['style' => 'masonry'], 'stats_bar' => ['animate' => false]],
        'help' => ['faq' => ['style' => 'two_column']],
    ],
];
