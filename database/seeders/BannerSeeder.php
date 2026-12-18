<?php

namespace Database\Seeders;

use App\Enums\BannerType;
use App\Models\Banner;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $banners = [
            [
                'type' => BannerType::Top,
                'url' => '/storage/banners/banner2.png',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'type' => BannerType::Promo,
                'url' => '/storage/banners/banner1.png',
                'sort_order' => 1,
                'is_active' => true,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::firstOrCreate(
                [
                    'type' => $banner['type'],
                    'url' => $banner['url'],
                ],
                [
                    'sort_order' => $banner['sort_order'],
                    'is_active' => $banner['is_active'],
                ]
            );
        }
    }
}
