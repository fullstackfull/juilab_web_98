<?php

// The order of care, in general words: no product is promised to do anything, and each step takes a product of the shop's when somebody chooses one.
return [
    'title' => ['fr' => 'Guide de soin de la peau', 'it' => 'Guida alla cura della pelle', 'en' => 'Skin care guide', 'ar' => 'دليل العناية بالبشرة'],
    'sections' => [
        ['banner_strip', ['overlay' => 58, 'image' => ['picture' => 'wide-sage'], 'eyebrow' => ['fr' => 'Guide de soin', 'it' => 'Guida alla cura', 'en' => 'Care guide', 'ar' => 'دليل العناية'], 'title' => ['fr' => 'Un soin simple, étape par étape', 'it' => 'Una cura semplice, un passo alla volta', 'en' => 'Simple care, one step at a time', 'ar' => 'عناية بسيطة، خطوة بعد خطوة'], 'height' => 380, 'parallax' => false]],
        ['routine', ['title' => ['fr' => 'Routine du matin', 'it' => 'Routine del mattino', 'en' => 'Morning routine', 'ar' => 'روتين الصباح'], 'style' => 'cards', 'columns' => 4], [
            ['step', ['title' => ['fr' => 'Nettoyer', 'it' => 'Detergere', 'en' => 'Cleanse', 'ar' => 'نظّف'], 'body' => ['fr' => 'Commencez par un nettoyant adapté à votre type de peau.', 'it' => 'Comincia con un detergente adatto al tuo tipo di pelle.', 'en' => 'Start with a cleanser that suits your skin type.', 'ar' => 'ابدأ بغسول يناسب نوع بشرتك.']]],
            ['step', ['title' => ['fr' => 'Tonifier', 'it' => 'Tonificare', 'en' => 'Tone', 'ar' => 'التونر'], 'body' => ['fr' => 'Passez la lotion en douceur sur une peau propre.', 'it' => 'Passa il tonico con delicatezza sulla pelle pulita.', 'en' => 'Pass it gently over clean skin.', 'ar' => 'مرّره بلطف على بشرة نظيفة.']]],
            ['step', ['title' => ['fr' => 'Hydrater', 'it' => 'Idratare', 'en' => 'Moisturise', 'ar' => 'رطّب'], 'body' => ['fr' => 'Étalez votre soin hydratant sur le visage et le cou.', 'it' => 'Stendi l’idratante su viso e collo.', 'en' => 'Spread your moisturiser over face and neck.', 'ar' => 'وزّع المرطب على الوجه والعنق.']]],
            ['step', ['title' => ['fr' => 'Protection solaire', 'it' => 'Protezione solare', 'en' => 'Sunscreen', 'ar' => 'واقي الشمس'], 'body' => ['fr' => 'C’est la dernière étape avant de sortir.', 'it' => 'È l’ultimo passo prima di uscire.', 'en' => 'Make it the last step before you go out.', 'ar' => 'اجعله آخر خطوة قبل الخروج.']]],
        ]],
        ['category_showcase', ['category_id' => ['category' => 'skin'], 'style' => 'rail']],
        ['content_columns', ['title' => ['fr' => 'Avant de choisir', 'it' => 'Prima di scegliere', 'en' => 'Before you choose', 'ar' => 'قبل أن تختار'], 'style' => 'card', 'columns' => 3], [
            ['column', ['title' => ['fr' => 'Connaître son type de peau', 'it' => 'Conosci il tuo tipo di pelle', 'en' => 'Know your skin type', 'ar' => 'اعرف نوع بشرتك'], 'body' => ['fr' => 'Grasse, sèche, mixte ou sensible : le type de peau est le premier guide du choix.', 'it' => 'Grassa, secca, mista o sensibile: il tipo di pelle è la prima guida nella scelta.', 'en' => 'Oily, dry, combination or sensitive: your skin type is the first thing that guides a choice.', 'ar' => 'دهنية أو جافة أو مختلطة أو حساسة: نوع البشرة هو أول ما يحدد اختيارك.']]],
            ['column', ['title' => ['fr' => 'Essayez d’abord sur une petite zone', 'it' => 'Prova prima su una piccola zona', 'en' => 'Try a small area first', 'ar' => 'جرّب على مساحة صغيرة'], 'body' => ['fr' => 'Testez un nouveau produit sur une petite zone avant de l’utiliser sur le visage.', 'it' => 'Prova un prodotto nuovo su una piccola zona prima di usarlo sul viso.', 'en' => 'Test a new product on a small patch before using it on your face.', 'ar' => 'اختبر المنتج الجديد على جزء صغير من البشرة قبل استخدامه على الوجه.']]],
            ['column', ['title' => ['fr' => 'Lire les ingrédients', 'it' => 'Leggi gli ingredienti', 'en' => 'Read the ingredients', 'ar' => 'اقرأ المكونات'], 'body' => ['fr' => 'La page d’un produit donne ses ingrédients et son mode d’emploi lorsqu’ils sont renseignés.', 'it' => 'La pagina di un prodotto riporta ingredienti e modo d’uso, quando sono disponibili.', 'en' => 'The page of a product gives its ingredients and directions where they are provided.', 'ar' => 'تجد مكونات المنتج وطريقة استخدامه في صفحته متى توفرت.']]],
        ]],
        ['recently_viewed', ['title' => ['fr' => 'Vus récemment', 'it' => 'Visti di recente', 'en' => 'Recently viewed', 'ar' => 'شاهدتها مؤخرًا']]],
    ],
];
