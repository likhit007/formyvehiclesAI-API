<?php

use App\Enums\BannerType;
use App\Models\Banner;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('others banners api returns active top banners and promo banner', function () {
    $secondTop = Banner::factory()->top()->create([
        'url' => '/storage/banners/banner3.png',
        'sort_order' => 2,
    ]);
    $firstTop = Banner::factory()->top()->create([
        'url' => '/storage/banners/banner2.png',
        'sort_order' => 1,
    ]);
    $promo = Banner::factory()->promo()->create([
        'url' => '/storage/banners/banner1.png',
        'sort_order' => 1,
    ]);
    Banner::factory()->top()->inactive()->create([
        'url' => '/storage/banners/inactive-top.png',
    ]);
    Banner::factory()->promo()->inactive()->create([
        'url' => '/storage/banners/inactive-promo.png',
    ]);

    $response = $this->getJson('/api/others/banners');

    $response
        ->assertOk()
        ->assertJsonStructure([
            'hasError',
            'errorCode',
            'message',
            'data' => [
                'top_banners' => [
                    '*' => ['id', 'url'],
                ],
                'promo_banner' => ['id', 'url'],
            ],
        ])
        ->assertJson([
            'hasError' => false,
            'errorCode' => 0,
            'message' => 'Success',
            'data' => [
                'top_banners' => [
                    [
                        'id' => $firstTop->id,
                        'url' => '/storage/banners/banner2.png',
                    ],
                    [
                        'id' => $secondTop->id,
                        'url' => '/storage/banners/banner3.png',
                    ],
                ],
                'promo_banner' => [
                    'id' => $promo->id,
                    'url' => '/storage/banners/banner1.png',
                ],
            ],
        ]);
});

test('others banners api returns null promo banner when no active promo banner exists', function () {
    $top = Banner::factory()->top()->create([
        'url' => '/storage/banners/banner2.png',
    ]);
    Banner::factory()->promo()->inactive()->create([
        'url' => '/storage/banners/banner1.png',
    ]);

    $response = $this->getJson('/api/others/banners');

    $response
        ->assertOk()
        ->assertJson([
            'hasError' => false,
            'errorCode' => 0,
            'message' => 'Success',
            'data' => [
                'top_banners' => [
                    [
                        'id' => $top->id,
                        'url' => '/storage/banners/banner2.png',
                    ],
                ],
                'promo_banner' => null,
            ],
        ]);
});

test('others banners api returns empty top banners and null promo banner when none exist', function () {
    $response = $this->getJson('/api/others/banners');

    $response
        ->assertOk()
        ->assertJson([
            'hasError' => false,
            'errorCode' => 0,
            'message' => 'Success',
            'data' => [
                'top_banners' => [],
                'promo_banner' => null,
            ],
        ]);
});

test('others banners api returns only expected fields for each banner', function () {
    Banner::factory()->create([
        'type' => BannerType::Top,
        'url' => '/storage/banners/banner2.png',
    ]);
    Banner::factory()->create([
        'type' => BannerType::Promo,
        'url' => '/storage/banners/banner1.png',
    ]);

    $response = $this->getJson('/api/others/banners');

    $response->assertOk();

    expect(array_keys($response->json('data.top_banners.0')))->toBe(['id', 'url'])
        ->and(array_keys($response->json('data.promo_banner')))->toBe(['id', 'url']);
});
