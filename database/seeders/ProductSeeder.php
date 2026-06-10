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
            // Ready Now (stok tersedia, langsung ambil)
            [
                'name' => 'Nastar Keju Premium',
                'description' => 'Nastar lembut dengan isian nanas asli dan taburan keju parut.',
                'price' => 85000,
                'stock' => 100,
                'is_ready_now' => true,
                'is_pre_order' => false,
                'pre_order_days' => 0,
            ],
            [
                'name' => 'Kastengel Gurih',
                'description' => 'Kue kering gurih dengan rasa keju edam yang kuat.',
                'price' => 90000,
                'stock' => 80,
                'is_ready_now' => true,
                'is_pre_order' => false,
                'pre_order_days' => 0,
            ],
            [
                'name' => 'Putri Salju',
                'description' => 'Kue kering lembut dengan taburan gula halus seperti salju.',
                'price' => 75000,
                'stock' => 60,
                'is_ready_now' => true,
                'is_pre_order' => false,
                'pre_order_days' => 0,
            ],
            [
                'name' => 'Roti Coklat Lumer',
                'description' => 'Roti empuk dengan isian coklat yang meleleh saat dipanaskan.',
                'price' => 18000,
                'stock' => 50,
                'is_ready_now' => true,
                'is_pre_order' => false,
                'pre_order_days' => 0,
            ],
            [
                'name' => 'Croissant Mentega',
                'description' => 'Pastry berlapis 72 layer dengan mentega pilihan.',
                'price' => 28000,
                'stock' => 30,
                'is_ready_now' => true,
                'is_pre_order' => false,
                'pre_order_days' => 0,
            ],

            // Pre-Order (butuh proses)
            [
                'name' => 'Red Velvet Cake',
                'description' => 'Cake red velvet lembut dengan cream cheese frosting. Pre-order 2 hari sebelumnya.',
                'price' => 250000,
                'stock' => 0,
                'is_ready_now' => false,
                'is_pre_order' => true,
                'pre_order_days' => 2,
            ],
            [
                'name' => 'Black Forest Cake',
                'description' => 'Cake coklat dengan lapisan cherry. Pre-order 2 hari sebelumnya.',
                'price' => 275000,
                'stock' => 0,
                'is_ready_now' => false,
                'is_pre_order' => true,
                'pre_order_days' => 2,
            ],
            [
                'name' => 'Birthday Cake Custom',
                'description' => 'Custom cake dengan desain sesuai keinginan. Pre-order 3 hari sebelumnya.',
                'price' => 350000,
                'stock' => 0,
                'is_ready_now' => false,
                'is_pre_order' => true,
                'pre_order_days' => 3,
            ],
        ];

        foreach ($products as $product) {
            Product::create([
                'name' => $product['name'],
                'slug' => Str::slug($product['name']),
                'description' => $product['description'],
                'price' => $product['price'],
                'stock' => $product['stock'],
                'image' => 'cake-placeholder.jpg',
                'is_ready_now' => $product['is_ready_now'],
                'is_pre_order' => $product['is_pre_order'],
                'pre_order_days' => $product['pre_order_days'],
                'is_active' => true,
            ]);
        }
    }
}
