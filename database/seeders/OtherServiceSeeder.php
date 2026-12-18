<?php

namespace Database\Seeders;

use App\Models\OtherService;
use App\Models\ServiceCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OtherServiceSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sections = [
            [
                'slug' => 'vehicle_care',
                'title' => 'Vehicle Care Services',
                'sort_order' => 1,
                'items' => [
                    ['title' => 'Washing Service', 'image_url' => '/storage/services/hc_1.png'],
                    ['title' => 'Interior Detailing', 'image_url' => '/storage/services/hc_2.png'],
                    ['title' => 'Waxing & Polishing', 'image_url' => '/storage/services/hc_3.png'],
                    ['title' => 'Ceramic Coating', 'image_url' => '/storage/services/hc_4.png'],
                    ['title' => 'Underbody Wash', 'image_url' => '/storage/services/hc_5.png'],
                    ['title' => 'AC Sanitization', 'image_url' => '/storage/services/hc_6.png'],
                    ['title' => 'Glass Treatment', 'image_url' => '/storage/services/hc_7.png'],
                    ['title' => 'Paint Protection', 'image_url' => '/storage/services/hc_8.png'],
                    ['title' => 'Headlight Restoration', 'image_url' => '/storage/services/hc_9.png'],
                    ['title' => 'Tire Dressing', 'image_url' => '/storage/services/hc_10.png'],
                ],
            ],
            [
                'slug' => 'repair_maintenance',
                'title' => 'Repair & Maintenance',
                'sort_order' => 2,
                'items' => [
                    ['title' => 'Engine Service', 'image_url' => '/storage/services/rm_1.png'],
                    ['title' => 'Brake Service', 'image_url' => '/storage/services/rm_2.png'],
                    ['title' => 'Oil Change', 'image_url' => '/storage/services/rm_3.png'],
                    ['title' => 'Battery Replacement', 'image_url' => '/storage/services/rm_4.png'],
                    ['title' => 'Clutch & Transmission', 'image_url' => '/storage/services/rm_5.png'],
                    ['title' => 'Suspension Repair', 'image_url' => '/storage/services/rm_6.png'],
                    ['title' => 'Wheel Alignment', 'image_url' => '/storage/services/rm_7.png'],
                    ['title' => 'AC Repair', 'image_url' => '/storage/services/rm_8.png'],
                    ['title' => 'Electrical Diagnostics', 'image_url' => '/storage/services/rm_9.png'],
                    ['title' => 'Exhaust Repair', 'image_url' => '/storage/services/rm_10.png'],
                    ['title' => 'Radiator & Cooling', 'image_url' => '/storage/services/rm_11.png'],
                    ['title' => 'Periodic Inspection', 'image_url' => '/storage/services/rm_12.png'],
                ],
            ],
        ];

        foreach ($sections as $section) {
            $category = ServiceCategory::firstOrCreate(
                ['slug' => $section['slug']],
                [
                    'title' => $section['title'],
                    'sort_order' => $section['sort_order'],
                    'is_active' => true,
                ]
            );

            foreach ($section['items'] as $index => $item) {
                OtherService::firstOrCreate(
                    [
                        'service_category_id' => $category->id,
                        'title' => $item['title'],
                    ],
                    [
                        'image_url' => $item['image_url'],
                        'sort_order' => $index + 1,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
