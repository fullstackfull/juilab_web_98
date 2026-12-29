<?php

use App\Services\Theme\AuraIdentity;

// The pages of the whole shop: a landing page for each kind of care, for the range, the collections and a campaign, and the guides and stories between them.
$department = static fn (string $kind, string $photo, array $title, array $words, array $sections = []): array => [
    'title' => $title,
    'sections' => [
        ['banner_strip', ['image' => ['photo' => $photo], 'mirror' => 'in_left_to_right', 'title' => $title, 'subtitle' => $words, 'height' => 440, 'height_mobile' => 480, 'overlay' => 0, 'place' => 'start', 'parallax' => false]],
        ['category_showcase', ['category_id' => ['category' => $kind], 'title' => $title, 'banner' => false, 'style' => 'grid', 'limit' => 10, 'columns' => 5]],
        ...$sections,
        ['recently_viewed', ['title' => ['fr' => 'Vus récemment', 'it' => 'Visti di recente', 'en' => 'Recently viewed', 'ar' => 'شاهدتها مؤخرًا']]],
    ],
];
$opening = static fn (string $photo, array $title, array $words): array => ['banner_strip', [
    'image' => ['photo' => $photo], 'mirror' => 'in_left_to_right', 'eyebrow' => ['fr' => 'Le journal ' . AuraIdentity::NAME, 'it' => 'Dal diario di ' . AuraIdentity::NAME, 'en' => 'From the ' . AuraIdentity::NAME . ' journal', 'ar' => 'من مجلة جوفيلاب'], 'title' => $title, 'subtitle' => $words,
    'height' => 420, 'height_mobile' => 460, 'overlay' => 0, 'place' => 'start', 'parallax' => false,
]];
$heading = static fn (array $title, array $words): array => ['section_heading', ['title' => $title, 'subtitle' => $words, 'size' => 'display']];

