<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Performer;
use Faker\Factory as Faker;

class PerformerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $performers = [
            'Aarav Mehta',
            'Priya Shah',
            'Rohan Desai',
            'Neha Kapoor',
            'Aditya Verma',
            'Ishita Patel'
        ];

        foreach ($performers as $name) {
            Performer::create([
                'name' => $name,
                'image' => 'performer-' . ($index + 1) . '.jpg',
                'bio' => $faker->paragraph()
            ]);
        }
    }
}
