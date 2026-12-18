<?php

use App\Models\OtherService;
use App\Models\ServiceCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('others services api returns active service sections with items', function () {
    $careCategory = ServiceCategory::factory()->create([
        'slug' => 'vehicle_care',
        'title' => 'Vehicle Care Services',
        'sort_order' => 1,
    ]);
    $repairCategory = ServiceCategory::factory()->create([
        'slug' => 'repair_maintenance',
        'title' => 'Repair & Maintenance',
        'sort_order' => 2,
    ]);
    $inactiveCategory = ServiceCategory::factory()->inactive()->create([
        'slug' => 'hidden_category',
        'title' => 'Hidden Category',
        'sort_order' => 3,
    ]);

    $washing = OtherService::factory()->create([
        'service_category_id' => $careCategory->id,
        'title' => 'Washing Service',
        'image_url' => '/storage/services/hc_1.png',
        'sort_order' => 1,
    ]);
    OtherService::factory()->inactive()->create([
        'service_category_id' => $careCategory->id,
        'title' => 'Inactive Care Service',
        'sort_order' => 2,
    ]);
    $engine = OtherService::factory()->create([
        'service_category_id' => $repairCategory->id,
        'title' => 'Engine Service',
        'image_url' => '/storage/services/rm_1.png',
        'sort_order' => 1,
    ]);
    OtherService::factory()->create([
        'service_category_id' => $inactiveCategory->id,
        'title' => 'Hidden Service',
    ]);

    $response = $this->postJson('/api/others/services', [
        'page' => 1,
        'limit' => 10,
    ]);

    $response
        ->assertOk()
        ->assertJsonStructure([
            'hasError',
            'errorCode',
            'message',
            'data' => [
                'current_page',
                'total_pages',
                'total_count',
                'sections' => [
                    '*' => [
                        'id',
                        'title',
                        'total_count',
                        'items' => [
                            '*' => ['id', 'title', 'image_url'],
                        ],
                    ],
                ],
            ],
        ])
        ->assertJson([
            'hasError' => false,
            'errorCode' => 0,
            'message' => 'Success',
            'data' => [
                'current_page' => 1,
                'total_pages' => 1,
                'total_count' => 2,
                'sections' => [
                    [
                        'id' => 'vehicle_care',
                        'title' => 'Vehicle Care Services',
                        'total_count' => 1,
                        'items' => [
                            [
                                'id' => $washing->id,
                                'title' => 'Washing Service',
                                'image_url' => '/storage/services/hc_1.png',
                            ],
                        ],
                    ],
                    [
                        'id' => 'repair_maintenance',
                        'title' => 'Repair & Maintenance',
                        'total_count' => 1,
                        'items' => [
                            [
                                'id' => $engine->id,
                                'title' => 'Engine Service',
                                'image_url' => '/storage/services/rm_1.png',
                            ],
                        ],
                    ],
                ],
            ],
        ]);
});

test('others services api filters services by search keyword', function () {
    $careCategory = ServiceCategory::factory()->create([
        'slug' => 'vehicle_care',
        'title' => 'Vehicle Care Services',
        'sort_order' => 1,
    ]);
    $repairCategory = ServiceCategory::factory()->create([
        'slug' => 'repair_maintenance',
        'title' => 'Repair & Maintenance',
        'sort_order' => 2,
    ]);

    $washing = OtherService::factory()->create([
        'service_category_id' => $careCategory->id,
        'title' => 'Washing Service',
    ]);
    OtherService::factory()->create([
        'service_category_id' => $careCategory->id,
        'title' => 'Ceramic Coating',
    ]);
    OtherService::factory()->create([
        'service_category_id' => $repairCategory->id,
        'title' => 'Engine Service',
    ]);

    $response = $this->postJson('/api/others/services', [
        'page' => 1,
        'limit' => 10,
        'search' => 'Washing',
    ]);

    $response
        ->assertOk()
        ->assertJson([
            'hasError' => false,
            'errorCode' => 0,
            'data' => [
                'current_page' => 1,
                'total_pages' => 1,
                'total_count' => 1,
                'sections' => [
                    [
                        'id' => 'vehicle_care',
                        'title' => 'Vehicle Care Services',
                        'total_count' => 1,
                        'items' => [
                            [
                                'id' => $washing->id,
                                'title' => 'Washing Service',
                            ],
                        ],
                    ],
                ],
            ],
        ]);
});

test('others services api paginates sections', function () {
    ServiceCategory::factory()->create(['slug' => 'cat_1', 'title' => 'Category 1', 'sort_order' => 1]);
    ServiceCategory::factory()->create(['slug' => 'cat_2', 'title' => 'Category 2', 'sort_order' => 2]);
    ServiceCategory::factory()->create(['slug' => 'cat_3', 'title' => 'Category 3', 'sort_order' => 3]);

    $response = $this->postJson('/api/others/services', [
        'page' => 2,
        'limit' => 2,
    ]);

    $response
        ->assertOk()
        ->assertJson([
            'hasError' => false,
            'errorCode' => 0,
            'data' => [
                'current_page' => 2,
                'total_pages' => 2,
                'total_count' => 3,
            ],
        ]);

    expect($response->json('data.sections'))->toHaveCount(1)
        ->and($response->json('data.sections.0.id'))->toBe('cat_3');
});

test('others services api validates page, limit, and search', function () {
    $this->postJson('/api/others/services', [
        'page' => 0,
        'limit' => 101,
    ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['page', 'limit']);
});
