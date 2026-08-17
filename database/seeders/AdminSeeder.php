<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\City;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::forceCreate([
            'name' => 'Alex Rivera',
            'email' => 'admin@gorun.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $cities = collect(['Jakarta', 'Yogyakarta', 'Bandung', 'Surabaya'])
            ->map(fn ($name) => City::create(['name' => $name]));

        $categories = collect(['5K', '10K', '21K', '42K', 'Trail Run'])
            ->map(fn ($name) => Category::create(['name' => $name]));

        Event::create([
            'name' => 'Jakarta Midnight Run',
            'description' => 'Lari malam hari di pusat kota Jakarta.',
            'event_date' => now()->addDays(100),
            'max_quota' => 100,
            'remaining_quota' => 55,
            'price' => 150000,
            'city_id' => $cities[0]->id,
            'category_id' => $categories[0]->id,
        ]);

        Event::create([
            'name' => 'Borobudur Marathon 2024',
            'description' => 'Marathon dengan latar Candi Borobudur.',
            'event_date' => now()->addDays(120),
            'max_quota' => 500,
            'remaining_quota' => 12,
            'price' => 300000,
            'city_id' => $cities[1]->id,
            'category_id' => $categories[2]->id,
        ]);
    }
}
