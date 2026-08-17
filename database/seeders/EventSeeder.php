<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\City;
use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $cities = collect(['Jakarta', 'Yogyakarta', 'Semarang', 'Kendal', 'Probolinggo'])
            ->mapWithKeys(fn ($name) => [$name => City::firstOrCreate(['name' => $name])]);

        $categories = collect(['3K', '5K', '10K', 'Half Maraton', 'Full Maraton'])
            ->mapWithKeys(fn ($name) => [$name => Category::firstOrCreate(['name' => $name])]);

        $events = [
            [
                'name'        => 'HRSIY PDHI Fun Run',
                'category'    => '10K',
                'city'        => 'Jakarta',
                'event_date'  => now()->addDays(15)->format('Y-m-d') . ' 06:00:00',
                'price'       => 500000,
                'max_quota'   => 5000,
                'description' => 'Benefit (Jersey, BIB number, Medal, Refreshment, Water station, Doorprize)',
            ],
            [
                'name'        => 'H Run 2026',
                'category'    => '5K',
                'city'        => 'Yogyakarta',
                'event_date'  => now()->addDays(30)->format('Y-m-d') . ' 06:00:00',
                'price'       => 100000,
                'max_quota'   => 5000,
                'description' => 'Benefit (Jersey, BIB number, Medal, Refreshment, Water station, Doorprize)',
            ],
            [
                'name'        => 'Grow Run 2026',
                'category'    => 'Full Maraton',
                'city'        => 'Yogyakarta',
                'event_date'  => now()->addDays(45)->format('Y-m-d') . ' 06:00:00',
                'price'       => 200000,
                'max_quota'   => 2000,
                'description' => 'Benefit (Jersey, BIB number, Medal, Refreshment, Water station, Doorprize)',
            ],
            [
                'name'        => 'Sae Run',
                'category' => '3K',
                'city'        => 'Probolinggo',
                'event_date'  => now()->addDays(60)->format('Y-m-d') . ' 06:00:00',
                'price'       => 400000,
                'max_quota'   => 500,
                'description' => 'Benefit (Jersey, BIB number, Medal, Refreshment, Water station, Doorprize)',
            ],
        ];

        foreach ($events as $data) {
            Event::firstOrCreate(
                ['name' => $data['name']],
                [
                    'description'     => $data['description'],
                    'event_date'      => $data['event_date'],
                    'max_quota'       => $data['max_quota'],
                    'remaining_quota' => $data['max_quota'],
                    'price'           => $data['price'],
                    'city_id'         => $cities[$data['city']]->id,
                    'category_id'     => $categories[$data['category']]->id,
                ]
            );
        }

        $this->command->info('✅ EventSeeder: 4 event GoRun berhasil di-seed.');
        $this->command->info('   Cities tersedia: ' . implode(', ', ['Jakarta', 'Yogyakarta', 'Semarang', 'Kendal', 'Probolinggo']));
        $this->command->info('   Categories tersedia: ' . implode(', ', ['3K', '5K', '10K', 'Half Maraton', 'Full Maraton']));
    }
}
