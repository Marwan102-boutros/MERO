<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DemoCatalogSeeder extends Seeder
{
    public function run()
    {
        // Never overwrite an existing catalogue or seed a production store.
        if (!app()->environment('local', 'testing') || DB::table('products')->exists()) return;

        DB::transaction(function () {
            $names = ['Classic Shirt', 'City Shirt', 'Summer Dress', 'Evening Dress',
                'Weekend Dress', 'Day Dress', 'Garden Dress', 'Cocktail Dress',
                'Office Shirt', 'Casual Shirt', 'Everyday Shirt', 'Tailored Shirt'];
            foreach (['Shirts', 'Dresses'] as $name) {
                DB::table('catagories')->updateOrInsert(['catagory_name' => $name], ['updated_at' => now()]);
            }
            foreach (['S', 'M', 'L'] as $size) {
                DB::table('sizes')->updateOrInsert(['type' => $size], ['updated_at' => now()]);
            }
            DB::table('colors')->updateOrInsert(['color_name' => 'Original'], ['updated_at' => now()]);
            foreach ($names as $index => $title) {
                $n = $index + 1;
                $image = "demo-$n.png";
                if (!File::copy(public_path("images/p$n.png"), public_path("product/$image"))) {
                    throw new \RuntimeException("Cannot copy $image");
                }
                $price = 19 + 3 * $n;
                $discount = $n % 3 === 0 ? 20 : 0;
                $id = DB::table('products')->insertGetId([
                    'sku' => "DEMO-$n", 'title' => $title, 'image' => $image,
                    'desc' => "$title from the MIROTECH collection. Machine wash cold.",
                    'catagory' => $n >= 3 && $n <= 8 ? 'Dresses' : 'Shirts',
                    'quan' => 15, 'price' => $price, 'discount' => $discount,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
                if ($n % 2 === 0) {
                    foreach (['S', 'M', 'L'] as $size) {
                        DB::table('pro_details')->insert([
                            'pro_id' => $id, 'size' => DB::table('sizes')->where('type', $size)->value('id'), 'color' => DB::table('colors')->where('color_name', 'Original')->value('id'),
                            'price' => $price, 'discount' => $discount, 'quantity' => 5,
                        ]);
                    }
                }
            }
        });
    }
}
