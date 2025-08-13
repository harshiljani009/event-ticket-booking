<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\Performer;
use App\Models\Category;
use Faker\Factory as Faker;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $eventNames = [
            'Bollywood Beats Night',
            'Laugh Out Loud Evening',
            'Shakespeare in Ahmedabad',
            'Garba Raas Fest',
            'Jazz & Blues Experience'
        ];

        $imageUrls = [
            'event_1.jpg',
            'event_2.jpg',
            'event_3.jpg',
            'event_4.jpg',
            'event_5.jpg'
        ];

        foreach ($eventNames as $index => $title) {
            $event = Event::create([
                'name' => $title,
                'date' => $faker->dateTimeBetween('+1 week', '+6 months')->format('Y-m-d'),
                'time' => $faker->time('H:i:s'),
                'venue' => 'Tagore Hall, Ahmedabad',
                'category_id' => Category::inRandomOrder()->first()->id,
                'image' => $imageUrls[$index]
            ]);

            // Attach 2 random performers
            $performers = Performer::inRandomOrder()->take(2)->pluck('id');
            $event->performers()->attach($performers);
        }
    }
}
