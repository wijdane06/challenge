<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Booking;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        
        Service::factory(10)->create()->each(function ($service) {
            
            Booking::factory(3)->create([
                'service_id' => $service->id
            ]);
        });
    }
}