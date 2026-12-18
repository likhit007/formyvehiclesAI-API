<?php

use App\Models\EmergencyService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('others emergency-services api returns paginated active services', function () {
    $services = [];
    for ($i = 1; $i <= 12; $i++) {
        $services[] = EmergencyService::factory()->create([
            'title' => "Service {$i}",
            'icon_url' => "/storage/emergency/service-{$i}.png",
            'sort_order' => $i,
        ]);
    }

    EmergencyService::factory()->inactive()->create([
        'title' => 'Inactive Service',
        'sort_order' => 0,
    ]);

    $response = $this->postJson('/api/others/emergency-services', [
        'page' => 1,
        'limit' => 6,
    ]);

    $response
        ->assertOk()
        ->assertJsonStructure([
            'hasError',
            'errorCode',
            'message',
            'data' => [
                'title',
                'current_page',
                'total_pages',
                'total_count',
                'items' => [
                    '*' => ['id', 'title', 'icon_url'],
                ],
            ],
        ])
        ->assertJson([
            'hasError' => false,
            'errorCode' => 0,
            'message' => 'Success',
            'data' => [
                'title' => 'Emergency Services',
                'current_page' => 1,
                'total_pages' => 2,
                'total_count' => 12,
            ],
        ]);

    expect($response->json('data.items'))->toHaveCount(6)
        ->and($response->json('data.items.0'))->toBe([
            'id' => $services[0]->id,
            'title' => 'Service 1',
            'icon_url' => '/storage/emergency/service-1.png',
        ]);
});

test('others emergency-services api returns second page correctly', function () {
    for ($i = 1; $i <= 12; $i++) {
        EmergencyService::factory()->create([
            'title' => "Service {$i}",
            'sort_order' => $i,
        ]);
    }

    $response = $this->postJson('/api/others/emergency-services', [
        'page' => 2,
        'limit' => 6,
    ]);

    $response
        ->assertOk()
        ->assertJson([
            'hasError' => false,
            'errorCode' => 0,
            'message' => 'Success',
            'data' => [
                'title' => 'Emergency Services',
                'current_page' => 2,
                'total_pages' => 2,
                'total_count' => 12,
            ],
        ]);

    expect($response->json('data.items'))->toHaveCount(6)
        ->and($response->json('data.items.0.title'))->toBe('Service 7');
});

test('others emergency-services api defaults page to 1 and limit to 6 when omitted', function () {
    EmergencyService::factory()->count(8)->create();

    $response = $this->postJson('/api/others/emergency-services');

    $response
        ->assertOk()
        ->assertJson([
            'hasError' => false,
            'errorCode' => 0,
            'data' => [
                'current_page' => 1,
                'total_pages' => 2,
                'total_count' => 8,
            ],
        ]);

    expect($response->json('data.items'))->toHaveCount(6);
});

test('others emergency-services api returns empty items when no active services exist', function () {
    EmergencyService::factory()->inactive()->create();

    $response = $this->postJson('/api/others/emergency-services', [
        'page' => 1,
        'limit' => 6,
    ]);

    $response
        ->assertOk()
        ->assertJson([
            'hasError' => false,
            'errorCode' => 0,
            'message' => 'Success',
            'data' => [
                'title' => 'Emergency Services',
                'current_page' => 1,
                'total_pages' => 1,
                'total_count' => 0,
                'items' => [],
            ],
        ]);
});

test('others emergency-services api validates page and limit', function () {
    $this->postJson('/api/others/emergency-services', [
        'page' => 0,
        'limit' => 0,
    ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['page', 'limit']);

    $this->postJson('/api/others/emergency-services', [
        'page' => 'invalid',
        'limit' => 101,
    ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['page', 'limit']);
});
