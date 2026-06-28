<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name'          => 'Wireless Noise-Cancelling Headphones',
                'description'   => 'Premium over-ear headphones with active noise cancellation and 30-hour battery life.',
                'price'         => 199.99,
                'compare_price' => 249.99,
                'stock'         => 120,
                'sku'           => 'HDPH-WNC-001',
                'is_active'     => true,
            ],
            [
                'name'          => 'Mechanical Keyboard',
                'description'   => 'Compact TKL mechanical keyboard with Cherry MX switches and RGB backlighting.',
                'price'         => 89.99,
                'compare_price' => null,
                'stock'         => 75,
                'sku'           => 'KBD-MKL-002',
                'is_active'     => true,
            ],
            [
                'name'          => 'USB-C Hub 7-in-1',
                'description'   => 'Expand your laptop ports with HDMI 4K, 3× USB-A, SD card reader, and 100W PD.',
                'price'         => 49.99,
                'compare_price' => 69.99,
                'stock'         => 200,
                'sku'           => 'HUB-UC7-003',
                'is_active'     => true,
            ],
            [
                'name'          => 'Standing Desk Mat',
                'description'   => 'Ergonomic anti-fatigue mat with massage nodules, ideal for standing desks.',
                'price'         => 39.99,
                'compare_price' => null,
                'stock'         => 0,
                'sku'           => 'MAT-SDK-004',
                'is_active'     => false,
            ],
            [
                'name'          => '4K Webcam',
                'description'   => 'Ultra HD webcam with autofocus, built-in ring light, and dual noise-reducing mics.',
                'price'         => 129.99,
                'compare_price' => 159.99,
                'stock'         => 50,
                'sku'           => 'CAM-4KW-005',
                'is_active'     => true,
            ],
        ];

        foreach ($products as $data) {
            Product::create([
                ...$data,
                'slug' => Str::slug($data['name']),
            ]);
        }
    }
}