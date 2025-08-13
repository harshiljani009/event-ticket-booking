<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $images = [
            'T-shirt' => ['tshirt-1.jpg','tshirt-2.jpg','tshirt-3.jpg','tshirt-4.jpg', 'tshirt-5.jpg','tshirt-6.jpg'],
            'Cap' => ['cap1.jpg','cap2.jpg','cap3.jpg'],
            'Mug' => ['mug1.jpg','mug2.jpg', 'mug3.jpg'],
        ];

        Product::factory()->count(10)->create()->each(function ($product) use ($images) {
            $typeImages = $images[$product->type];
            $imagesCount = rand(1, count($typeImages));
            $selectedImages = array_rand(array_flip($typeImages), $imagesCount);

            foreach ((array)$selectedImages as $img) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $img,
                ]);
            }
        });
    }
}
