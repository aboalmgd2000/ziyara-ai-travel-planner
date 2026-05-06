<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        Package::create([
            'title' => 'Luxor & Aswan Classic',
            'category' => 'pharaonic',
            'duration' => '5 Days',
            'price' => 499,
            'description' => 'Explore the world\'s greatest open-air museum. Visit Karnak, Valley of the Kings, and more.',
            'highlights' => ['Nile Cruise', 'Karnak Temple', 'Abu Simbel']
        ]);

        Package::create([
            'title' => 'Sharm El-Sheikh Escape',
            'category' => 'beach',
            'duration' => '7 Days',
            'price' => 599,
            'description' => 'Dive into crystal-clear Red Sea waters and enjoy sunny beaches.',
            'highlights' => ['Scuba Diving', 'Ras Mohamed', 'Nightlife']
        ]);
    }
}