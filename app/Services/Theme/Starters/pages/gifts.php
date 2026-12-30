<?php

return [
    'title' => ['fr' => 'Cadeaux', 'it' => 'Regali', 'en' => 'Gifts', 'ar' => 'الهدايا'],
    'sections' => [
        ['split_banner', ['height' => 440], [
            ['split', ['image' => ['picture' => 'wide-sand'], 'eyebrow' => ['fr' => 'Cadeaux', 'it' => 'Regali', 'en' => 'Gifts', 'ar' => 'الهدايا'], 'title' => ['fr' => 'Un cadeau plein d’attention', 'it' => 'Un regalo che parla di attenzione', 'en' => 'A gift that shows you care', 'ar' => 'هدية تعبّر عن اهتمامك'], 'body' => ['fr' => 'Pour la peau, les cheveux ou le corps : choisissez ce qui leur ressemble.', 'it' => 'Per la pelle, i capelli o il corpo: scegli ciò che somiglia a loro.', 'en' => 'Skin, hair or body care: choose what is most like them.', 'ar' => 'للبشرة أو الشعر أو الجسم: اختر ما يشبه من تحب.'], 'button_text' => ['fr' => 'Voir les meilleures ventes', 'it' => 'Vedi i più venduti', 'en' => 'Shop best sellers', 'ar' => 'تسوّق الأكثر مبيعًا'], 'link' => ['to' => 'collection', 'of' => 'best_selling']]],
        ]],
        ['interest_tiles', ['title' => ['fr' => 'Pour qui ?', 'it' => 'Per chi è?', 'en' => 'Who is it for?', 'ar' => 'لمن الهدية؟'], 'style' => 'tiles', 'columns' => 3], [
            ['interest', ['image' => ['picture' => 'tall-sand'], 'title' => ['fr' => 'Pour les cheveux', 'it' => 'Per i capelli', 'en' => 'For the hair', 'ar' => 'للشعر'], 'link' => ['to' => 'category', 'of' => 'hair']]],
            ['interest', ['image' => ['picture' => 'tall-sage'], 'title' => ['fr' => 'Pour le visage', 'it' => 'Per il viso', 'en' => 'For the face', 'ar' => 'للوجه'], 'link' => ['to' => 'category', 'of' => 'skin']]],
            ['interest', ['image' => ['picture' => 'tall-ivory'], 'title' => ['fr' => 'Pour le corps', 'it' => 'Per il corpo', 'en' => 'For the body', 'ar' => 'للجسم'], 'link' => ['to' => 'category', 'of' => 'body']]],
        ]],
        ['category_showcase', ['category_id' => ['category' => 'skin'], 'style' => 'rail']],
        ['product_slider', ['title' => ['fr' => 'Meilleures ventes', 'it' => 'I più venduti', 'en' => 'Best sellers', 'ar' => 'الأكثر مبيعًا'], 'source' => 'best_selling', 'style' => 'grid', 'limit' => 8, 'columns' => 4]],
    ],
];
