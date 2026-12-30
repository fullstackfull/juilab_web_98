<?php

use App\Services\Theme\AuraIdentity;

// Sections that several ready-made themes begin with, each in clothes of its own there, and that the library of the studio offers one by one.
return [
    'announcement' => [
        'title' => ['fr' => 'Annonce', 'it' => 'Annuncio', 'en' => 'Announcement', 'ar' => 'شريط إعلان'],
        'section' => ['announcement_bar', ['text' => ['fr' => 'Soins de la peau, des cheveux et du corps, par ' . AuraIdentity::NAME, 'it' => 'La cura di pelle, capelli e corpo, firmata ' . AuraIdentity::NAME, 'en' => 'Skin, hair and body care, by ' . AuraIdentity::NAME, 'ar' => 'عناية بالبشرة والشعر والجسم من جوفيلاب'], 'link' => ['to' => 'collection', 'of' => 'all']]],
    ],
    'first_screen' => [
        'title' => ['fr' => 'Ouverture à deux images', 'it' => 'Apertura con due immagini', 'en' => 'First screen with two slides', 'ar' => 'واجهة بشريحتين'],
        'section' => ['hero_banner', ['height' => 560, 'height_mobile' => 480, 'mirror' => 'in_left_to_right'], [
            ['slide', ['image' => ['picture' => 'wide-forest'], 'title' => ['fr' => 'Le soin, en toute simplicité', 'it' => 'La cura, con semplicità', 'en' => 'Care, kept simple', 'ar' => 'عناية بسيطة'], 'subtitle' => ['fr' => 'Soins de la peau, des cheveux et du corps des laboratoires ' . AuraIdentity::NAME . '.', 'it' => 'Prodotti per pelle, capelli e corpo dei laboratori ' . AuraIdentity::NAME . '.', 'en' => 'Skin, hair and body care from the ' . AuraIdentity::NAME . ' laboratories.', 'ar' => 'عناية بالبشرة والشعر والجسم من مختبرات جوفيلاب.'], 'button_text' => ['fr' => 'Découvrir la boutique', 'it' => 'Vai allo shop', 'en' => 'Shop now', 'ar' => 'تسوّق الآن'], 'link' => ['to' => 'collection', 'of' => 'all']]],
            ['slide', ['image' => ['picture' => 'wide-sage'], 'eyebrow' => ['fr' => 'Soins de la peau', 'it' => 'Cura della pelle', 'en' => 'Skin care', 'ar' => 'العناية بالبشرة'], 'title' => ['fr' => 'Votre routine commence ici', 'it' => 'La tua routine comincia qui', 'en' => 'A calm routine starts here', 'ar' => 'روتين هادئ يبدأ من هنا'], 'button_text' => ['fr' => 'Découvrir les soins de la peau', 'it' => 'Scopri la cura della pelle', 'en' => 'Discover skin care', 'ar' => 'اكتشف العناية بالبشرة'], 'link' => ['to' => 'category', 'of' => 'skin']]],
        ]],
    ],
    'collections' => [
        'title' => ['fr' => 'La gamme ' . AuraIdentity::NAME, 'it' => 'La gamma ' . AuraIdentity::NAME, 'en' => 'The ' . AuraIdentity::NAME . ' range', 'ar' => 'تشكيلة جوفيلاب'],
        'section' => ['interest_tiles', ['eyebrow' => ['fr' => 'La gamme ' . AuraIdentity::NAME, 'it' => 'La gamma ' . AuraIdentity::NAME, 'en' => 'The ' . AuraIdentity::NAME . ' range', 'ar' => 'تشكيلة جوفيلاب'], 'title' => ['fr' => 'Choisissez ce qui compte aujourd’hui', 'it' => 'Scegli ciò che conta oggi', 'en' => 'Choose what matters today', 'ar' => 'اختر ما يهمك اليوم'], 'style' => 'tiles', 'columns' => 3], [
            ['interest', ['image' => ['picture' => 'tall-sage'], 'title' => ['fr' => 'Soins quotidiens', 'it' => 'Cura quotidiana', 'en' => 'Everyday care', 'ar' => 'عناية يومية'], 'link' => ['to' => 'category', 'of' => 'skin']]],
            ['interest', ['image' => ['picture' => 'tall-sand'], 'title' => ['fr' => 'Soins des cheveux', 'it' => 'Cura dei capelli', 'en' => 'Hair care', 'ar' => 'العناية بالشعر'], 'link' => ['to' => 'category', 'of' => 'hair']]],
            ['interest', ['image' => ['picture' => 'tall-ivory'], 'title' => ['fr' => 'Soins du corps', 'it' => 'Cura del corpo', 'en' => 'Body care', 'ar' => 'العناية بالجسم'], 'link' => ['to' => 'category', 'of' => 'body']]],
        ]],
    ],
    'story' => [
        'title' => ['fr' => 'Bannière éditoriale', 'it' => 'Banner editoriale', 'en' => 'Editorial banner', 'ar' => 'لافتة قصصية'],
        'section' => ['split_banner', ['height' => 460], [
            ['split', ['image' => ['picture' => 'wide-ivory'], 'eyebrow' => ['fr' => 'Par ' . AuraIdentity::NAME, 'it' => 'Da ' . AuraIdentity::NAME, 'en' => 'From ' . AuraIdentity::NAME, 'ar' => 'من جوفيلاب'], 'title' => ['fr' => 'Prenez votre temps', 'it' => 'Prenditi il tuo tempo', 'en' => 'Take your time', 'ar' => 'خذ وقتك'], 'body' => ['fr' => 'Toute la gamme au même endroit, pour choisir sereinement ce qui vous convient.', 'it' => 'Tutta la gamma in un unico posto, per scegliere con calma ciò che fa per te.', 'en' => 'The whole range in one place, so you can choose what suits you calmly.', 'ar' => 'التشكيلة كلها في مكان واحد، لتختار بهدوء ما يناسبك.'], 'button_text' => ['fr' => 'Lire notre histoire', 'it' => 'Leggi la nostra storia', 'en' => 'Read our story', 'ar' => 'اقرأ قصتنا'], 'link' => ['to' => 'page', 'of' => 'our-story']]],
        ]],
    ],
    'routine' => [
        'title' => ['fr' => 'Les étapes du soin', 'it' => 'I passi della cura', 'en' => 'Steps of care', 'ar' => 'خطوات العناية'],
        'section' => ['routine', ['eyebrow' => ['fr' => 'Guide de soin', 'it' => 'Guida alla cura', 'en' => 'Care guide', 'ar' => 'دليل العناية'], 'title' => ['fr' => 'Trois étapes chaque soir', 'it' => 'Tre passi ogni sera', 'en' => 'Three steps every evening', 'ar' => 'ثلاث خطوات كل مساء'], 'style' => 'cards', 'columns' => 3], [
            ['step', ['title' => ['fr' => 'Nettoyer', 'it' => 'Detergere', 'en' => 'Cleanse', 'ar' => 'نظّف'], 'body' => ['fr' => 'Retirez en douceur le maquillage et la protection solaire.', 'it' => 'Rimuovi con delicatezza il trucco e la protezione solare.', 'en' => 'Take off make-up and sunscreen gently.', 'ar' => 'أزل المكياج وواقي الشمس بلطف.']]],
            ['step', ['title' => ['fr' => 'Soigner', 'it' => 'Trattare', 'en' => 'Treat', 'ar' => 'اعتنِ'], 'body' => ['fr' => 'Choisissez le produit adapté à votre type de peau.', 'it' => 'Scegli il prodotto adatto al tuo tipo di pelle.', 'en' => 'Choose the product for your skin type.', 'ar' => 'اختر المنتج المناسب لنوع بشرتك.']]],
            ['step', ['title' => ['fr' => 'Hydrater', 'it' => 'Idratare', 'en' => 'Moisturise', 'ar' => 'رطّب'], 'body' => ['fr' => 'Terminez par un soin hydratant adapté à votre type de peau.', 'it' => 'Concludi con un idratante adatto al tuo tipo di pelle.', 'en' => 'Finish with a moisturiser that suits your skin type.', 'ar' => 'اختم بمرطب يناسب نوع بشرتك.']]],
        ]],
    ],
    'picks' => [
        'title' => ['fr' => 'Produits par onglets', 'it' => 'Prodotti a schede', 'en' => 'Product tabs', 'ar' => 'تبويبات المنتجات'],
        'section' => ['product_tabs', ['title' => ['fr' => 'Notre sélection pour vous', 'it' => 'Selezionati per te', 'en' => 'Picked for you', 'ar' => 'اخترنا لك'], 'style' => 'rail'], [
            ['tab', ['label' => ['fr' => 'Nouveautés', 'it' => 'Novità', 'en' => 'New in', 'ar' => 'وصل حديثًا'], 'source' => 'new_arrival']],
            ['tab', ['label' => ['fr' => 'Meilleures ventes', 'it' => 'I più venduti', 'en' => 'Best sellers', 'ar' => 'الأكثر مبيعًا'], 'source' => 'best_selling']],
            ['tab', ['label' => ['fr' => 'À la une', 'it' => 'In evidenza', 'en' => 'Featured', 'ar' => 'مختارات'], 'source' => 'featured']],
        ]],
    ],
    'trust' => [
        'title' => ['fr' => 'Acheter chez nous', 'it' => 'Acquistare da noi', 'en' => 'Shopping with us', 'ar' => 'مزايا التسوق'],
        'section' => ['usp_strip', ['columns' => 4, 'style' => 'boxed'], [
            ['usp', ['icon' => 'shipping', 'title' => ['fr' => 'Livré chez vous', 'it' => 'Consegna a casa tua', 'en' => 'Delivered to you', 'ar' => 'توصيل إلى عنوانك'], 'subtitle' => ['fr' => 'Options et frais affichés avant le paiement', 'it' => 'Opzioni e costi visibili prima del pagamento', 'en' => 'See the options and cost before you pay', 'ar' => 'ترى الخيارات والتكلفة قبل الدفع']]],
            ['usp', ['icon' => 'secure', 'title' => ['fr' => 'Paiement sécurisé', 'it' => 'Pagamento sicuro', 'en' => 'Secure payment', 'ar' => 'دفع آمن'], 'subtitle' => ['fr' => 'Choisissez votre moyen de paiement à la commande', 'it' => 'Scegli come pagare al momento dell’ordine', 'en' => 'Choose how to pay at checkout', 'ar' => 'تختار طريقة الدفع عند إتمام الطلب']]],
            ['usp', ['icon' => 'returns', 'title' => ['fr' => 'Retours clairs', 'it' => 'Resi chiari', 'en' => 'Clear returns', 'ar' => 'إرجاع واضح'], 'subtitle' => ['fr' => 'Les conditions figurent dans la politique de remboursement', 'it' => 'Le condizioni sono nella politica di rimborso', 'en' => 'The conditions are in the refund policy', 'ar' => 'الشروط مكتوبة في سياسة الإرجاع']]],
            ['usp', ['icon' => 'support', 'title' => ['fr' => 'À votre écoute', 'it' => 'Siamo qui per aiutarti', 'en' => 'Here to help', 'ar' => 'نحن هنا للمساعدة'], 'subtitle' => ['fr' => 'Écrivez-nous dès que vous en avez besoin', 'it' => 'Scrivici ogni volta che ne hai bisogno', 'en' => 'Write to us whenever you need us', 'ar' => 'راسلنا متى احتجت إلينا']]],
        ]],
    ],
    'newsletter' => [
        'title' => ['fr' => 'Lettre d’information', 'it' => 'Newsletter', 'en' => 'Newsletter', 'ar' => 'النشرة البريدية'],
        'section' => ['newsletter', ['title' => ['fr' => 'Nos nouveautés dans votre boîte mail', 'it' => 'Le novità nella tua casella', 'en' => 'What is new, in your inbox', 'ar' => 'جديدنا في بريدك'], 'subtitle' => ['fr' => 'Inscrivez-vous pour recevoir nos nouveautés et nos offres.', 'it' => 'Iscriviti per ricevere novità e offerte.', 'en' => 'Subscribe for new arrivals and offers.', 'ar' => 'اشترك ليصلك جديد المتجر وعروضه.'], 'style' => 'panel']],
    ],
];
