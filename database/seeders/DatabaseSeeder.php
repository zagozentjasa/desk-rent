<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;
use App\Models\Office;
use App\Models\Desk;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            ['name' => 'Ljubljana', 'short_name' => 'LJ', 'offices' => 10],
            ['name' => 'Maribor', 'short_name' => 'MB', 'offices' => 8],
            ['name' => 'Celje', 'short_name' => 'CE', 'offices' => 4],
            ['name' => 'Murska Sobota', 'short_name' => 'MS', 'offices' => 6],
        ];

        foreach ($locations as $loc) {
            $location = Location::create([
                'name' => $loc['name'],
                'short_name' => $loc['short_name']
            ]);

            for ($i = 1; $i <= $loc['offices']; $i++) {
                $office = Office::create([
                    'location_id' => $location->id,
                    'name' => "Pisarna $i"
                ]);

                // privzeto 6 miz
                $deskCount = 6;

                if ($loc['short_name'] === 'MB' && in_array($i, [2,3])) $deskCount = 10;
                if ($loc['short_name'] === 'CE' && in_array($i, [2,3])) $deskCount = 4;
                if ($loc['short_name'] === 'MS' && in_array($i, [1,5])) $deskCount = 4;

                for ($d = 1; $d <= $deskCount; $d++) {
                    Desk::create([
                        'office_id' => $office->id,
                        'name' => "Miza $d"
                    ]);
                }
            }
        }
    }
}
