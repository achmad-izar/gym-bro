<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\GymZone;
use Illuminate\Database\Seeder;

class GymFacilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $zones = [
            [
                'name' => 'Free Weights',
                'slug' => 'free-weights',
                'description' => 'Area latihan beban bebas.',
                'max_capacity' => 24,
            ],
            [
                'name' => 'Cardio',
                'slug' => 'cardio',
                'description' => 'Area latihan kardio.',
                'max_capacity' => 20,
            ],
            [
                'name' => 'Functional Training',
                'slug' => 'functional-training',
                'description' => 'Area latihan fungsional.',
                'max_capacity' => 16,
            ],
        ];

        foreach ($zones as $zoneAttributes) {
            GymZone::query()->updateOrCreate(
                ['slug' => $zoneAttributes['slug']],
                $zoneAttributes + ['is_active' => true],
            );
        }

        $equipment = [
            [
                'zone' => 'free-weights',
                'name' => 'Power Rack',
                'code' => 'PR-01',
                'estimated_duration_minutes' => 12,
            ],
            [
                'zone' => 'free-weights',
                'name' => 'Bench Press',
                'code' => 'BP-01',
                'estimated_duration_minutes' => 10,
            ],
            [
                'zone' => 'cardio',
                'name' => 'Treadmill',
                'code' => 'TM-01',
                'estimated_duration_minutes' => 20,
            ],
            [
                'zone' => 'functional-training',
                'name' => 'Cable Station',
                'code' => 'CS-01',
                'estimated_duration_minutes' => 12,
            ],
        ];

        foreach ($equipment as $equipmentAttributes) {
            $zone = GymZone::query()
                ->where('slug', $equipmentAttributes['zone'])
                ->firstOrFail();

            Equipment::query()->updateOrCreate(
                ['code' => $equipmentAttributes['code']],
                [
                    'gym_zone_id' => $zone->getKey(),
                    'name' => $equipmentAttributes['name'],
                    'queue_limit' => 10,
                    'estimated_duration_minutes' => $equipmentAttributes['estimated_duration_minutes'],
                    'is_active' => true,
                ],
            );
        }
    }
}
