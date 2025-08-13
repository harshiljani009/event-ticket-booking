<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['T-shirt', 'Cap', 'Mug'];
        $type = $this->faker->randomElement($types);

        return [
            'name' => $this->faker->words(2, true),
            'description' => $this->faker->sentence(),
            'price' => $this->faker->randomFloat(2, 100, 2000),
            'type' => $type,
            'size' => $type === 'T-shirt' ? $this->faker->randomElement(['S','M','L','XL']) : null,
        ];
    }
}
