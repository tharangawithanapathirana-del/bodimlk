<?php

namespace Database\Seeders;

use App\Models\Place;
use Illuminate\Database\Seeder;

class PlaceSeeder extends Seeder
{
    public function run(): void
    {
        $places = [
            ['name' => 'University of Colombo', 'town' => 'Colombo 03', 'latitude' => 6.9005, 'longitude' => 79.8584],
            ['name' => 'University of Peradeniya', 'town' => 'Peradeniya', 'latitude' => 7.2546, 'longitude' => 80.5969],
            ['name' => 'University of Moratuwa', 'town' => 'Moratuwa', 'latitude' => 6.7953, 'longitude' => 79.9009],
            ['name' => 'University of Kelaniya', 'town' => 'Kelaniya', 'latitude' => 7.0000, 'longitude' => 79.9200],
            ['name' => 'SLIIT Malabe', 'town' => 'Malabe', 'latitude' => 6.9066, 'longitude' => 79.9719],
            ['name' => 'NSBM Green University', 'town' => 'Homagama', 'latitude' => 6.8420, 'longitude' => 80.0081],
            ['name' => 'WTC Colombo', 'town' => 'Colombo 01', 'latitude' => 6.9319, 'longitude' => 79.8434],
        ];

        foreach ($places as $place) {
            Place::create($place);
        }
    }
}