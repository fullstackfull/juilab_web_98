<?php

use App\Services\Theme\AuraIdentity;

// Neutral words to be replaced by the shop's own story. The numbers are counted by the shop itself.
return [
    'title' => ['fr' => 'Notre histoire', 'it' => 'La nostra storia', 'en' => 'Our story', 'ar' => 'قصتنا'],
    'sections' => [
        ['split_banner', ['height' => 460], [
            ['split', ['image' => ['picture' => 'wide-ivory'], 'eyebrow' => ['fr' => 'Notre histoire', 'it' => 'La nostra storia', 'en' => 'Our story', 'ar' => 'قصتنا'], 'title' => ['fr' => AuraIdentity::NAME . ', Dermatological Laboratories', 'it' => AuraIdentity::NAME . ', Dermatological Laboratories', 'en' => AuraIdentity::NAME . ', Dermatological Laboratories', 'ar' => 'جوفيلاب، Dermatological Laboratories'], 'body' => ['fr' => 'Des soins pour la peau, les cheveux et le corps, et des guides simples pour vous aider à choisir.', 'it' => 'Prodotti per pelle, capelli e corpo, e guide semplici per aiutarti a scegliere.', 'en' => 'Skin, hair and body care, with simple guides to help you choose.', 'ar' => 'عناية بالبشرة والشعر والجسم، مع أدلة بسيطة تساعدك على الاختيار.']]],
        ]],
        ['stats_bar', ['title' => ['fr' => 'La gamme aujourd’hui', 'it' => 'La gamma oggi', 'en' => 'The range today', 'ar' => 'التشكيلة اليوم'], 'columns' => 2, 'style' => 'boxed'], [
            ['stat', ['source' => 'products', 'label' => ['fr' => 'Produits', 'it' => 'Prodotti', 'en' => 'Products', 'ar' => 'منتج']]],
            ['stat', ['source' => 'categories', 'label' => ['fr' => 'Catégories', 'it' => 'Categorie', 'en' => 'Categories', 'ar' => 'الأقسام'], 'icon' => 'gift']],
        ]],
        ['image_gallery', ['style' => 'grid', 'columns' => 3, 'caption' => 'none'], [
            ['picture', ['image' => ['picture' => 'tall-ivory']]],
            ['picture', ['image' => ['picture' => 'tall-sage']]],
            ['picture', ['image' => ['picture' => 'tall-sand']]],
        ]],
    ],
];
