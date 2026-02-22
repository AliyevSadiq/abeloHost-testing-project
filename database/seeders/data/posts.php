<?php



$lorem = static function (int $n) use (&$lorem): string {
    $pool = [
        '<p>Fashion is an ever-evolving tapestry of creativity, culture, and commerce. From haute couture runways in Paris to streetwear trends born in Tokyo, the fashion industry shapes how we express ourselves through clothing and accessories.</p>',
        '<p>The intersection of technology and fashion is producing exciting new materials and manufacturing methods. Smart fabrics, sustainable textiles, and 3D-printed accessories are reshaping what is possible in design.</p>',
        '<p>Beauty routines have transformed dramatically over the past decade. The rise of social media influencers and YouTube tutorials has democratised beauty knowledge, giving everyone access to professional-level tips and techniques.</p>',
        '<p>Skincare is now a science. Consumers are more ingredient-savvy than ever, scrutinising labels for retinol, hyaluronic acid, niacinamide, and vitamin C serums. Understanding your skin type is the first step to building an effective routine.</p>',
        '<p>Food has always been central to human culture and identity. Every dish tells a story — of geography, history, migration, and innovation. Modern gastronomy celebrates both heritage recipes and bold culinary experimentation.</p>',
        '<p>The farm-to-table movement has encouraged diners and home cooks alike to think about where their food comes from. Locally sourced, seasonal ingredients not only taste better but also support communities and reduce environmental impact.</p>',
        '<p>Travel opens the mind to perspectives that no book or screen can fully replicate. Immersing yourself in a foreign culture — its language, food, architecture, and daily rhythms — fundamentally changes how you see the world.</p>',
        '<p>Slow travel has emerged as a meaningful alternative to rushed itineraries. Rather than ticking off tourist attractions, slow travellers choose to spend weeks or months in one place, building genuine connections and deeper understanding.</p>',
        '<p>Sustainable fashion asks us to reconsider our relationship with clothing. Choosing quality over quantity, shopping second-hand, and supporting ethical brands are small steps that collectively make a significant difference.</p>',
        '<p>Colour theory plays a vital role in fashion design. Understanding how hues interact — complementary, analogous, triadic — helps designers create collections that are visually cohesive and emotionally evocative.</p>',
    ];

    return implode("\n", array_slice($pool, 0, $n));
};

