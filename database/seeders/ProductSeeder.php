<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['Barroc Intens Italian Light', 'machine', 499.00],
            ['Barroc Intens Italian', 'machine', 599.00],
            ['Barroc Intens Italian Deluxe', 'machine', 799.00],
            ['Barroc Intens Italian Deluxe Special', 'machine', 999.00],
            ['Espresso Beneficio', 'bean', 21.60],
            ['Yellow Bourbon Brasil', 'bean', 23.20],
            ['Espresso Roma', 'bean', 20.80],
            ['Red Honey Honduras', 'bean', 27.80],
        ];

        foreach ($products as [$name, $type, $price]) {
            Product::updateOrCreate(['name' => $name], ['type' => $type, 'price' => $price, 'stock' => 10]);
        }
    }
}
