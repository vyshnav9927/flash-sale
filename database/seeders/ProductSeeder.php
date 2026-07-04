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
                'name'           => 'Premium Wireless Headphones',
                'description'    => 'Over-ear noise-cancelling headphones with 30-hour battery life.',
                'price'          => 79.99,
                'original_price' => 199.99,
                'compare_price'  => 199.99,
                'stock'          => 50,
                'sku'            => 'HDPH-001',
                'image'          => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=300&fit=crop',
                'is_active'      => true,
                'expiry_at'      => now()->addHours(2)->addMinutes(34),
            ],
            [
                'name'           => 'Smart Watch Pro',
                'description'    => 'Advanced smartwatch with health tracking and GPS.',
                'price'          => 149.99,
                'original_price' => 399.99,
                'compare_price'  => 399.99,
                'stock'          => 30,
                'sku'            => 'WTCH-002',
                'image'          => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&h=300&fit=crop',
                'is_active'      => true,
                'expiry_at'      => now()->addHours(1)->addMinutes(45),
            ],
            [
                'name'           => '4K Portable Webcam',
                'description'    => 'Ultra HD webcam with autofocus and built-in ring light.',
                'price'          => 59.99,
                'original_price' => 129.99,
                'compare_price'  => 129.99,
                'stock'          => 40,
                'sku'            => 'CAM-003',
                'image'          => 'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=400&h=300&fit=crop',
                'is_active'      => true,
                'expiry_at'      => now()->addHours(3)->addMinutes(12),
            ],
            [
                'name'           => 'Mechanical Gaming Keyboard',
                'description'    => 'TKL mechanical keyboard with RGB and Cherry MX switches.',
                'price'          => 89.99,
                'original_price' => 189.99,
                'compare_price'  => 189.99,
                'stock'          => 25,
                'sku'            => 'KBD-004',
                'image'          => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=400&h=300&fit=crop',
                'is_active'      => true,
                'expiry_at'      => now()->addHours(2)->addMinutes(15),
            ],
            [
                'name'           => 'Premium Phone Stand',
                'description'    => 'Adjustable aluminum phone and tablet stand.',
                'price'          => 24.99,
                'original_price' => 49.99,
                'compare_price'  => 49.99,
                'stock'          => 80,
                'sku'            => 'STND-005',
                'image'          => 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?w=400&h=300&fit=crop',
                'is_active'      => true,
                'expiry_at'      => now()->addHours(4)->addMinutes(5),
            ],
            [
                'name'           => 'Multi-Port USB-C Hub',
                'description'    => '7-in-1 USB-C hub with 4K HDMI and 100W power delivery.',
                'price'          => 39.99,
                'original_price' => 99.99,
                'compare_price'  => 99.99,
                'stock'          => 60,
                'sku'            => 'HUB-006',
                'image'          => 'https://images.unsplash.com/photo-1625895197185-efcec01cffe0?w=400&h=300&fit=crop',
                'is_active'      => true,
                'expiry_at'      => now()->addHours(2)->addMinutes(50),
            ],
        ];

        foreach ($products as $data) {
            Product::updateOrCreate(
                ['sku' => $data['sku']],
                [...$data, 'slug' => Str::slug($data['name'])]
            );
        }
    }
}