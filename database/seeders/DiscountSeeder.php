<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Discount;
use Faker\Factory as Faker;

class DiscountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $types = ['event', 'merchandise'];

        foreach (range(1, 5) as $i) {
            Discount::create([
                'code' => strtoupper($faker->lexify('DISCOUNT???')), // e.g. DISCOUNTABC
                'amount' => $faker->numberBetween(50, 500), // discount in smallest currency unit
                'is_active' => true,
                'type' => $types[array_rand($types)], // randomly assign type
            ]);
        }
    }
}