return [

    // ── Fashion ──────────────────────────────────────────────────────────────

    [
        'title'        => 'The Rise of Quiet Luxury in 2024',
        'slug'         => 'rise-of-quiet-luxury-2024',
        'description'  => 'Understated elegance is taking over runways and wardrobes worldwide. Discover what quiet luxury means and how to embrace it.',
        'content'      => $lorem(4),
        'image'        => 'https://picsum.photos/seed/fashion1/800/500',
        'views'        => 1248,
        'published_at' => '2024-10-15 09:00:00',
        'categories'   => ['fashion'],
    ],
    [
        'title'        => 'Autumn/Winter Colour Trends You Need to Know',
        'slug'         => 'autumn-winter-colour-trends',
        'description'  => 'From rich burgundies to earthy terracottas — here are the palette choices that dominated the season.',
        'content'      => $lorem(4),
        'image'        => 'https://picsum.photos/seed/fashion2/800/500',
        'views'        => 987,
        'published_at' => '2024-09-28 10:30:00',
        'categories'   => ['fashion'],
    ],
    [
        'title'        => 'How Streetwear Changed the Luxury Market',
        'slug'         => 'streetwear-changed-luxury-market',
        'description'  => 'Supreme, Off-White, and the cultural movement that forced luxury houses to rethink everything.',
        'content'      => $lorem(5),
        'image'        => 'https://picsum.photos/seed/fashion3/800/500',
        'views'        => 2310,
        'published_at' => '2024-09-10 08:00:00',
        'categories'   => ['fashion'],
    ],
    [
        'title'        => 'Sustainable Fashion: Brands Leading the Change',
        'slug'         => 'sustainable-fashion-brands',
        'description'  => 'These labels are proving that style and sustainability are not mutually exclusive.',
        'content'      => $lorem(4),
        'image'        => 'https://picsum.photos/seed/fashion4/800/500',
        'views'        => 1530,
        'published_at' => '2024-08-22 11:00:00',
        'categories'   => ['fashion'],
    ],
    [
        'title'        => 'Capsule Wardrobe: 10 Pieces for Every Occasion',
        'slug'         => 'capsule-wardrobe-10-pieces',
        'description'  => 'Build a timeless wardrobe with these ten essential items that work across every season.',
        'content'      => $lorem(4),
        'image'        => 'https://picsum.photos/seed/fashion5/800/500',
        'views'        => 4200,
        'published_at' => '2024-08-05 14:00:00',
        'categories'   => ['fashion'],
    ],
    [
        'title'        => 'The Return of the Mini Skirt',
        'slug'         => 'return-of-the-mini-skirt',
        'description'  => 'A fashion icon is back — and this time it is here with a modern, empowering twist.',
        'content'      => $lorem(3),
        'image'        => 'https://picsum.photos/seed/fashion6/800/500',
        'views'        => 879,
        'published_at' => '2024-07-18 09:30:00',
        'categories'   => ['fashion'],
    ],

    // ── Beauty ───────────────────────────────────────────────────────────────

    [
        'title'        => 'Your Complete 5-Step Skincare Routine',
        'slug'         => 'complete-5-step-skincare-routine',
        'description'  => 'Cleanse, tone, treat, moisturise, protect — the definitive guide to a morning skincare routine.',
        'content'      => $lorem(4),
        'image'        => 'https://picsum.photos/seed/beauty1/800/500',
        'views'        => 5820,
        'published_at' => '2024-10-18 07:00:00',
        'categories'   => ['beauty'],
    ],
    [
        'title'        => 'The Best Retinol Products of the Year',
        'slug'         => 'best-retinol-products',
        'description'  => 'We tested 12 retinol serums and creams so you don\'t have to. Here are our top picks.',
        'content'      => $lorem(4),
        'image'        => 'https://picsum.photos/seed/beauty2/800/500',
        'views'        => 3100,
        'published_at' => '2024-10-02 09:00:00',
        'categories'   => ['beauty'],
    ],
    [
        'title'        => 'Glass Skin: The Korean Beauty Secret Explained',
        'slug'         => 'glass-skin-korean-beauty-secret',
        'description'  => 'The dewy, luminous complexion trend that has taken over social media — and how to achieve it.',
        'content'      => $lorem(5),
        'image'        => 'https://picsum.photos/seed/beauty3/800/500',
        'views'        => 7450,
        'published_at' => '2024-09-15 10:00:00',
        'categories'   => ['beauty'],
    ],
    [
        'title'        => 'Makeup Trends Dominating This Season',
        'slug'         => 'makeup-trends-this-season',
        'description'  => 'From bold graphic liner to blurred lips — these are the looks you will see everywhere.',
        'content'      => $lorem(4),
        'image'        => 'https://picsum.photos/seed/beauty4/800/500',
        'views'        => 2280,
        'published_at' => '2024-08-30 08:30:00',
        'categories'   => ['beauty', 'fashion'],
    ],

    // ── Food ─────────────────────────────────────────────────────────────────

    [
        'title'        => 'The Art of Making Perfect Pasta from Scratch',
        'slug'         => 'perfect-pasta-from-scratch',
        'description'  => 'Flour, eggs, salt — and a little patience. Everything you need to make silky handmade pasta.',
        'content'      => $lorem(5),
        'image'        => 'https://picsum.photos/seed/food1/800/500',
        'views'        => 3400,
        'published_at' => '2024-10-20 11:00:00',
        'categories'   => ['food'],
    ],
    [
        'title'        => '10 Street Foods You Must Try in Southeast Asia',
        'slug'         => 'street-foods-southeast-asia',
        'description'  => 'Pad Thai, banh mi, satay, and more — the essential street food guide for your next trip.',
        'content'      => $lorem(4),
        'image'        => 'https://picsum.photos/seed/food2/800/500',
        'views'        => 2900,
        'published_at' => '2024-10-05 12:00:00',
        'categories'   => ['food', 'travel'],
    ],
    [
        'title'        => 'Fermentation for Beginners: Kimchi & Kombucha',
        'slug'         => 'fermentation-beginners-kimchi-kombucha',
        'description'  => 'Unlock the world of fermented foods and drinks with these approachable starter recipes.',
        'content'      => $lorem(5),
        'image'        => 'https://picsum.photos/seed/food3/800/500',
        'views'        => 1850,
        'published_at' => '2024-09-20 10:00:00',
        'categories'   => ['food'],
    ],
    [
        'title'        => 'Plant-Based Proteins: A Complete Guide',
        'slug'         => 'plant-based-proteins-guide',
        'description'  => 'Legumes, tofu, tempeh, seitan — how to get all the protein you need on a plant-based diet.',
        'content'      => $lorem(4),
        'image'        => 'https://picsum.photos/seed/food4/800/500',
        'views'        => 1120,
        'published_at' => '2024-08-12 09:00:00',
        'categories'   => ['food'],
    ],

    // ── Travel ───────────────────────────────────────────────────────────────

    [
        'title'        => 'Exploring Kyoto: A 5-Day Itinerary',
        'slug'         => 'exploring-kyoto-5-day-itinerary',
        'description'  => 'Temples, tea houses, bamboo groves, and hidden alleys — how to spend five perfect days in Kyoto.',
        'content'      => $lorem(5),
        'image'        => 'https://picsum.photos/seed/travel1/800/500',
        'views'        => 6300,
        'published_at' => '2024-10-22 08:00:00',
        'categories'   => ['travel'],
    ],
    [
        'title'        => 'The Best Hidden Beaches in Portugal',
        'slug'         => 'hidden-beaches-portugal',
        'description'  => 'Escape the crowds and discover the secluded coves and wild Atlantic shores of Portugal.',
        'content'      => $lorem(4),
        'image'        => 'https://picsum.photos/seed/travel2/800/500',
        'views'        => 4750,
        'published_at' => '2024-10-08 09:30:00',
        'categories'   => ['travel'],
    ],
    [
        'title'        => 'How to Travel Europe on a Budget in 2024',
        'slug'         => 'travel-europe-on-a-budget-2024',
        'description'  => 'Rail passes, hostels, free museums, and local markets — the complete budget travel playbook.',
        'content'      => $lorem(5),
        'image'        => 'https://picsum.photos/seed/travel3/800/500',
        'views'        => 5100,
        'published_at' => '2024-09-25 10:00:00',
        'categories'   => ['travel'],
    ],
    [
        'title'        => 'Safari in Kenya: What to Expect on Your First Trip',
        'slug'         => 'safari-kenya-first-trip',
        'description'  => 'Wildlife, landscapes, and logistics — everything you need to know before your first African safari.',
        'content'      => $lorem(4),
        'image'        => 'https://picsum.photos/seed/travel4/800/500',
        'views'        => 2670,
        'published_at' => '2024-09-05 07:30:00',
        'categories'   => ['travel'],
    ],

];
