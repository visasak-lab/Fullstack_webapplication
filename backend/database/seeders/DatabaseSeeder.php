<?php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@shop.com',
            'password' => bcrypt('password'),
            'role'     => 'admin',
        ]);

        // Demo customer
        User::create([
            'name'     => 'John Customer',
            'email'    => 'customer@shop.com',
            'password' => bcrypt('password'),
            'role'     => 'customer',
        ]);

        // Categories & products
        $data = [
            [
                'category' => 'Electronics',
                'products' => [
                    ['name' => 'Wireless Headphones',      'price' => 79.99,  'stock' => 50,  'desc' => 'Premium sound quality with noise cancellation.', 'img' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&q=80'],
                    ['name' => 'Smart Watch Pro',          'price' => 199.99, 'stock' => 30,  'desc' => 'Track fitness, notifications and more.', 'img' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&q=80'],
                    ['name' => 'Bluetooth Speaker',        'price' => 49.99,  'stock' => 80,  'desc' => 'Portable 360° surround sound speaker.', 'img' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=600&q=80'],
                    ['name' => 'Laptop Stand Aluminium',   'price' => 34.99,  'stock' => 100, 'desc' => 'Ergonomic adjustable laptop stand.', 'img' => 'https://images.unsplash.com/photo-1593642632559-0c6d3fc62b89?w=600&q=80'],
                ],
            ],
            [
                'category' => 'Clothing',
                'products' => [
                    ['name' => 'Classic White T-Shirt',    'price' => 19.99,  'stock' => 200, 'desc' => 'Soft premium cotton, timeless fit.', 'img' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600&q=80'],
                    ['name' => 'Slim Fit Jeans',           'price' => 59.99,  'stock' => 120, 'desc' => 'Modern slim fit denim jeans.', 'img' => 'https://images.unsplash.com/photo-1542272454315-4c01d7abdf4a?w=600&q=80'],
                    ['name' => 'Running Sneakers',         'price' => 89.99,  'stock' => 75,  'desc' => 'Lightweight performance running shoes.', 'img' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&q=80'],
                    ['name' => 'Hooded Sweatshirt',        'price' => 44.99,  'stock' => 90,  'desc' => 'Cozy fleece-lined hoodie.', 'img' => 'https://images.unsplash.com/photo-1556821840-3a63f15732ce?w=600&q=80'],
                ],
            ],
            [
                'category' => 'Home & Living',
                'products' => [
                    ['name' => 'Ceramic Coffee Mug Set',   'price' => 24.99,  'stock' => 150, 'desc' => 'Set of 4 handcrafted ceramic mugs.', 'img' => 'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?w=600&q=80'],
                    ['name' => 'Scented Candle Collection','price' => 18.99,  'stock' => 200, 'desc' => 'Relaxing lavender and vanilla scents.', 'img' => 'https://images.unsplash.com/photo-1602028915047-37269d1a73f7?w=600&q=80'],
                    ['name' => 'Minimalist Desk Lamp',     'price' => 39.99,  'stock' => 60,  'desc' => 'LED desk lamp with dimmer switch.', 'img' => 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=600&q=80'],
                ],
            ],
            [
                'category' => 'Books',
                'products' => [
                    ['name' => 'Clean Code',               'price' => 29.99,  'stock' => 40,  'desc' => 'A handbook of agile software craftsmanship.', 'img' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=600&q=80'],
                    ['name' => 'The Pragmatic Programmer', 'price' => 34.99,  'stock' => 35,  'desc' => 'Your journey to mastery.', 'img' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=600&q=80'],
                ],
            ],
            [
                'category' => 'Sports',
                'products' => [
                    ['name' => 'Yoga Mat Premium',         'price' => 29.99,  'stock' => 100, 'desc' => 'Non-slip 6mm thick yoga mat.', 'img' => 'https://images.unsplash.com/photo-1518310383802-640c2de311b2?w=600&q=80'],
                    ['name' => 'Resistance Bands Set',     'price' => 14.99,  'stock' => 180, 'desc' => 'Set of 5 resistance levels.', 'img' => 'https://images.unsplash.com/photo-1598289431512-b97b0917affc?w=600&q=80'],
                    ['name' => 'Water Bottle Stainless',   'price' => 22.99,  'stock' => 150, 'desc' => 'Insulated 1L stainless steel bottle.', 'img' => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=600&q=80'],
                ],
            ],
        ];

        foreach ($data as $cat) {
            $category = Category::create(['name' => $cat['category'], 'status' => 'active']);
            foreach ($cat['products'] as $p) {
                Product::create([
                    'category_id' => $category->id,
                    'name'        => $p['name'],
                    'description' => $p['desc'],
                    'price'       => $p['price'],
                    'stock'       => $p['stock'],
                    'image'       => $p['img'],
                    'status'      => 'active',
                ]);
            }
        }
    }
}
