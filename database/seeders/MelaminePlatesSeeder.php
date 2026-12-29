<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Attribute;
use App\Models\Product;
use Illuminate\Database\Seeder;

class MelaminePlatesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create Size attribute if it doesn't exist
        Attribute::firstOrCreate(['name' => 'Size']);

        // --- Categories ---
        $melaminePlatesParent = Category::firstOrCreate([
            'name' => 'Melamine Plates',
            'slug' => 'melamine-plates',
            'position' => 0,
        ]);

        $printedDinnerPlates = Category::firstOrCreate([
            'name' => 'Printed Dinner Plates',
            'slug' => 'printed-dinner-plates',
            'position' => 1,
            'parent_id' => $melaminePlatesParent->id,
        ]);

        $kidsPartyPlates = Category::firstOrCreate([
            'name' => 'Kids & Party Plates',
            'slug' => 'kids-party-plates',
            'position' => 2,
            'parent_id' => $melaminePlatesParent->id,
        ]);

        $floralDesignerSets = Category::firstOrCreate([
            'name' => 'Floral & Designer Sets',
            'slug' => 'floral-designer-sets',
            'position' => 3,
            'parent_id' => $melaminePlatesParent->id,
        ]);

        $ecoEventTablewareParent = Category::firstOrCreate([
            'name' => 'Eco & Event Tableware',
            'slug' => 'eco-event-tableware',
            'position' => 4,
        ]);

        $disposablePrintedPlates = Category::firstOrCreate([
            'name' => 'Disposable Printed Plates',
            'slug' => 'disposable-printed-plates',
            'position' => 5,
            'parent_id' => $ecoEventTablewareParent->id,
        ]);

        $weddingBirthdayCombos = Category::firstOrCreate([
            'name' => 'Wedding & Birthday Combos',
            'slug' => 'wedding-birthday-combos',
            'position' => 6,
            'parent_id' => $ecoEventTablewareParent->id,
        ]);

        // --- Brands ---
        $rsiGreenProducts = Brand::firstOrCreate([
            'name' => 'RSI Green Products',
            'slug' => 'rsi-green-products',
        ]);

        $eshopperHome = Brand::firstOrCreate([
            'name' => 'eShoper Home',
            'slug' => 'eshoper-home',
        ]);

        // --- Products ---
        $productsData = [
            [
                'name' => 'Vibrant Red & Blue Floral Melamine Plate',
                'slug' => 'vibrant-red-blue-floral-melamine-plate',
                'category_id' => $floralDesignerSets->id,
                'brand_id' => $rsiGreenProducts->id,
                'description' => 'A vibrant melamine plate featuring a red and blue floral design. Food-safe, break-resistant melamine with glossy print durability. Perfect for daily dining and special occasions.',
                'unit_price' => 150.00,
                'purchase_price' => 100.00,
                'status' => 1,
                'request_status' => 0,
                'slug' => 'vibrant-red-blue-floral-melamine-plate',
                'images' => 'vibrant-red-blue-floral-melamine-plate.png',
                'thumbnails' => 'vibrant-red-blue-floral-melamine-plate-thumb.png',
                'variation_json' => '[{"type":"size","price":120.00,"qty":100},{"type":"size","price":130.00,"qty":100},{"type":"size","price":150.00,"qty":100},{"type":"size","price":180.00,"qty":100}]',
            ],
            [
                'name' => 'Fresh Green Leaf Wreath Melamine Plate',
                'slug' => 'fresh-green-leaf-wreath-melamine-plate',
                'category_id' => $floralDesignerSets->id,
                'brand_id' => $eshopperHome->id,
                'description' => 'A fresh green leaf wreath design on a melamine plate. Food-safe, break-resistant material with durable glossy finish. Ideal for everyday use and gatherings.',
                'unit_price' => 130.00,
                'purchase_price' => 90.00,
                'status' => 1,
                'request_status' => 0,
                'slug' => 'fresh-green-leaf-wreath-melamine-plate',
                'images' => 'fresh-green-leaf-wreath-melamine-plate.png',
                'thumbnails' => 'fresh-green-leaf-wreath-melamine-plate-thumb.png',
                'variation_json' => '[{"type":"size","price":110.00,"qty":100},{"type":"size","price":120.00,"qty":100},{"type":"size","price":140.00,"qty":100},{"type":"size","price":160.00,"qty":100}]',
            ],
            [
                'name' => 'Good Food Good Mood Botanical Plate',
                'slug' => 'good-food-good-mood-botanical-plate',
                'category_id' => $floralDesignerSets->id,
                'brand_id' => $rsiGreenProducts->id,
                'description' => 'Botanical-themed melamine plate with detailed leaf patterns. Food-safe, durable, and visually appealing for both casual and formal meals.',
                'unit_price' => 140.00,
                'purchase_price' => 110.00,
                'status' => 1,
                'request_status' => 0,
                'slug' => 'good-food-good-mood-botanical-plate',
                'images' => 'good-food-good-mood-botanical-plate.png',
                'thumbnails' => 'good-food-good-mood-botanical-plate-thumb.png',
                'variation_json' => '[{"type":"size","price":130.00,"qty":100},{"type":"size","price":140.00,"qty":100},{"type":"size","price":160.00,"qty":100},{"type":"size","price":190.00,"qty":100}]',
            ],
            [
                'name' => 'Royal Blue Classic Floral Dinner Plate',
                'slug' => 'royal-blue-classic-floral-dinner-plate',
                'category_id' => $floralDesignerSets->id,
                'brand_id' => $eshopperHome->id,
                'description' => 'Classic royal blue floral design on a premium melamine plate. Break-resistant and glossy finish for long-lasting beauty.',
                'unit_price' => 160.00,
                'purchase_price' => 120.00,
                'status' => 1,
                'request_status' => 0,
                'slug' => 'royal-blue-classic-floral-dinner-plate',
                'images' => 'royal-blue-classic-floral-dinner-plate.png',
                'thumbnails' => 'royal-blue-classic-floral-dinner-plate-thumb.png',
                'variation_json' => '[{"type":"size","price":140.00,"qty":100},{"type":"size","price":150.00,"qty":100},{"type":"size","price":170.00,"qty":100},{"type":"size","price":200.00,"qty":100}]',
            ],
            [
                'name' => 'Citrus & Teal Leaf Rim Designer Plate',
                'slug' => 'citrus-teal-leaf-rim-designer-plate',
                'category_id' => $floralDesignerSets->id,
                'brand_id' => $rsiGreenProducts->id,
                'description' => 'Citrus and teal leaf rim design on a melamine plate. Food-safe, break-resistant with vibrant color retention.',
                'unit_price' => 170.00,
                'purchase_price' => 130.00,
                'status' => 1,
                'request_status' => 0,
                'slug' => 'citrus-teal-leaf-rim-designer-plate',
                'images' => 'citrus-teal-leaf-rim-designer-plate.png',
                'thumbnails' => 'citrus-teal-leaf-rim-designer-plate-thumb.png',
                'variation_json' => '[{"type":"size","price":150.00,"qty":100},{"type":"size","price":160.00,"qty":100},{"type":"size","price":180.00,"qty":100},{"type":"size","price":210.00,"qty":100}]',
            ],
            [
                'name' => 'White & Gold Marble Melamine Plate',
                'slug' => 'white-gold-marble-melamine-plate',
                'category_id' => $floralDesignerSets->id,
                'brand_id' => $eshopperHome->id,
                'description' => 'Elegant white and gold marble pattern on a melamine plate. Sophisticated look for formal dining and special events.',
                'unit_price' => 190.00,
                'purchase_price' => 150.00,
                'status' => 1,
                'request_status' => 0,
                'slug' => 'white-gold-marble-melamine-plate',
                'images' => 'white-gold-marble-melamine-plate.png',
                'thumbnails' => 'white-gold-marble-melamine-plate-thumb.png',
                'variation_json' => '[{"type":"size","price":160.00,"qty":100},{"type":"size","price":170.00,"qty":100},{"type":"size","price":190.00,"qty":100},{"type":"size","price":220.00,"qty":100}]',
            ],
            [
                'name' => 'Rainbow Confetti Kids Party Plate (Yummy!)',
                'slug' => 'rainbow-confetti-kids-party-plate-yummy',
                'category_id' => $kidsPartyPlates->id,
                'brand_id' => $eshopperHome->id,
                'description' => 'Fun rainbow confetti design perfect for kids parties. Bright colors, food-safe melamine, and durable for active play.',
                'unit_price' => 110.00,
                'purchase_price' => 80.00,
                'status' => 1,
                'request_status' => 0,
                'slug' => 'rainbow-confetti-kids-party-plate-yummy',
                'images' => 'rainbow-confetti-kids-party-plate-yummy.png',
                'thumbnails' => 'rainbow-confetti-kids-party-plate-yummy-thumb.png',
                'variation_json' => '[{"type":"size","price":100.00,"qty":150},{"type":"size","price":110.00,"qty":150},{"type":"size","price":130.00,"qty":150},{"type":"size","price":150.00,"qty":150}]',
            ],
            [
                'name' => 'Natural Wood-Grain Leaf Border Plate',
                'slug' => 'natural-wood-grain-leaf-border-plate',
                'category_id' => $floralDesignerSets->id,
                'brand_id' => $rsiGreenProducts->id,
                'description' => 'Natural wood-grain texture with leaf border design. Eco-friendly look with durable melamine construction.',
                'unit_price' => 150.00,
                'purchase_price' => 110.00,
                'status' => 1,
                'request_status' => 0,
                'slug' => 'natural-wood-grain-leaf-border-plate',
                'images' => 'natural-wood-grain-leaf-border-plate.png',
                'thumbnails' => 'natural-wood-grain-leaf-border-plate-thumb.png',
                'variation_json' => '[{"type":"size","price":140.00,"qty":100},{"type":"size","price":150.00,"qty":100},{"type":"size","price":170.00,"qty":100},{"type":"size","price":190.00,"qty":100}]',
            ],
            [
                'name' => 'Red Gingham Picnic Melamine Plate',
                'slug' => 'red-gingham-picnic-melamine-plate',
                'category_id' => $kidsPartyPlates->id,
                'brand_id' => $eshopperHome->id,
                'description' => 'Classic red gingham pattern perfect for picnics and outdoor gatherings. Durable and vibrant for casual meals.',
                'unit_price' => 120.00,
                'purchase_price' => 90.00,
                'status' => 1,
                'request_status' => 0,
                'slug' => 'red-gingham-picnic-melamine-plate',
                'images' => 'red-gingham-picnic-melamine-plate.png',
                'thumbnails' => 'red-gingham-picnic-melamine-plate-thumb.png',
                'variation_json' => '[{"type":"size","price":110.00,"qty":100},{"type":"size","price":130.00,"qty":100},{"type":"size","price":140.00,"qty":100},{"type":"size","price":160.00,"qty":100}]',
            ],
            [
                'name' => 'Pink Blossom Floral Melamine Plate',
                'slug' => 'pink-blossom-floral-melamine-plate',
                'category_id' => $floralDesignerSets->id,
                'brand_id' => $eshopperHome->id,
                'description' => 'Delicate pink blossom design with soft colors. Food-safe and break-resistant for everyday use.',
                'unit_price' => 130.00,
                'purchase_price' => 100.00,
                'status' => 1,
                'request_status' => 0,
                'slug' => 'pink-blossom-floral-melamine-plate',
                'images' => 'pink-blossom-floral-melamine-plate.png',
                'thumbnails' => 'pink-blossom-floral-melamine-plate-thumb.png',
                'variation_json' => '[{"type":"size","price":120.00,"qty":100},{"type":"size","price":130.00,"qty":100},{"type":"size","price":150.00,"qty":100},{"type":"size","price":160.00,"qty":100}]',
            ],
            [
                'name' => 'Event Combo Pack (Assorted Floral & Leaf Designs)',
                'slug' => 'event-combo-pack-assorted-floral-leaf-designs',
                'category_id' => $ecoEventTablewareParent->id,
                'brand_id' => $rsiGreenProducts->id,
                'description' => 'Assorted pack featuring 3 melamine plates with floral and leaf designs. Perfect for events and gatherings.',
                'unit_price' => 350.00,
                'purchase_price' => 250.00,
                'status' => 1,
                'request_status' => 0,
                'slug' => 'event-combo-pack-assorted-floral-leaf-designs',
                'images' => 'event-combo-pack-assorted-floral-leaf-designs.png',
                'thumbnails' => 'event-combo-pack-assorted-floral-leaf-designs-thumb.png',
                'variation_json' => '[{"type":"combo","price":350.00,"qty":50},{"type":"combo","price":360.00,"qty":50},{"type":"combo","price":370.00,"qty":50},{"type":"combo","price":380.00,"qty":50}]',
            ],
        ];

        foreach ($productsData as $product) {
            Product::updateOrCreate(
                ['slug' => $product['slug']],
                [
                    'name' => $product['name'],
                    'category_id' => $product['category_id'],
                    'brand_id' => $product['brand_id'],
                    'description' => $product['description'],
                    'unit_price' => $product['unit_price'],
                    'purchase_price' => $product['purchase_price'],
                    'status' => $product['status'],
                    'request_status' => $product['request_status'],
                    'images' => $product['images'],
                    'thumbnail' => $product['thumbnails'],
                    'variation' => $product['variation_json'],
                ]
            );
        }

        // --- Banners (optional) ---
        $banner1 = \App\Models\Banner::firstOrCreate([
            'photo' => 'banner-melamine-plates-hero.jpg',
            'banner_type' => 'hero',
            'theme' => 'default',
            'published' => 1,
            'resource_id' => $floralDesignerSets->id,
            'priority' => 1,
        ]);

        $banner2 = \App\Models\Banner::firstOrCreate([
            'photo' => 'banner-eco-event-tableware.jpg',
            'banner_type' => 'category',
            'theme' => 'default',
            'published' => 1,
            'resource_id' => $ecoEventTablewareParent->id,
            'priority' => 2,
        ]);
    }
}