return [
    'skin-care' => $department('skin', 'skincare', ['fr' => 'Soins de la peau', 'it' => 'Cura della pelle', 'en' => 'Skin care', 'ar' => 'العناية بالبشرة'], ['fr' => 'Nettoyants, sérums, soins hydratants et protections solaires.', 'it' => 'Detergenti, sieri, idratanti e protezioni solari.', 'en' => 'Cleansers, serums, moisturisers and sunscreen.', 'ar' => 'منظفات وسيرومات ومرطبات وواقيات شمس.'], [
        ['routine', ['eyebrow' => ['fr' => 'Guide de soin', 'it' => 'Guida alla cura', 'en' => 'Care guide', 'ar' => 'دليل العناية'], 'title' => ['fr' => 'Vos étapes, dans l’ordre', 'it' => 'I tuoi passi, in ordine', 'en' => 'Put your steps in order', 'ar' => 'رتّب خطواتك'], 'style' => 'cards', 'columns' => 4, 'columns_mobile' => 2], [
            ['step', ['image' => ['photo' => 'personal', 'cut' => 'square'], 'title' => ['fr' => 'Nettoyer', 'it' => 'Detergere', 'en' => 'Cleanse', 'ar' => 'نظّف'], 'body' => ['fr' => 'Un nettoyant adapté à votre type de peau.', 'it' => 'Un detergente adatto al tuo tipo di pelle.', 'en' => 'A cleanser that suits your skin type.', 'ar' => 'غسول يناسب نوع بشرتك.']]],
            ['step', ['image' => ['photo' => 'skincare', 'cut' => 'square'], 'title' => ['fr' => 'Soigner', 'it' => 'Trattare', 'en' => 'Treat', 'ar' => 'اعتنِ'], 'body' => ['fr' => 'Un seul sérum suffit pour commencer.', 'it' => 'Per cominciare basta un siero.', 'en' => 'One serum is enough to begin.', 'ar' => 'سيروم واحد يكفي للبداية.']]],
            ['step', ['image' => ['photo' => 'routine', 'cut' => 'square'], 'title' => ['fr' => 'Hydrater', 'it' => 'Idratare', 'en' => 'Moisturise', 'ar' => 'رطّب'], 'body' => ['fr' => 'Sur le visage et le cou.', 'it' => 'Su viso e collo.', 'en' => 'Over face and neck.', 'ar' => 'على الوجه والعنق.']]],
            ['step', ['image' => ['photo' => 'sun', 'cut' => 'square'], 'title' => ['fr' => 'Protéger', 'it' => 'Proteggere', 'en' => 'Protect', 'ar' => 'احمِ'], 'body' => ['fr' => 'Une protection solaire chaque matin.', 'it' => 'Una protezione solare ogni mattina.', 'en' => 'Sunscreen every morning.', 'ar' => 'واقي شمس كل صباح.']]],
        ]],
    ]),
    'sun-care' => $department('skin', 'sun', ['fr' => 'Soins solaires', 'it' => 'Cura solare', 'en' => 'Sun care', 'ar' => 'عناية الشمس'], ['fr' => 'Soins solaires pour le visage et le corps.', 'it' => 'Prodotti solari per viso e corpo.', 'en' => 'Sun care for the face and the body.', 'ar' => 'عناية للوجه والجسم في الأيام المشمسة.'], [
        ['split_banner', ['height' => 440], [
            ['split', ['image' => ['photo' => 'personal', 'cut' => 'app'], 'eyebrow' => ['fr' => 'Guide de soin', 'it' => 'Guida alla cura', 'en' => 'Care guide', 'ar' => 'دليل العناية'], 'title' => ['fr' => 'Bien utiliser sa protection solaire', 'it' => 'Come usare la protezione solare', 'en' => 'How to use sunscreen', 'ar' => 'كيف تستخدم واقي الشمس؟'], 'body' => ['fr' => 'Quand l’appliquer, en quelle quantité et à quelle fréquence.', 'it' => 'Quando applicarla, quanta e ogni quanto.', 'en' => 'When to apply it, how much, and how often.', 'ar' => 'متى تضعه، وكم تضع منه، ومتى تعيده.'], 'button_text' => ['fr' => 'Lire le guide', 'it' => 'Leggi la guida', 'en' => 'Read the guide', 'ar' => 'اقرأ الدليل'], 'link' => ['to' => 'page', 'of' => 'sun-care-guide']]],
        ]],
    ]),
    'hair-care' => $department('hair', 'haircare', ['fr' => 'Soins des cheveux', 'it' => 'Cura dei capelli', 'en' => 'Hair care', 'ar' => 'العناية بالشعر'], ['fr' => 'Shampooings, après-shampooings, masques et huiles.', 'it' => 'Shampoo, balsami, maschere e oli.', 'en' => 'Shampoo, conditioner, masks and oils.', 'ar' => 'غسول وبلسم وأقنعة وزيوت.'], [
        ['content_columns', ['title' => ['fr' => 'Choisir selon ses cheveux', 'it' => 'Scegli in base ai capelli', 'en' => 'Choose by hair type', 'ar' => 'اختر بحسب نوع شعرك'], 'style' => 'line', 'columns' => 3], [
            ['column', ['title' => ['fr' => 'Cheveux secs', 'it' => 'Capelli secchi', 'en' => 'Dry hair', 'ar' => 'شعر جاف'], 'body' => ['fr' => 'Préférez des formules riches et des huiles légères pour les pointes.', 'it' => 'Preferisci formule ricche e oli leggeri per le punte.', 'en' => 'Look for rich formulas and light oils for the ends.', 'ar' => 'ابحث عن تركيبات غنية وزيوت خفيفة للأطراف.']]],
            ['column', ['title' => ['fr' => 'Cheveux gras', 'it' => 'Capelli grassi', 'en' => 'Oily hair', 'ar' => 'شعر دهني'], 'body' => ['fr' => 'Un shampooing léger, et l’après-shampooing sur les pointes seulement.', 'it' => 'Uno shampoo leggero, e il balsamo solo sulle punte.', 'en' => 'A light shampoo, with conditioner on the ends only.', 'ar' => 'غسول خفيف، وضع البلسم على الأطراف فقط.']]],
            ['column', ['title' => ['fr' => 'Cheveux colorés', 'it' => 'Capelli colorati', 'en' => 'Coloured hair', 'ar' => 'شعر مصبوغ'], 'body' => ['fr' => 'Choisissez un produit dont l’étiquette indique qu’il est destiné aux cheveux colorés.', 'it' => 'Scegli un prodotto che in etichetta è indicato per capelli colorati.', 'en' => 'Choose what its label says is made for coloured hair.', 'ar' => 'اختر ما كُتب على عبوته أنه مخصص للشعر المصبوغ.']]],
        ]],
    ]),
    'body-care' => $department('body', 'personal', ['fr' => 'Soins du corps', 'it' => 'Cura del corpo', 'en' => 'Body care', 'ar' => 'العناية بالجسم'], ['fr' => 'Bain, hydratation et soin quotidien du corps.', 'it' => 'Bagno, idratazione e cura quotidiana del corpo.', 'en' => 'Bath, moisture and everyday body care.', 'ar' => 'استحمام وترطيب وعناية يومية بالجسم.']),
    'sensitive-skin' => [
        'title' => ['fr' => 'Peaux sensibles', 'it' => 'Pelle sensibile', 'en' => 'Sensitive skin', 'ar' => 'البشرة الحساسة'],
        'sections' => [
            $opening('personal', ['fr' => 'Peaux sensibles : par où commencer', 'it' => 'Pelle sensibile: da dove cominciare', 'en' => 'Sensitive skin: where to begin', 'ar' => 'البشرة الحساسة: من أين تبدأ'], ['fr' => 'Peu de produits, un changement à la fois, et l’étiquette lue d’abord.', 'it' => 'Pochi prodotti, un cambiamento alla volta, e prima di tutto l’etichetta.', 'en' => 'Few products, one change at a time, and the label read first.', 'ar' => 'منتجات قليلة، وتغيير واحد في كل مرة، وقراءة العبوة أولًا.']),
            ['content_columns', ['title' => ['fr' => 'Trois habitudes simples', 'it' => 'Tre abitudini semplici', 'en' => 'Three calm habits', 'ar' => 'ثلاث عادات هادئة'], 'style' => 'line', 'columns' => 3], [
                ['column', ['title' => ['fr' => 'Un seul nouveau produit à la fois', 'it' => 'Un solo prodotto nuovo alla volta', 'en' => 'One new product at a time', 'ar' => 'منتج جديد واحد في كل مرة'], 'body' => ['fr' => 'Laissez quelques jours entre deux nouveaux produits, pour savoir lequel vous convient.', 'it' => 'Lascia qualche giorno tra due prodotti nuovi, per capire quale fa per te.', 'en' => 'Leave a few days between two new products, so you know which one suits you.', 'ar' => 'اترك بضعة أيام بين منتجين جديدين، لتعرف أيهما يناسبك.']]],
                ['column', ['title' => ['fr' => 'Essayez d’abord sur une petite zone', 'it' => 'Prova prima su una piccola zona', 'en' => 'Try a small area first', 'ar' => 'جرّب على مساحة صغيرة'], 'body' => ['fr' => 'Testez un nouveau produit sur une petite zone avant de l’utiliser sur le visage.', 'it' => 'Prova un prodotto nuovo su una piccola zona prima di usarlo sul viso.', 'en' => 'Test a new product on a small patch before using it on your face.', 'ar' => 'اختبر المنتج الجديد على جزء صغير من البشرة قبل استخدامه على الوجه.']]],
                ['column', ['title' => ['fr' => 'En cas de doute, demandez', 'it' => 'Nel dubbio, chiedi', 'en' => 'Ask when in doubt', 'ar' => 'اسأل عند الشك'], 'body' => ['fr' => 'Si votre peau réagit ou si un doute subsiste, arrêtez et demandez conseil à un pharmacien ou à un dermatologue.', 'it' => 'Se la pelle reagisce o resta un dubbio, interrompi e chiedi consiglio a un farmacista o a un dermatologo.', 'en' => 'If your skin reacts or a doubt remains, stop and ask a pharmacist or a dermatologist.', 'ar' => 'إذا تحسّست بشرتك أو بقي لديك شك، فتوقف واسأل صيدليًا أو طبيب جلدية.']]],
            ]],
            ['category_showcase', ['category_id' => ['category' => 'skin'], 'title' => ['fr' => 'Soins de la peau', 'it' => 'Cura della pelle', 'en' => 'Skin care', 'ar' => 'العناية بالبشرة'], 'banner' => false, 'style' => 'rail']],
        ],
    ],
    'evening-care' => [
        'title' => ['fr' => 'Soins du soir', 'it' => 'Cura della sera', 'en' => 'Evening care', 'ar' => 'عناية المساء'],
        'sections' => [
            $opening('wellness', ['fr' => 'Une pause en fin de journée', 'it' => 'Una pausa a fine giornata', 'en' => 'A pause at the end of the day', 'ar' => 'استراحة في آخر اليوم'], ['fr' => 'Une routine courte, dans l’ordre qui convient au soir.', 'it' => 'Una routine breve, nell’ordine giusto per la sera.', 'en' => 'A short routine, in the order that suits the evening.', 'ar' => 'روتين قصير بالترتيب المناسب للمساء.']),
            '@routine' => [],
            ['product_slider', ['title' => ['fr' => 'Produits à la une', 'it' => 'Prodotti in evidenza', 'en' => 'Featured products', 'ar' => 'منتجات مميزة'], 'source' => 'featured', 'style' => 'rail', 'limit' => 10]],
        ],
    ],
    'men-care' => [
        'title' => ['fr' => 'Soins pour hommes', 'it' => 'Cura per lui', 'en' => 'Care for men', 'ar' => 'عناية الرجل'],
        'sections' => [
            $opening('men', ['fr' => 'Soins pour hommes', 'it' => 'Cura per lui', 'en' => 'Care for men', 'ar' => 'عناية الرجل'], ['fr' => 'Nettoyer, hydrater, protéger : trois étapes suffisent.', 'it' => 'Detergere, idratare, proteggere: bastano tre passi.', 'en' => 'Cleanse, moisturise, protect: three steps are enough.', 'ar' => 'تنظيف وترطيب وحماية: ثلاث خطوات تكفي.']),
            ['product_slider', ['title' => ['fr' => 'Meilleures ventes', 'it' => 'I più venduti', 'en' => 'Best sellers', 'ar' => 'الأكثر مبيعًا'], 'source' => 'best_selling', 'style' => 'grid', 'limit' => 8, 'columns' => 4]],
            ['category_grid', ['title' => ['fr' => 'Parcourir par catégorie', 'it' => 'Scegli per categoria', 'en' => 'Shop by category', 'ar' => 'تسوّق حسب القسم'], 'style' => 'chips', 'limit' => 10]],
        ],
    ],
    'range' => [
        'title' => ['fr' => 'La gamme ' . AuraIdentity::NAME, 'it' => 'La gamma ' . AuraIdentity::NAME, 'en' => 'The ' . AuraIdentity::NAME . ' range', 'ar' => 'تشكيلة جوفيلاب'],
        'sections' => [
            $heading(['fr' => 'La gamme ' . AuraIdentity::NAME, 'it' => 'La gamma ' . AuraIdentity::NAME, 'en' => 'The ' . AuraIdentity::NAME . ' range', 'ar' => 'تشكيلة جوفيلاب'], ['fr' => 'Tout ce que proposent nos laboratoires, par catégorie.', 'it' => 'Tutto ciò che offrono i nostri laboratori, per categoria.', 'en' => 'Everything our laboratories offer, by category.', 'ar' => 'كل ما تقدمه مختبراتنا، مرتبًا حسب القسم.']),
            ['category_grid', ['style' => 'tiles', 'limit' => 12, 'columns' => 4]],
            ['product_tabs', ['title' => ['fr' => 'Découvrir encore', 'it' => 'Scopri di più', 'en' => 'Discover more', 'ar' => 'اكتشف المزيد'], 'style' => 'grid', 'limit' => 8, 'columns' => 4], [
                ['tab', ['label' => ['fr' => 'Meilleures ventes', 'it' => 'I più venduti', 'en' => 'Best sellers', 'ar' => 'الأكثر مبيعًا'], 'source' => 'best_selling']],
                ['tab', ['label' => ['fr' => 'Nouveautés', 'it' => 'Novità', 'en' => 'New in', 'ar' => 'وصل حديثًا'], 'source' => 'new_arrival']],
            ]],
        ],
    ],
    'collections' => [
        'title' => ['fr' => 'Collections', 'it' => 'Collezioni', 'en' => 'Collections', 'ar' => 'المجموعات'],
        'sections' => [
            $heading(['fr' => 'Nos collections', 'it' => 'Le nostre collezioni', 'en' => 'Our collections', 'ar' => 'مجموعاتنا'], ['fr' => 'Commencez par ce dont vous avez besoin, le reste est à côté.', 'it' => 'Comincia da ciò che ti serve, il resto è lì accanto.', 'en' => 'Begin with what you need, and find the rest around it.', 'ar' => 'ابدأ بما تحتاجه، وتجد الباقي حوله.']),
            ['interest_tiles', ['style' => 'tiles', 'columns' => 3, 'height' => 360], [
                ['interest', ['image' => ['photo' => 'routine', 'cut' => 'phone'], 'title' => ['fr' => 'Une routine complète', 'it' => 'Una routine completa', 'en' => 'A whole routine', 'ar' => 'روتين كامل'], 'link' => ['to' => 'department', 'of' => 'skin', 'page' => 'skin-care']]],
                ['interest', ['image' => ['photo' => 'season', 'cut' => 'phone'], 'title' => ['fr' => 'La sélection de la saison', 'it' => 'La selezione di stagione', 'en' => 'The season’s picks', 'ar' => 'مختارات الموسم'], 'link' => ['to' => 'page', 'of' => 'season']]],
                ['interest', ['image' => ['photo' => 'gifts', 'cut' => 'phone'], 'title' => ['fr' => 'Cadeaux', 'it' => 'Regali', 'en' => 'Gifts', 'ar' => 'الهدايا'], 'link' => ['to' => 'page', 'of' => 'gifts']]],
                ['interest', ['image' => ['photo' => 'sun', 'cut' => 'phone'], 'title' => ['fr' => 'Soins solaires', 'it' => 'Cura solare', 'en' => 'Sun care', 'ar' => 'عناية الشمس'], 'link' => ['to' => 'department', 'of' => 'skin', 'page' => 'sun-care']]],
                ['interest', ['image' => ['photo' => 'premium', 'cut' => 'phone'], 'title' => ['fr' => 'Sérums et crèmes', 'it' => 'Sieri e creme', 'en' => 'Serums and creams', 'ar' => 'سيرومات وكريمات'], 'link' => ['to' => 'page', 'of' => 'range']]],
                ['interest', ['image' => ['photo' => 'men', 'cut' => 'phone'], 'title' => ['fr' => 'Soins pour hommes', 'it' => 'Cura per lui', 'en' => 'Care for men', 'ar' => 'عناية الرجل'], 'link' => ['to' => 'page', 'of' => 'men-care']]],
            ]],
            ['price_tiles', ['title' => ['fr' => 'Choisir selon son budget', 'it' => 'Scegli in base al budget', 'en' => 'Choose by budget', 'ar' => 'اختر حسب ميزانيتك'], 'columns' => 3], [
                ['price_band', ['label' => ['fr' => 'Petites attentions', 'it' => 'Piccoli pensieri', 'en' => 'Small touches', 'ar' => 'لمسات صغيرة'], 'min' => 0, 'max' => ['price_of' => 'a_third']]],
                ['price_band', ['label' => ['fr' => 'Entre les deux', 'it' => 'Una via di mezzo', 'en' => 'In between', 'ar' => 'اختيارات متوسطة'], 'min' => ['price_of' => 'a_third'], 'max' => ['price_of' => 'two_thirds']]],
                ['price_band', ['label' => ['fr' => 'Cadeaux d’exception', 'it' => 'Regali speciali', 'en' => 'Special presents', 'ar' => 'هدايا مميزة'], 'min' => ['price_of' => 'two_thirds'], 'max' => 0]],
            ]],
        ],
    ],
    'season' => [
        'title' => ['fr' => 'La sélection de la saison', 'it' => 'La selezione di stagione', 'en' => 'The season’s picks', 'ar' => 'مختارات الموسم'],
        'sections' => [
            ['campaign_takeover', ['image' => ['photo' => 'season'], 'mirror' => 'in_left_to_right', 'title' => ['fr' => 'Des soirées pour vous', 'it' => 'Serate per te', 'en' => 'Evenings for yourself', 'ar' => 'أمسيات لك'], 'subtitle' => ['fr' => 'Des soins pour la fin de la journée, et des cadeaux pour ceux que vous aimez.', 'it' => 'Prodotti per la fine della giornata e regali per chi ami.', 'en' => 'Care for the end of the day, and presents for those you love.', 'ar' => 'عناية لآخر اليوم، وهدايا لمن تحب.'], 'style' => 'open', 'screen_share' => 88, 'overlay' => 25]],
            ['ticker', ['size' => 'large', 'style' => 'plain', 'separator' => 'star'], [
                ['message', ['text' => ['fr' => 'Soins du soir', 'it' => 'Cura della sera', 'en' => 'Evening care', 'ar' => 'عناية المساء']]], ['message', ['text' => ['fr' => 'Moments de calme', 'it' => 'Momenti di calma', 'en' => 'Quiet moments', 'ar' => 'لحظات هادئة']]], ['message', ['text' => ['fr' => 'Cadeaux pour vos proches', 'it' => 'Regali per chi ami', 'en' => 'Presents for loved ones', 'ar' => 'هدايا للأحبة']]],
            ]],
            ['editorial_collection', ['image' => ['photo' => 'premium'], 'mirror' => 'in_left_to_right', 'title' => ['fr' => 'Sérums et crèmes', 'it' => 'Sieri e creme', 'en' => 'Serums and creams', 'ar' => 'سيرومات وكريمات'], 'source' => 'category', 'source_id' => ['category' => 'skin'], 'layout' => 'over', 'limit' => 4]],
            ['editorial_collection', ['image' => ['photo' => 'personal', 'cut' => 'phone'], 'title' => ['fr' => 'Soins du corps', 'it' => 'Cura del corpo', 'en' => 'Body care', 'ar' => 'العناية بالجسم'], 'source' => 'category', 'source_id' => ['category' => 'body'], 'layout' => 'side', 'limit' => 4]],
            ['coupon_strip', ['style' => 'tickets']],
            ['featured_deal', ['style' => 'grid']],
        ],
    ],
    'gifts' => [
        'title' => ['fr' => 'Cadeaux', 'it' => 'Regali', 'en' => 'Gifts', 'ar' => 'الهدايا'],
        'sections' => [
            ['banner_strip', ['image' => ['photo' => 'gifts'], 'mirror' => 'in_left_to_right', 'title' => ['fr' => 'Un cadeau plein d’attention', 'it' => 'Un regalo che parla di attenzione', 'en' => 'A gift that shows you care', 'ar' => 'هدية تعبّر عن اهتمامك'], 'subtitle' => ['fr' => 'Pour la peau, les cheveux ou le corps : choisissez ce qui leur ressemble.', 'it' => 'Per la pelle, i capelli o il corpo: scegli ciò che somiglia a loro.', 'en' => 'Skin, hair or body care: choose what is most like them.', 'ar' => 'للبشرة أو الشعر أو الجسم: اختر ما يشبه من تحب.'], 'height' => 440, 'height_mobile' => 480, 'overlay' => 0, 'place' => 'start', 'parallax' => false]],
            ['interest_tiles', ['title' => ['fr' => 'Pour qui ?', 'it' => 'Per chi è?', 'en' => 'Who is it for?', 'ar' => 'لمن الهدية؟'], 'style' => 'tiles', 'columns' => 4, 'columns_mobile' => 2, 'height' => 300], [
                ['interest', ['image' => ['photo' => 'skincare', 'cut' => 'phone'], 'title' => ['fr' => 'Pour le visage', 'it' => 'Per il viso', 'en' => 'For the face', 'ar' => 'للوجه'], 'link' => ['to' => 'category', 'of' => 'skin']]],
                ['interest', ['image' => ['photo' => 'haircare', 'cut' => 'phone'], 'title' => ['fr' => 'Pour les cheveux', 'it' => 'Per i capelli', 'en' => 'For the hair', 'ar' => 'للشعر'], 'link' => ['to' => 'category', 'of' => 'hair']]],
                ['interest', ['image' => ['photo' => 'personal', 'cut' => 'phone'], 'title' => ['fr' => 'Pour le corps', 'it' => 'Per il corpo', 'en' => 'For the body', 'ar' => 'للجسم'], 'link' => ['to' => 'category', 'of' => 'body']]],
                ['interest', ['image' => ['photo' => 'men', 'cut' => 'phone'], 'title' => ['fr' => 'Pour lui', 'it' => 'Per lui', 'en' => 'For him', 'ar' => 'له'], 'link' => ['to' => 'page', 'of' => 'men-care']]],
            ]],
            ['product_slider', ['title' => ['fr' => 'Meilleures ventes', 'it' => 'I più venduti', 'en' => 'Best sellers', 'ar' => 'الأكثر مبيعًا'], 'source' => 'best_selling', 'style' => 'grid', 'limit' => 8, 'columns' => 4]],
        ],
    ],
    'offers' => ['deal_of_the_day' => ['style' => 'split'], 'clearance_sale' => ['style' => 'grid']],
    'skin-care-guide' => ['banner_strip' => ['image' => ['photo' => 'routine'], 'mirror' => 'in_left_to_right', 'overlay' => 0, 'place' => 'start', 'height' => 420]],
    'skin-type-guide' => [
        'title' => ['fr' => 'Guide des types de peau', 'it' => 'Guida ai tipi di pelle', 'en' => 'Skin type guide', 'ar' => 'دليل أنواع البشرة'],
        'sections' => [
            $opening('skincare', ['fr' => 'Quel est mon type de peau ?', 'it' => 'Qual è il mio tipo di pelle?', 'en' => 'What is my skin type?', 'ar' => 'ما نوع بشرتي؟'], ['fr' => 'Observez votre peau une heure après l’avoir lavée, sans rien appliquer.', 'it' => 'Osserva la pelle un’ora dopo averla lavata, senza applicare nulla.', 'en' => 'Look at your skin an hour after washing it, with nothing on it.', 'ar' => 'انظر إلى بشرتك بعد ساعة من غسلها، من دون أن تضع عليها شيئًا.']),
            ['content_columns', ['title' => ['fr' => 'Les signes, simplement', 'it' => 'I segni, in breve', 'en' => 'The signs, simply', 'ar' => 'العلامات ببساطة'], 'style' => 'line', 'columns' => 4], [
                ['column', ['title' => ['fr' => 'Sèche', 'it' => 'Secca', 'en' => 'Dry', 'ar' => 'جافة'], 'body' => ['fr' => 'Elle tire après le nettoyage. Préférez des nettoyants crémeux et des soins hydratants riches.', 'it' => 'Tira dopo la detersione. Preferisci detergenti cremosi e idratanti ricchi.', 'en' => 'It feels tight after washing. Look for creamy cleansers and rich moisturisers.', 'ar' => 'تشعر بشدّ بعد غسلها. اختر غسولًا كريميًا ومرطبًا غنيًا.']]],
                ['column', ['title' => ['fr' => 'Grasse', 'it' => 'Grassa', 'en' => 'Oily', 'ar' => 'دهنية'], 'body' => ['fr' => 'Elle brille sur le front, le nez et les joues. Préférez des textures légères et fluides.', 'it' => 'È lucida su fronte, naso e guance. Preferisci texture leggere e fluide.', 'en' => 'It shines on the forehead, nose and cheeks. Look for light, fluid textures.', 'ar' => 'تلمع على الجبين والأنف والخدين. اختر قوامًا خفيفًا.']]],
                ['column', ['title' => ['fr' => 'Mixte', 'it' => 'Mista', 'en' => 'Combination', 'ar' => 'مختلطة'], 'body' => ['fr' => 'Elle brille au centre et reste sèche sur les joues. Deux textures peuvent se compléter.', 'it' => 'È lucida al centro e secca sulle guance. Due texture possono convivere.', 'en' => 'It shines in the middle and is dry on the cheeks. Two textures can live side by side.', 'ar' => 'تلمع في الوسط وتجف على الخدين. يمكن استخدام قوامين معًا.']]],
                ['column', ['title' => ['fr' => 'Sensible', 'it' => 'Sensibile', 'en' => 'Sensitive', 'ar' => 'حساسة'], 'body' => ['fr' => 'Elle picote ou rougit facilement. Préférez des listes d’ingrédients courtes.', 'it' => 'Pizzica o si arrossa facilmente. Preferisci liste di ingredienti brevi.', 'en' => 'It stings or reddens easily. Keep to short lists of ingredients.', 'ar' => 'تحمرّ أو تشعر بوخز بسهولة. اختر منتجات قليلة المكونات.']]],
            ]],
            ['faq', ['eyebrow' => ['fr' => 'Guide de soin', 'it' => 'Guida alla cura', 'en' => 'Care guide', 'ar' => 'دليل العناية'], 'title' => ['fr' => 'Questions sur les types de peau', 'it' => 'Domande sui tipi di pelle', 'en' => 'Questions about skin types', 'ar' => 'أسئلة عن أنواع البشرة'], 'style' => 'two_column'], [
                ['qa', ['question' => ['fr' => 'Mon type de peau peut-il changer ?', 'it' => 'Il mio tipo di pelle può cambiare?', 'en' => 'Does my skin type change?', 'ar' => 'هل يتغير نوع بشرتي؟'], 'answer' => ['fr' => 'Oui, avec la saison, le climat et l’âge. Observez-la de nouveau de temps en temps.', 'it' => 'Sì, con la stagione, il clima e l’età. Osservala di nuovo di tanto in tanto.', 'en' => 'It can, with the season, the climate and age. Look again from time to time.', 'ar' => 'قد يتغير مع الموسم والمناخ والعمر. انظر إليها من وقت إلى آخر.']]],
                ['qa', ['question' => ['fr' => 'Qui peut me le dire avec certitude ?', 'it' => 'Chi può dirmelo con certezza?', 'en' => 'Who can tell me for certain?', 'ar' => 'من يؤكد لي ذلك؟'], 'answer' => ['fr' => 'Un dermatologue. Cette page vous aide à choisir des cosmétiques et ne remplace pas un avis médical.', 'it' => 'Un dermatologo. Questa pagina ti aiuta a scegliere i cosmetici e non sostituisce un parere medico.', 'en' => 'A dermatologist. This page helps you choose cosmetics and does not replace advice.', 'ar' => 'طبيب الجلدية. هذه الصفحة تساعدك في اختيار مستحضرات العناية ولا تغني عن الاستشارة الطبية.']]],
            ]],
            ['category_showcase', ['category_id' => ['category' => 'skin'], 'title' => ['fr' => 'Soins de la peau', 'it' => 'Cura della pelle', 'en' => 'Skin care', 'ar' => 'العناية بالبشرة'], 'banner' => false, 'style' => 'rail']],
        ],
    ],
    'sun-care-guide' => [
        'title' => ['fr' => 'Guide solaire', 'it' => 'Guida ai solari', 'en' => 'Sun care guide', 'ar' => 'دليل واقي الشمس'],
        'sections' => [
            $opening('sun', ['fr' => 'Bien utiliser sa protection solaire', 'it' => 'Come usare la protezione solare', 'en' => 'How to use sunscreen', 'ar' => 'كيف تستخدم واقي الشمس؟'], ['fr' => 'Quand l’appliquer, en quelle quantité et à quelle fréquence.', 'it' => 'Quando applicarla, quanta e ogni quanto.', 'en' => 'When to apply it, how much, and how often.', 'ar' => 'متى تضعه، وكم تضع منه، ومتى تعيده.']),
            ['content_columns', ['title' => ['fr' => 'Choisissez votre texture', 'it' => 'Scegli la tua texture', 'en' => 'Choose your texture', 'ar' => 'اختر القوام المناسب'], 'style' => 'line', 'columns' => 3], [
                ['column', ['title' => ['fr' => 'Fluide', 'it' => 'Fluido', 'en' => 'Fluid', 'ar' => 'سائل خفيف'], 'body' => ['fr' => 'Légère, et facile sous le maquillage.', 'it' => 'Leggero, e facile sotto il trucco.', 'en' => 'Light, and easy under make-up.', 'ar' => 'خفيف وسهل تحت المكياج.']]],
                ['column', ['title' => ['fr' => 'Crème', 'it' => 'Crema', 'en' => 'Cream', 'ar' => 'كريم'], 'body' => ['fr' => 'Plus riche, pour les peaux sèches.', 'it' => 'Più ricca, per la pelle secca.', 'en' => 'Richer, for dry skin.', 'ar' => 'أغنى، للبشرة الجافة.']]],
                ['column', ['title' => ['fr' => 'Spray', 'it' => 'Spray', 'en' => 'Spray', 'ar' => 'بخاخ'], 'body' => ['fr' => 'Pratique pour le corps. Étalez-le à la main.', 'it' => 'Pratico per il corpo. Stendilo con la mano.', 'en' => 'Practical for the body. Spread it by hand.', 'ar' => 'عملي للجسم. وزّعه باليد.']]],
            ]],
            ['routine', ['title' => ['fr' => 'Quatre habitudes pour les jours de soleil', 'it' => 'Quattro abitudini per le giornate di sole', 'en' => 'Four habits for sunny days', 'ar' => 'أربع عادات للأيام المشمسة'], 'style' => 'cards', 'columns' => 4, 'columns_mobile' => 2], [
                ['step', ['title' => ['fr' => 'Avant de sortir', 'it' => 'Prima di uscire', 'en' => 'Before you go out', 'ar' => 'قبل الخروج'], 'body' => ['fr' => 'Appliquez-la sur une peau sèche, en dernière étape.', 'it' => 'Applicala sulla pelle asciutta, come ultimo passo.', 'en' => 'Apply it to dry skin, as the last step.', 'ar' => 'ضعه على بشرة جافة، كآخر خطوة.']]],
                ['step', ['title' => ['fr' => 'En quantité suffisante', 'it' => 'Nella giusta quantità', 'en' => 'Enough of it', 'ar' => 'كمية كافية'], 'body' => ['fr' => 'N’oubliez pas les oreilles, la nuque et le dos des mains.', 'it' => 'Non dimenticare orecchie, collo e dorso delle mani.', 'en' => 'Do not forget ears, neck and the back of the hands.', 'ar' => 'لا تنسَ الأذنين والعنق وظهر اليدين.']]],
                ['step', ['title' => ['fr' => 'Renouveler', 'it' => 'Rinnovarla', 'en' => 'Again', 'ar' => 'أعد وضعه'], 'body' => ['fr' => 'Toutes les deux heures, et après la baignade ou le séchage.', 'it' => 'Ogni due ore, e dopo il bagno o dopo essersi asciugati.', 'en' => 'Every two hours, and after bathing or wiping.', 'ar' => 'كل ساعتين، وبعد السباحة أو التجفيف.']]],
                ['step', ['title' => ['fr' => 'Et de l’ombre', 'it' => 'E un po’ d’ombra', 'en' => 'And shade', 'ar' => 'والظل أيضًا'], 'body' => ['fr' => 'Un chapeau, des vêtements et de l’ombre au milieu de la journée.', 'it' => 'Un cappello, indumenti e ombra nelle ore centrali.', 'en' => 'A hat, clothes and shade in the middle of the day.', 'ar' => 'قبعة وملابس وظل في منتصف النهار.']]],
            ]],
            ['faq', ['eyebrow' => ['fr' => 'Guide solaire', 'it' => 'Guida ai solari', 'en' => 'Sun care guide', 'ar' => 'دليل واقي الشمس'], 'title' => ['fr' => 'Questions sur les soins solaires', 'it' => 'Domande sui solari', 'en' => 'Questions about sun care', 'ar' => 'أسئلة عن واقي الشمس'], 'style' => 'two_column'], [
                ['qa', ['question' => ['fr' => 'Où lire l’indice de protection ?', 'it' => 'Dove leggo il fattore di protezione?', 'en' => 'Where do I read the protection factor?', 'ar' => 'أين أقرأ عامل الحماية؟'], 'answer' => ['fr' => 'Sur l’emballage, à côté des lettres SPF ou FPS.', 'it' => 'Sulla confezione, accanto alle lettere SPF.', 'en' => 'On the pack, beside the letters SPF.', 'ar' => 'على العبوة، بجانب الحروف SPF.']]],
                ['qa', ['question' => ['fr' => 'Puis-je utiliser le flacon de l’an dernier ?', 'it' => 'Posso usare il flacone dell’anno scorso?', 'en' => 'Can I use last year’s bottle?', 'ar' => 'هل أستخدم عبوة العام الماضي؟'], 'answer' => ['fr' => 'Regardez la date et le symbole du pot ouvert sur l’emballage : il indique combien de mois le produit se conserve après ouverture.', 'it' => 'Guarda la data e il simbolo del vasetto aperto sulla confezione: indica per quanti mesi il prodotto si conserva dopo l’apertura.', 'en' => 'Look at the date and at the open jar symbol on the pack, which says how many months it keeps once opened.', 'ar' => 'انظر إلى التاريخ وإلى رمز العلبة المفتوحة على العبوة، فهو يذكر عدد الأشهر التي يصلح فيها المنتج بعد فتحه.']]],
            ]],
            ['category_showcase', ['category_id' => ['category' => 'skin'], 'title' => ['fr' => 'Soins de la peau', 'it' => 'Cura della pelle', 'en' => 'Skin care', 'ar' => 'العناية بالبشرة'], 'banner' => false, 'style' => 'rail']],
        ],
    ],
    'our-story' => [
        'title' => ['fr' => 'Notre histoire', 'it' => 'La nostra storia', 'en' => 'Our story', 'ar' => 'قصتنا'],
        'sections' => [
            ['split_banner', ['height' => 500], [
                ['split', ['image' => ['photo' => 'glasswall'], 'eyebrow' => ['fr' => 'Notre histoire', 'it' => 'La nostra storia', 'en' => 'Our story', 'ar' => 'قصتنا'], 'title' => ['fr' => AuraIdentity::NAME . ', Dermatological Laboratories', 'it' => AuraIdentity::NAME . ', Dermatological Laboratories', 'en' => AuraIdentity::NAME . ', Dermatological Laboratories', 'ar' => 'جوفيلاب، Dermatological Laboratories'], 'body' => ['fr' => 'Des soins pour la peau, les cheveux et le corps, et des guides simples pour vous aider à choisir.', 'it' => 'Prodotti per pelle, capelli e corpo, e guide semplici per aiutarti a scegliere.', 'en' => 'Skin, hair and body care, with simple guides to help you choose.', 'ar' => 'عناية بالبشرة والشعر والجسم، مع أدلة بسيطة تساعدك على الاختيار.']]],
            ]],
            ['stats_bar', ['title' => ['fr' => 'La gamme aujourd’hui', 'it' => 'La gamma oggi', 'en' => 'The range today', 'ar' => 'التشكيلة اليوم'], 'columns' => 2, 'style' => 'boxed'], [
                ['stat', ['source' => 'products', 'label' => ['fr' => 'Produits', 'it' => 'Prodotti', 'en' => 'Products', 'ar' => 'منتج']]],
                ['stat', ['source' => 'categories', 'label' => ['fr' => 'Catégories', 'it' => 'Categorie', 'en' => 'Categories', 'ar' => 'الأقسام'], 'icon' => 'gift']],
            ]],
            ['image_gallery', ['style' => 'masonry', 'columns' => 3, 'caption' => 'none'], [
                ['picture', ['image' => ['photo' => 'skincare', 'cut' => 'phone']]], ['picture', ['image' => ['photo' => 'gifts', 'cut' => 'square']]], ['picture', ['image' => ['photo' => 'wellness', 'cut' => 'phone']]],
                ['picture', ['image' => ['photo' => 'sun', 'cut' => 'square']]], ['picture', ['image' => ['photo' => 'personal', 'cut' => 'phone']]], ['picture', ['image' => ['photo' => 'routine', 'cut' => 'square']]],
            ]],
        ],
    ],
    'help' => ['faq' => ['style' => 'two_column']],
];
