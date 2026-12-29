<?php

// What stands around the pages the shop already has. Each keeps its own work in the locked row `page_core`; paying is left with nothing that leads away from it.
$band = static fn (string $photo, array $title, array $words): array => ['banner_strip', [
    'image' => ['photo' => $photo], 'mirror' => 'in_left_to_right', 'title' => $title, 'subtitle' => $words, 'height' => 260, 'height_mobile' => 260, 'overlay' => 0, 'place' => 'start', 'parallax' => false,
]];
$seen = ['recently_viewed', ['title' => ['fr' => 'Vus récemment', 'it' => 'Visti di recente', 'en' => 'Recently viewed', 'ar' => 'شاهدتها مؤخرًا']]];
$best = ['product_slider', ['title' => ['fr' => 'Meilleures ventes', 'it' => 'I più venduti', 'en' => 'Best sellers', 'ar' => 'الأكثر مبيعًا'], 'source' => 'best_selling', 'style' => 'rail', 'limit' => 10]];

return [
    'shop-products' => [$band('glasswall', ['fr' => 'Tous les produits', 'it' => 'Tutti i prodotti', 'en' => 'All products', 'ar' => 'كل المنتجات'], ['fr' => 'Utilisez les filtres pour trouver plus vite ce qui vous convient.', 'it' => 'Usa i filtri per trovare prima ciò che fa per te.', 'en' => 'Use the filters to reach what suits you sooner.', 'ar' => 'استخدم التصفية لتصل إلى ما يناسبك أسرع.']), ['page_core', ['page_heading' => 'plain', 'columns' => 4]], $seen],
    'shop-category' => [['page_core', ['columns' => 4]], $seen],
    'shop-categories' => [$band('silk_sage', ['fr' => 'Catégories', 'it' => 'Categorie', 'en' => 'Categories', 'ar' => 'الأقسام'], ['fr' => 'Toute la gamme, bien rangée.', 'it' => 'Tutta la gamma, in ordine.', 'en' => 'The whole range, in order.', 'ar' => 'التشكيلة كلها، مرتّبة.']), ['page_core', ['page_heading' => 'plain']], $best],
    'shop-brands' => [$band('premium', ['fr' => 'Nos lignes de soin', 'it' => 'Le nostre linee', 'en' => 'Our lines', 'ar' => 'خطوط منتجاتنا'], ['fr' => 'Toutes les lignes de la gamme.', 'it' => 'Tutte le linee della gamma.', 'en' => 'Every line of the range.', 'ar' => 'كل خطوط التشكيلة.']), ['page_core', ['page_heading' => 'plain']]],
    'shop-brand' => [['page_core', ['columns' => 4]], $seen],
    'shop-offers' => [$band('silk_rose', ['fr' => 'Offres', 'it' => 'Offerte', 'en' => 'Offers', 'ar' => 'العروض'], ['fr' => 'Chaque offre affichée ici est en cours, avec ses conditions.', 'it' => 'Ogni offerta qui è in corso, con le sue condizioni.', 'en' => 'Every offer here is running now, with its written terms.', 'ar' => 'كل عرض هنا ساري الآن بشروطه المكتوبة.']), ['page_core', ['page_heading' => 'plain', 'columns' => 4]], ['coupon_strip', ['style' => 'tickets']]],
    'shop-search' => [['page_core', ['columns' => 4]], ['trending_searches', ['title' => ['fr' => 'Les recherches du moment', 'it' => 'Le ricerche più frequenti', 'en' => 'What people look for', 'ar' => 'يبحث عنه المتسوقون'], 'style' => 'chips']], $best],
    'shop-product' => [['page_core', []], '@trust' => ['style' => 'plain'], $seen],
    'shop-vendors' => [$band('silk', ['fr' => 'Où acheter', 'it' => 'Dove acquistare', 'en' => 'Where to buy', 'ar' => 'أين تشتري'], ['fr' => 'Les boutiques qui proposent nos produits ici.', 'it' => 'I negozi che offrono qui i nostri prodotti.', 'en' => 'The shops that offer our products here.', 'ar' => 'المتاجر التي تعرض منتجاتنا هنا.']), ['page_core', ['page_heading' => 'plain']]],
    'shop-vendor' => [['page_core', ['columns' => 4]], $seen],
    'shop-cart' => [['page_core', []], '@trust' => ['style' => 'plain'], $best],
    'shop-checkout' => [['page_core', []], '@trust' => ['style' => 'plain']],
    'shop-account' => [['page_core', []], $seen],
    'shop-wishlist' => [['page_core', []], $best],
    'shop-orders' => [['page_core', []], ['faq', ['title' => ['fr' => 'Questions sur les commandes', 'it' => 'Domande sugli ordini', 'en' => 'Questions about orders', 'ar' => 'أسئلة عن الطلبات'], 'style' => 'panel'], [
        ['qa', ['question' => ['fr' => 'Où suivre ma commande ?', 'it' => 'Dove seguo il mio ordine?', 'en' => 'Where do I follow my order?', 'ar' => 'أين أتابع طلبي؟'], 'answer' => ['fr' => 'Ouvrez la commande depuis cette page pour voir où elle en est et tout ce qui y est enregistré.', 'it' => 'Apri l’ordine da questa pagina per vedere a che punto è e tutto ciò che vi è registrato.', 'en' => 'Open the order from this page to see where it stands and everything recorded on it.', 'ar' => 'افتح الطلب من هذه الصفحة لترى حالته وكل ما سُجّل عليه.']]],
        ['qa', ['question' => ['fr' => 'Comment demander le retour d’un produit ?', 'it' => 'Come chiedo il reso di un prodotto?', 'en' => 'How do I ask to return a product?', 'ar' => 'كيف أطلب إرجاع منتج؟'], 'answer' => ['fr' => 'Depuis le détail de la commande, si la politique de remboursement permet le retour de ce produit.', 'it' => 'Dai dettagli dell’ordine, quando la politica di rimborso consente il reso di quel prodotto.', 'en' => 'From the details of the order, when the refund policy allows that product to be returned.', 'ar' => 'من تفاصيل الطلب متى كان المنتج قابلًا للإرجاع بحسب سياسة الاسترجاع.']]],
    ]]],
    'shop-wallet' => [['page_core', []]],
    'shop-loyalty' => [['page_core', []], $best],
    'shop-contact' => [$band('silk_sage', ['fr' => 'Nous sommes là', 'it' => 'Siamo qui', 'en' => 'We are here', 'ar' => 'نحن هنا'], ['fr' => 'Écrivez-nous, nous vous répondrons.', 'it' => 'Scrivici e ti risponderemo.', 'en' => 'Write to us and we will answer.', 'ar' => 'اكتب لنا وسنرد عليك.']), ['page_core', []]],
    'shop-content' => [['page_core', []]],
];
