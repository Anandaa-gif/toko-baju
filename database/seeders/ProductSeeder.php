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
            // T-Shirts
            [
                'category_id' => 1,
                'name' => 'Classic White T-Shirt',
                'description' => 'A comfortable and classic white t-shirt made from 100% cotton.',
                'price' => 150000,
                'image_url' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600&q=80',
                'is_best_seller' => true,
                'is_new_arrival' => false,
            ],
            [
                'category_id' => 1,
                'name' => 'Graphic Print Black Tee',
                'description' => 'Stylish black t-shirt with a cool graphic print for casual wear.',
                'price' => 185000,
                'image_url' => 'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=600&q=80',
                'is_best_seller' => false,
                'is_new_arrival' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Basic Grey T-Shirt',
                'description' => 'Versatile grey t-shirt, perfect for layering or everyday wear.',
                'price' => 120000,
                'image_url' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=600&q=80',
                'is_best_seller' => true,
                'is_new_arrival' => false,
            ],
            [
                'category_id' => 1,
                'name' => 'Vintage Band Tee',
                'description' => 'Vintage inspired band t-shirt with distressed detailing.',
                'price' => 210000,
                'image_url' => 'https://images.unsplash.com/photo-1562157873-818bc0726f68?w=600&q=80',
                'is_best_seller' => false,
                'is_new_arrival' => true,
            ],

            // Shirts
            [
                'category_id' => 2,
                'name' => 'Casual Oxford Shirt',
                'description' => 'A timeless oxford shirt in light blue, suitable for any occasion.',
                'price' => 250000,
                'image_url' => 'https://images.unsplash.com/photo-1596755094514-f87e32f85e2c?w=600&q=80',
                'is_best_seller' => true,
                'is_new_arrival' => false,
            ],
            [
                'category_id' => 2,
                'name' => 'Plaid Flannel Shirt',
                'description' => 'Warm and cozy plaid flannel shirt in red and black.',
                'price' => 280000,
                'image_url' => 'https://images.unsplash.com/photo-1516257984-b1b4d707412e?w=600&q=80',
                'is_best_seller' => false,
                'is_new_arrival' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Short Sleeve Linen Shirt',
                'description' => 'Breathable linen shirt for hot summer days.',
                'price' => 230000,
                'image_url' => 'https://images.unsplash.com/photo-1534426543886-f83196c78572?w=600&q=80',
                'is_best_seller' => true,
                'is_new_arrival' => false,
            ],
            [
                'category_id' => 2,
                'name' => 'Denim Button-Down',
                'description' => 'Durable denim button-down shirt for a rugged look.',
                'price' => 310000,
                'image_url' => 'https://images.unsplash.com/photo-1604644401890-0bd678c83788?w=600&q=80',
                'is_best_seller' => false,
                'is_new_arrival' => true,
            ],

            // Pants
            [
                'category_id' => 3,
                'name' => 'Slim Fit Chinos',
                'description' => 'Comfortable slim fit chinos in khaki, perfect for work or play.',
                'price' => 350000,
                'image_url' => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=600&q=80',
                'is_best_seller' => true,
                'is_new_arrival' => false,
            ],
            [
                'category_id' => 3,
                'name' => 'Classic Blue Jeans',
                'description' => 'Essential classic straight leg blue jeans.',
                'price' => 450000,
                'image_url' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=600&q=80',
                'is_best_seller' => true,
                'is_new_arrival' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Black Cargo Pants',
                'description' => 'Functional black cargo pants with multiple pockets.',
                'price' => 380000,
                'image_url' => 'https://images.unsplash.com/photo-1623345805780-8f01f714e65f?w=600&q=80',
                'is_best_seller' => false,
                'is_new_arrival' => false,
            ],
            [
                'category_id' => 3,
                'name' => 'Drawstring Joggers',
                'description' => 'Relaxed fit joggers for athletic or casual lounging.',
                'price' => 290000,
                'image_url' => 'https://images.unsplash.com/photo-1580906853203-f493cea9ff28?w=600&q=80',
                'is_best_seller' => false,
                'is_new_arrival' => true,
            ],
        ];

        foreach ($products as $product) {
            $product['slug'] = Str::slug($product['name']);
            Product::create($product);
        }
    }
}
