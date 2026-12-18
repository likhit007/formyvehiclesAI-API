<?php

namespace Database\Seeders;

use App\Models\EmergencyService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmergencyServiceSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            ['title' => 'Towing', 'icon_url' => '/storage/emergency/towing.png', 'sort_order' => 1],
            ['title' => 'Flat Tire', 'icon_url' => '/storage/emergency/flat-tire.png', 'sort_order' => 2],
            ['title' => 'Battery Jumpstart', 'icon_url' => '/storage/emergency/battery-jumpstart.png', 'sort_order' => 3],
            ['title' => 'Fuel Delivery', 'icon_url' => '/storage/emergency/fuel-delivery.png', 'sort_order' => 4],
            ['title' => 'Lockout Service', 'icon_url' => '/storage/emergency/lockout-service.png', 'sort_order' => 5],
            ['title' => 'Breakdown Repair', 'icon_url' => '/storage/emergency/breakdown-repair.png', 'sort_order' => 6],
            ['title' => 'Winching', 'icon_url' => '/storage/emergency/winching.png', 'sort_order' => 7],
            ['title' => 'Accident Recovery', 'icon_url' => '/storage/emergency/accident-recovery.png', 'sort_order' => 8],
            ['title' => 'Engine Diagnostics', 'icon_url' => '/storage/emergency/engine-diagnostics.png', 'sort_order' => 9],
            ['title' => 'Coolant Top-Up', 'icon_url' => '/storage/emergency/coolant-top-up.png', 'sort_order' => 10],
            ['title' => 'Brake Assistance', 'icon_url' => '/storage/emergency/brake-assistance.png', 'sort_order' => 11],
            ['title' => 'Mobile Mechanic', 'icon_url' => '/storage/emergency/mobile-mechanic.png', 'sort_order' => 12],
        ];

        foreach ($services as $service) {
            EmergencyService::firstOrCreate(
                ['title' => $service['title']],
                [
                    'icon_url' => $service['icon_url'],
                    'sort_order' => $service['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
