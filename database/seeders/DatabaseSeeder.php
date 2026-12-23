<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Safe to run more than once. */
    public function run(): void
    {
        foreach ([
            ['Cotton T-Shirt', 'Soft everyday tee in navy.', 49900],
            ['Steel Water Bottle', 'Keeps drinks cold all day. 750 ml.', 79900],
            ['Canvas Backpack', 'Fits a 15-inch laptop.', 149900],
            ['Desk Lamp', 'Warm LED light with three brightness levels.', 119900],
            ['Notebook Set', 'Three ruled notebooks, 120 pages each.', 29900],
            ['Ceramic Mug', 'Holds 350 ml. Microwave safe.', 24900],
        ] as [$name, $description, $price]) {
            Product::firstOrCreate(['name' => $name], ['description' => $description, 'price_paise' => $price]);
        }
    }
}
