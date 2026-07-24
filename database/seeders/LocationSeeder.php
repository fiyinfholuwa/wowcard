<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            ['label' => 'Lagos', 'delivery_fee' => 1500],
            ['label' => 'Abuja (FCT)', 'delivery_fee' => 2000],
            ['label' => 'Port Harcourt', 'delivery_fee' => 2500],
            ['label' => 'Ibadan', 'delivery_fee' => 2000],
            ['label' => 'Kano', 'delivery_fee' => 3000],
            ['label' => 'Enugu', 'delivery_fee' => 2500],
            ['label' => 'Other States (Nationwide)', 'delivery_fee' => 3500],
        ];

        foreach ($locations as $location) {
            Location::updateOrCreate(['label' => $location['label']], [
                'delivery_fee' => $location['delivery_fee'],
                'status' => 'active',
            ]);
        }
    }
}
