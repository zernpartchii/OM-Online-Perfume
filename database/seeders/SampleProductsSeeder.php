<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

/**
 * Sample catalogue built from the product photos bundled in public/assets/image.
 *
 *   php artisan db:seed --class=SampleProductsSeeder   (add / refresh)
 *   php artisan shop:remove-samples                     (remove again)
 *
 * What is filled in, and why:
 *  - brand, name, concentration: as printed on the bottle/box in each photo.
 *  - size: the size printed on the box where visible, otherwise the brand's standard bottle.
 *  - notes / family: only for well-known fragrances whose published notes are well established;
 *    left empty otherwise (the storefront then hides the fragrance profile).
 *  - price, original price, stock, featured / exclusive flags: SAMPLE STORE VALUES — set your own.
 *  - never filled: longevity, sillage, ratings, reviews, authenticity claims.
 *
 * Verify every listing against the actual stock you sell before going live.
 */
class SampleProductsSeeder extends Seeder
{
    private const IMG = 'assets/image/';

    public static function products(): array
    {
        $i = self::IMG;

        return [
            /* ---------------------------------------------------------- Men */
            [
                'item' => 'Dylan Blue Pour Homme', 'brand' => 'Versace', 'gender' => 'men', 'concentration' => 'EDT', 'size_ml' => 100,
                'fragrance_family' => 'Fougère', 'scent_character' => 'Fresh, Aromatic',
                'top_notes' => 'Calabrian bergamot, Grapefruit, Fig leaves, Water notes',
                'heart_notes' => 'Violet leaves, Black pepper, Patchouli, Papyrus, Ambroxan',
                'base_notes' => 'Mineral musk, Tonka bean, Saffron, Incense',
                'description' => 'An aromatic fougère from Versace that pairs bright bergamot and fig leaves with a mineral, musky base.',
                'price' => 5450, 'qty' => 18, 'is_featured' => true,
                'image' => $i . 'products/Men/2-1.png', 'gallery' => [],
            ],
            [
                'item' => 'Acqua di Giò Absolu', 'brand' => 'Giorgio Armani', 'gender' => 'men', 'concentration' => 'EDP', 'size_ml' => 75,
                'fragrance_family' => 'Aquatic', 'scent_character' => 'Fresh, Woody',
                'top_notes' => 'Bergamot, Water notes, Pear',
                'heart_notes' => 'Lavender, Rosemary, Clary sage',
                'base_notes' => 'Patchouli, Labdanum, Woody notes',
                'description' => 'A deeper, woodier interpretation of the Acqua di Giò signature, with aromatic herbs over patchouli and labdanum.',
                'price' => 6950, 'qty' => 9, 'is_exclusive' => true,
                'image' => $i . 'products/Men/3-1.png', 'gallery' => [$i . 'products/Men/3-2.png'],
            ],
            [
                'item' => 'Invictus', 'brand' => 'Paco Rabanne', 'gender' => 'men', 'concentration' => 'EDT', 'size_ml' => 100,
                'fragrance_family' => 'Woody', 'scent_character' => 'Fresh, Woody',
                'top_notes' => 'Grapefruit, Sea notes',
                'heart_notes' => 'Bay leaf, Jasmine',
                'base_notes' => 'Guaiac wood, Oakmoss, Patchouli, Ambergris',
                'description' => 'A fresh woody fragrance in the trophy-shaped bottle: zesty grapefruit and sea notes over guaiac wood and ambergris.',
                'price' => 4950, 'qty' => 22, 'is_featured' => true,
                'image' => $i . 'products/Men/5-1.png', 'gallery' => [$i . 'products/Men/5-2.png'],
            ],
            [
                'item' => 'Bad Boy', 'brand' => 'Carolina Herrera', 'gender' => 'men', 'concentration' => 'EDT', 'size_ml' => 100,
                'fragrance_family' => 'Oriental', 'scent_character' => 'Spicy, Warm',
                'top_notes' => 'White pepper, Black pepper, Bergamot',
                'heart_notes' => 'Cedar, Sage',
                'base_notes' => 'Tonka bean, Cocoa, Amberwood',
                'description' => 'Peppery spice and cedar settling into tonka bean and cocoa, in the lightning-bolt bottle.',
                'price' => 5250, 'qty' => 14,
                'image' => $i . 'products/Men/6-1.png', 'gallery' => [$i . 'products/Men/6-2.png'],
            ],
            [
                'item' => 'Polo Blue', 'brand' => 'Ralph Lauren', 'gender' => 'men', 'concentration' => 'EDT', 'size_ml' => 125,
                'fragrance_family' => 'Aquatic', 'scent_character' => 'Fresh, Clean',
                'top_notes' => 'Cucumber, Melon, Mandarin orange',
                'heart_notes' => 'Basil, Sage, Geranium',
                'base_notes' => 'Suede, Musk, Woody notes',
                'description' => 'A crisp aquatic scent with cool cucumber and melon over herbal basil and soft suede.',
                'price' => 4290, 'original_price' => 4990, 'qty' => 12,
                'image' => $i . 'Deals/D2-1.png', 'gallery' => [$i . 'Deals/D2-2.png'],
            ],
            [
                'item' => 'Man in Black', 'brand' => 'Bvlgari', 'gender' => 'men', 'concentration' => 'EDP', 'size_ml' => 100,
                'fragrance_family' => 'Oriental', 'scent_character' => 'Warm, Spicy',
                'top_notes' => 'Rum, Spices',
                'heart_notes' => 'Tuberose, Iris, Leather',
                'base_notes' => 'Benzoin, Tonka bean, Guaiac wood',
                'description' => 'Rum and spices open onto a leathery floral heart, finishing on benzoin, tonka and guaiac wood.',
                'price' => 5590, 'original_price' => 6290, 'qty' => 7, 'is_exclusive' => true,
                'image' => $i . 'Deals/D3-1.png', 'gallery' => [$i . 'Deals/D3-2.png'],
            ],
            [
                'item' => 'Boss Bottled Infinite', 'brand' => 'Hugo Boss', 'gender' => 'men', 'concentration' => 'EDP', 'size_ml' => 100,
                'description' => 'Boss Bottled Infinite Eau de Parfum for men, 100 ml.',
                'price' => 4690, 'original_price' => 5290, 'qty' => 10,
                'image' => $i . 'Deals/D1-1.png', 'gallery' => [$i . 'Deals/D1-2.png'],
            ],
            [
                'item' => 'Icon Elite', 'brand' => 'Dunhill', 'gender' => 'men', 'concentration' => 'EDP', 'size_ml' => 100,
                'description' => 'Dunhill London Icon Elite Eau de Parfum for men, 100 ml.',
                'price' => 4890, 'qty' => 4,
                'image' => $i . 'products/Men/4-1.png', 'gallery' => [$i . 'products/Men/4-2.png'],
            ],
            [
                'item' => 'Classic Black', 'brand' => 'Jaguar', 'gender' => 'men', 'concentration' => 'EDT', 'size_ml' => 100,
                'description' => 'Jaguar Classic Black Eau de Toilette for men, 100 ml.',
                'price' => 1890, 'qty' => 25,
                'image' => $i . 'products/Men/1-1.png', 'gallery' => [$i . 'products/Men/1-2.png'],
            ],
            [
                'item' => 'For Him Bleu Noir', 'brand' => 'Narciso Rodriguez', 'gender' => 'men', 'concentration' => 'EDT', 'size_ml' => 100,
                'description' => 'Narciso Rodriguez For Him Bleu Noir Eau de Toilette, 100 ml.',
                'price' => 4590, 'qty' => 0,
                'image' => $i . 'onsale/D6-1.png', 'gallery' => [],
            ],

            /* -------------------------------------------------------- Women */
            [
                'item' => 'Good Girl', 'brand' => 'Carolina Herrera', 'gender' => 'women', 'concentration' => 'EDP', 'size_ml' => 80,
                'fragrance_family' => 'Oriental', 'scent_character' => 'Sweet, Warm',
                'top_notes' => 'Almond, Coffee',
                'heart_notes' => 'Tuberose, Jasmine sambac',
                'base_notes' => 'Tonka bean, Cocoa',
                'description' => 'Almond and coffee meet tuberose and jasmine, resting on tonka bean and cocoa — in the stiletto bottle.',
                'price' => 6290, 'qty' => 16, 'is_featured' => true,
                'image' => $i . 'products/Women/5-1.png', 'gallery' => [$i . 'products/Women/5-2.png'],
            ],
            [
                'item' => 'Scandal', 'brand' => 'Jean Paul Gaultier', 'gender' => 'women', 'concentration' => 'EDP', 'size_ml' => 80,
                'fragrance_family' => 'Floral', 'scent_character' => 'Sweet, Honeyed',
                'top_notes' => 'Blood orange, Mandarin',
                'heart_notes' => 'Honey, Gardenia, Orange blossom, Jasmine',
                'base_notes' => 'Beeswax, Caramel, Patchouli, Licorice',
                'description' => 'A honeyed floral with blood orange and gardenia, warmed by beeswax, caramel and patchouli.',
                'price' => 5790, 'qty' => 11, 'is_featured' => true,
                'image' => $i . 'products/Women/6-1.png', 'gallery' => [$i . 'products/Women/6-2.png'],
            ],
            [
                'item' => 'Dylan Blue Pour Femme', 'brand' => 'Versace', 'gender' => 'women', 'concentration' => 'EDP', 'size_ml' => 100,
                'fragrance_family' => 'Floral', 'scent_character' => 'Fruity, Floral',
                'top_notes' => 'Blackcurrant, Granny Smith apple, Clover, Forget-me-not',
                'heart_notes' => 'Rose hip, Peach, Jasmine',
                'base_notes' => 'Musk, Patchouli, Styrax, White woods',
                'description' => 'Crisp apple and blackcurrant over peach and jasmine, with a soft musky, woody trail.',
                'price' => 5490, 'qty' => 13,
                'image' => $i . 'products/Women/4-1.png', 'gallery' => [$i . 'products/Women/4-2.png'],
            ],
            [
                'item' => 'Eros Pour Femme', 'brand' => 'Versace', 'gender' => 'women', 'concentration' => 'EDP', 'size_ml' => 100,
                'fragrance_family' => 'Floral', 'scent_character' => 'Floral, Woody',
                'top_notes' => 'Sicilian lemon, Calabrian bergamot, Pomegranate',
                'heart_notes' => 'Lemon blossom, Jasmine sambac, Peony',
                'base_notes' => 'Ambroxan, Musk, Sandalwood',
                'description' => 'Sparkling citrus and pomegranate lead into jasmine and peony, drying down to sandalwood and musk.',
                'price' => 5390, 'qty' => 8,
                'image' => $i . 'new-product/N3.png', 'gallery' => [],
            ],
            [
                'item' => 'Aura', 'brand' => 'Mugler', 'gender' => 'women', 'concentration' => 'EDP', 'size_ml' => 90,
                'fragrance_family' => 'Oriental', 'scent_character' => 'Green, Sweet',
                'top_notes' => 'Rhubarb leaf',
                'heart_notes' => 'Orange blossom, Tiger liana',
                'base_notes' => 'Bourbon vanilla, Wolfwood',
                'description' => 'A green, sensual composition of rhubarb leaf and orange blossom over vanilla, in the emerald heart bottle.',
                'price' => 6490, 'qty' => 6, 'is_exclusive' => true,
                'image' => $i . 'best-product/B4-1.png', 'gallery' => [$i . 'best-product/B4-2.png'],
            ],
            [
                'item' => 'Dolce', 'brand' => 'Dolce & Gabbana', 'gender' => 'women', 'concentration' => 'EDP', 'size_ml' => 75,
                'fragrance_family' => 'Floral', 'scent_character' => 'Fresh, Floral',
                'top_notes' => 'Neroli, Papaya flower',
                'heart_notes' => 'Water lily, Amaryllis, Narcissus',
                'base_notes' => 'Cashmeran, Musk',
                'description' => 'A delicate white floral with neroli, papaya flower and water lily on a soft musky base.',
                'price' => 4990, 'qty' => 15,
                'image' => $i . 'best-product/B6-1.png', 'gallery' => [$i . 'best-product/B6-2.png'],
            ],
            [
                'item' => 'Signorina', 'brand' => 'Salvatore Ferragamo', 'gender' => 'women', 'concentration' => 'EDP', 'size_ml' => 100,
                'fragrance_family' => 'Floral', 'scent_character' => 'Sweet, Floral',
                'top_notes' => 'Redcurrant, Pink pepper',
                'heart_notes' => 'Jasmine, Peony, Rose',
                'base_notes' => 'Panna cotta, Patchouli, Musk',
                'description' => 'Redcurrant and pink pepper over a bouquet of jasmine, peony and rose, finished with creamy panna cotta.',
                'price' => 3990, 'qty' => 19,
                'image' => $i . 'new-product/N5-1.png', 'gallery' => [$i . 'new-product/N5-2.png'],
            ],
            [
                'item' => 'Olympéa', 'brand' => 'Paco Rabanne', 'gender' => 'women', 'concentration' => 'EDP', 'size_ml' => 80,
                'fragrance_family' => 'Oriental', 'scent_character' => 'Salty, Sweet',
                'top_notes' => 'Green mandarin, Water jasmine, Ginger flower',
                'heart_notes' => 'Vanilla, Salt',
                'base_notes' => 'Cashmere wood, Ambergris, Sandalwood',
                'description' => 'A salted vanilla oriental with green mandarin and jasmine, warmed by cashmere wood and sandalwood.',
                'price' => 4890, 'original_price' => 5790, 'qty' => 10,
                'image' => $i . 'onsale/D2-1.png', 'gallery' => [$i . 'onsale/D2-2.png'],
            ],
            [
                'item' => 'Lady Million', 'brand' => 'Paco Rabanne', 'gender' => 'women', 'concentration' => 'EDP', 'size_ml' => 80,
                'fragrance_family' => 'Floral', 'scent_character' => 'Sweet, Floral',
                'top_notes' => 'Neroli, Raspberry, Lemon',
                'heart_notes' => 'Orange blossom, Jasmine, Gardenia',
                'base_notes' => 'Honey, Patchouli, Amber',
                'description' => 'Raspberry and neroli brighten a white-flower heart that settles into honey, patchouli and amber.',
                'price' => 4790, 'original_price' => 5590, 'qty' => 3,
                'image' => $i . 'onsale/D4-1.png', 'gallery' => [$i . 'onsale/D4-2.png'],
            ],
            [
                'item' => 'The Only One', 'brand' => 'Dolce & Gabbana', 'gender' => 'women', 'concentration' => 'EDP', 'size_ml' => 100,
                'description' => 'Dolce & Gabbana The Only One Eau de Parfum, 100 ml.',
                'price' => 5890, 'qty' => 9,
                'image' => $i . 'products/Women/1-1.png', 'gallery' => [$i . 'products/Women/1-2.png'],
            ],
            [
                'item' => 'Splendida Jasmin Noir', 'brand' => 'Bvlgari', 'gender' => 'women', 'concentration' => 'EDP', 'size_ml' => 100,
                'fragrance_family' => 'Floral',
                'description' => 'Bvlgari Splendida Jasmin Noir Eau de Parfum, 100 ml.',
                'price' => 6190, 'qty' => 5,
                'image' => $i . 'products/Women/3-1.png', 'gallery' => [$i . 'products/Women/3-2.png'],
            ],
            [
                'item' => 'Sexy Amber', 'brand' => 'Michael Kors', 'gender' => 'women', 'concentration' => 'EDP', 'size_ml' => 100,
                'description' => 'Michael Kors Sexy Amber Eau de Parfum, 100 ml.',
                'price' => 3790, 'qty' => 12,
                'image' => $i . 'products/Women/2-1.png', 'gallery' => [$i . 'products/Women/2-2.png'],
            ],
            [
                'item' => 'Classique', 'brand' => 'Jean Paul Gaultier', 'gender' => 'women', 'concentration' => 'EDT', 'size_ml' => 100,
                'description' => 'Jean Paul Gaultier Classique Eau de Toilette in the iconic bust bottle, 100 ml.',
                'price' => 4590, 'qty' => 8,
                'image' => $i . 'best-product/B2-1.png', 'gallery' => [$i . 'best-product/B2-2.png'],
            ],
            [
                'item' => '212 VIP', 'brand' => 'Carolina Herrera', 'gender' => 'women', 'concentration' => 'EDP', 'size_ml' => 80,
                'description' => 'Carolina Herrera 212 VIP Eau de Parfum for women, 80 ml.',
                'price' => 4990, 'qty' => 14,
                'image' => $i . 'best-product/B3-1.png', 'gallery' => [$i . 'best-product/B3-2.png'],
            ],
            [
                'item' => 'Fever', 'brand' => 'Jimmy Choo', 'gender' => 'women', 'concentration' => 'EDP', 'size_ml' => 100,
                'description' => 'Jimmy Choo Fever Eau de Parfum, 100 ml.',
                'price' => 3890, 'qty' => 11,
                'image' => $i . 'best-product/B5-1.png', 'gallery' => [$i . 'best-product/B5-2.png'],
            ],
            [
                'item' => 'Wish', 'brand' => 'Chopard', 'gender' => 'women', 'concentration' => 'EDP', 'size_ml' => 75,
                'description' => 'Chopard Wish Eau de Parfum in the faceted blue bottle, 75 ml.',
                'price' => 2990, 'original_price' => 3590, 'qty' => 6,
                'image' => $i . 'onsale/D9-1.png', 'gallery' => [$i . 'onsale/D9-2.png'],
            ],
            [
                'item' => 'Lady Emblem', 'brand' => 'Montblanc', 'gender' => 'women', 'concentration' => 'EDP', 'size_ml' => 75,
                'description' => 'Montblanc Lady Emblem Eau de Parfum, 75 ml.',
                'price' => 3490, 'original_price' => 3990, 'qty' => 7,
                'image' => $i . 'onsale/D10-1.png', 'gallery' => [$i . 'onsale/D10-2.png'],
            ],

            /* ------------------------------------------------------- Unisex */
            [
                'item' => 'Oudesire', 'brand' => 'Ajmal', 'gender' => 'unisex', 'concentration' => 'EDP', 'size_ml' => 100,
                'description' => 'Ajmal Oudesire Eau de Parfum, 100 ml.',
                'price' => 7490, 'qty' => 5, 'is_exclusive' => true,
                'image' => $i . 'products/Unisex/1-1.png', 'gallery' => [$i . 'products/Unisex/1-2.png'],
            ],
            [
                'item' => 'Maahir', 'brand' => 'Lattafa', 'gender' => 'unisex', 'concentration' => 'EDP', 'size_ml' => 100,
                'description' => 'Lattafa Maahir Eau de Parfum, 100 ml.',
                'price' => 1990, 'qty' => 20,
                'image' => $i . 'products/Unisex/6-1.png', 'gallery' => [$i . 'products/Unisex/6-2.png'],
            ],
            [
                'item' => 'Black Musk', 'brand' => 'The Body Shop', 'gender' => 'unisex', 'concentration' => 'EDT', 'size_ml' => 60,
                'fragrance_family' => 'Musky',
                'description' => 'The Body Shop Black Musk Eau de Toilette, 60 ml.',
                'price' => 1690, 'qty' => 24,
                'image' => $i . 'products/Unisex/5-1.png', 'gallery' => [$i . 'products/Unisex/5-2.png'],
            ],
            [
                'item' => 'CK One Summer', 'brand' => 'Calvin Klein', 'gender' => 'unisex', 'concentration' => 'EDT', 'size_ml' => 100,
                'fragrance_family' => 'Fresh',
                'description' => 'Calvin Klein CK One Summer Eau de Toilette, 100 ml.',
                'price' => 2490, 'qty' => 17,
                'image' => $i . 'products/Unisex/4-1.png', 'gallery' => [$i . 'products/Unisex/4-2.png'],
            ],
            [
                'item' => 'Lavande', 'brand' => "L'Occitane", 'gender' => 'unisex', 'concentration' => 'EDC', 'size_ml' => 300,
                'fragrance_family' => 'Aromatic', 'heart_notes' => 'Lavender',
                'description' => "L'Occitane Lavande Eau de Cologne made with lavender from Haute-Provence, 300 ml.",
                'price' => 2890, 'qty' => 9,
                'image' => $i . 'products/Unisex/2-1.png', 'gallery' => [$i . 'products/Unisex/2-2.png'],
            ],
        ];
    }

    public function run(): void
    {
        $products = self::products();
        $count = count($products);

        foreach ($products as $index => $data) {
            $data += ['original_price' => null, 'is_featured' => false, 'is_exclusive' => false];
            $data['gallery'] = $data['gallery'] ?: null;

            $item = Item::updateOrCreate(
                ['item' => $data['item'], 'brand' => $data['brand']],
                $data
            );

            // Stagger "added" dates so New Arrivals has a meaningful order.
            $item->timestamps = false;
            $item->forceFill(['created_at' => now()->subDays(($count - $index) * 2), 'updated_at' => now()])->save();
        }

        $this->command?->info("Seeded {$count} sample products. Remove them with: php artisan shop:remove-samples");
    }
}
