<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    private const PHOTO = 'https://images.unsplash.com/photo-%s?auto=format&fit=crop&w=800&q=75';

    /** Safe to run more than once. */
    public function run(): void
    {
        foreach ([
            ['Cotton T-Shirt', 'Soft everyday tee in navy.', 49900, '1521572163474-6864f9cf17ab'],
            ['Steel Water Bottle', 'Keeps drinks cold all day. 750 ml.', 79900, '1602143407151-7111542de6e8'],
            ['Canvas Backpack', 'Fits a 15-inch laptop.', 149900, '1553062407-98eeb64c6a62'],
            ['Desk Lamp', 'Warm LED light with three brightness levels.', 119900, '1507473885765-e6ed057f782c'],
            ['Notebook Set', 'Three ruled notebooks, 120 pages each.', 29900, '1531346878377-a5be20888e57'],
            ['Ceramic Mug', 'Holds 350 ml. Microwave safe.', 24900, '1514228742587-6b1558fcca3d'],
        ] as [$name, $description, $price, $photo]) {
            $product = Product::firstOrCreate(['name' => $name], ['description' => $description, 'price_paise' => $price]);
            if ($product->image_url === null) {
                $product->update(['image_url' => sprintf(self::PHOTO, $photo)]);
            }
        }
    }
}
