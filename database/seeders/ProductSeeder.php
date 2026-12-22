<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create(['title' => 'はじめてのレコード', 'artist' => 'アーティストA', 'price' => 2800, 'stock' => 3]);
        Product::create(['title' => '夜のレコード', 'artist' => 'アーティストB', 'price' => 3500, 'stock' => 1]);
        Product::create(['title' => '朝のレコード', 'artist' => 'アーティストC', 'price' => 1980, 'stock' => 5]);
        Product::create(['title' => '追加のレコード', 'artist' => 'アーティストD', 'price' => 2026]);
    }
}