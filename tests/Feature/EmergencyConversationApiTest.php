<?php

use App\Models\Brand;
use App\Models\Conversation;
use App\Models\State;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleType;
use App\Services\JwtService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function createEmergencyAuthUser(string $mobile = '9876511111'): array
{
    $state = State::firstOrCreate(['name' => 'Kerala'], ['code' => 'KL']);
    $user = User::create([
        'name' => 'Emergency User',
        'mobile_number' => $mobile,
        'country_code' => '+91',
        'state_id' => $state->id,
        'terms_accepted' => true,
    ]);

    $token = app(JwtService::class)->generateToken($user);

    return [$user, $token];
}

function createEmergencyVehicle(
    User $user,
    string $typeName = 'Car',
    string $typeSlug = 'car',
    string $fuelType = 'Petrol',
    string $reg = 'KL 56 X 7004',
): Vehicle {
    $vehicleType = VehicleType::firstOrCreate(
        ['slug' => $typeSlug],
        ['name' => $typeName, 'is_active' => true],
    );
    $brand = Brand::firstOrCreate(
        ['name' => 'Maruti Suzuki'],
        ['vehicle_type' => $typeName],
    );

    return Vehicle::create([
        'user_id' => $user->id,
        'vehicle_type_id' => $vehicleType->id,
        'brand_id' => $brand->id,
        'registration_number' => $reg,
        'vehicle_type' => $typeName,
        'model_name' => 'Swift VXI',
        'year' => 2022,
        'fuel_type' => $fuelType,
        'gear_type' => 'Manual',
    ]);
}

test('emergency endpoints require authentication', function () {
    $this->getJson('/api/emergency/conversation?vehicle_id=1')->assertStatus(401);
    $this->postJson('/api/emergency/conversation/messages', ['vehicle_id' => 1, 'message' => 'Help'])->assertStatus(401);
    $this->getJson('/api/emergency/quick-prompts')->assertStatus(401);
    $this->deleteJson('/api/emergency/conversation?vehicle_id=1')->assertStatus(401);
});

test('emergency conversation endpoints strictly require vehicle_id and enforce ownership', function () {
    [$user1, $token1] = createEmergencyAuthUser('9876511112');
    [$user2] = createEmergencyAuthUser('9876511113');
    $otherVehicle = createEmergencyVehicle($user2);

    $this->withHeader('Authorization', "Bearer {$token1}")
        ->getJson('/api/emergency/conversation')
        ->assertStatus(422)
        ->assertJsonValidationErrors(['vehicle_id']);

    $this->withHeader('Authorization', "Bearer {$token1}")
        ->postJson('/api/emergency/conversation/messages', ['message' => 'Engine light'])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['vehicle_id']);

    $this->withHeader('Authorization', "Bearer {$token1}")
        ->deleteJson('/api/emergency/conversation')
        ->assertStatus(422)
        ->assertJsonValidationErrors(['vehicle_id']);

    $this->withHeader('Authorization', "Bearer {$token1}")
        ->getJson("/api/emergency/conversation?vehicle_id={$otherVehicle->id}")
        ->assertStatus(404);
});

test('opening emergency conversation returns empty messages when none exists', function () {
    [$user, $token] = createEmergencyAuthUser('9876511114');
    $vehicle = createEmergencyVehicle($user);

    $this->withHeader('Authorization', "Bearer {$token}")
        ->getJson("/api/emergency/conversation?vehicle_id={$vehicle->id}")
        ->assertOk()
        ->assertJson([
            'hasError' => false,
            'errorCode' => 0,
            'data' => [
                'conversation_id' => null,
                'vehicle_id' => $vehicle->id,
                'title' => null,
                'message_count' => 0,
                'messages' => [],
            ],
        ]);
});

test('sending text and photo creates compressed conversation, calls gemini, and persists multi-turn history', function () {
    config(['services.gemini.api_key' => 'test-gemini-key']);
    Storage::fake('public');

    [$user, $token] = createEmergencyAuthUser('9876511115');
    $vehicle = createEmergencyVehicle($user);

    $firstReply = [
        'message' => 'Is the yellow check engine light solid or flashing?',
        'quick_replies' => ['Solid', 'Flashing'],
        'urgency' => 'medium',
        'temporary_actions' => null,
        'urgent_checks' => null,
    ];

    $secondReply = [
        'message' => 'A solid check engine light usually indicates a sensor or emission issue.',
        'quick_replies' => null,
        'urgency' => 'medium',
        'temporary_actions' => ['Check if the fuel cap is tightened properly.', 'Avoid high RPM driving.'],
        'urgent_checks' => ['Visit an authorized service center soon for an OBD scan.'],
    ];

    Http::fake([
        'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash:generateContent' => Http::sequence()
            ->push([
                'candidates' => [[
                    'finishReason' => 'STOP',
                    'content' => ['parts' => [['text' => json_encode($firstReply)]]],
                ]],
            ], 200)
            ->push([
                'candidates' => [[
                    'finishReason' => 'STOP',
                    'content' => ['parts' => [['text' => json_encode($secondReply)]]],
                ]],
            ], 200),
    ]);

    $photo = UploadedFile::fake()->image('warning-light.jpg', 400, 300);

    $res1 = $this->withHeader('Authorization', "Bearer {$token}")
        ->post('/api/emergency/conversation/messages', [
            'vehicle_id' => $vehicle->id,
            'message' => 'Yellow warning light on dashboard',
            'photo' => $photo,
        ]);

    $res1
        ->assertOk()
        ->assertJson([
            'hasError' => false,
            'errorCode' => 0,
            'data' => [
                'vehicle_id' => $vehicle->id,
                'title' => 'Yellow warning light on dashboard',
                'message_count' => 2,
                'assistant_message' => [
                    'role' => 'assistant',
                    'text' => $firstReply['message'],
                    'structured' => $firstReply,
                ],
            ],
        ]);

    $conversation = Conversation::where('user_id', $user->id)->where('vehicle_id', $vehicle->id)->first();
    expect($conversation)->not->toBeNull()
        ->and($conversation->message_count)->toBe(2);

    $decoded = $conversation->decodeHistory();
    expect($decoded)->toHaveCount(2)
        ->and($decoded[0]['attachment_path'])->not->toBeNull();
    Storage::disk('public')->assertExists($decoded[0]['attachment_path']);

    // Second turn: tap "Solid" quick reply
    $res2 = $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/emergency/conversation/messages', [
            'vehicle_id' => $vehicle->id,
            'message' => 'Solid',
        ]);

    $res2
        ->assertOk()
        ->assertJson([
            'data' => [
                'message_count' => 4,
                'assistant_message' => [
                    'structured' => $secondReply,
                ],
            ],
        ]);

    // GET conversation returns all 4 messages without exposing internal attachment_path
    $getRes = $this->withHeader('Authorization', "Bearer {$token}")
        ->getJson("/api/emergency/conversation?vehicle_id={$vehicle->id}");

    $getRes->assertOk();
    expect($getRes->json('data.messages'))->toHaveCount(4)
        ->and($getRes->json('data.messages.0'))->not->toHaveKey('attachment_path')
        ->and($getRes->json('data.messages.0.attachment_url'))->toStartWith("/storage/emergency/{$user->id}/{$vehicle->id}/");
});

test('emergency chat falls back to gemini-3.5-flash-lite on 429 or 503', function () {
    config(['services.gemini.api_key' => 'test-gemini-key']);

    [$user, $token] = createEmergencyAuthUser('9876511116');
    $vehicle = createEmergencyVehicle($user);

    $reply = [
        'message' => 'Pull over safely and switch off the engine.',
        'quick_replies' => ['Engine is off', 'Need towing'],
        'urgency' => 'critical',
        'temporary_actions' => ['Turn on hazard lights.'],
        'urgent_checks' => ['Do not open the radiator cap while hot.'],
    ];

    Http::fake([
        'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash:generateContent' => Http::response([], 503),
        'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent' => Http::response([
            'candidates' => [[
                'finishReason' => 'STOP',
                'content' => ['parts' => [['text' => json_encode($reply)]]],
            ]],
        ], 200),
    ]);

    $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/emergency/conversation/messages', [
            'vehicle_id' => $vehicle->id,
            'message' => 'Steam coming from bonnet',
        ])
        ->assertOk()
        ->assertJson([
            'data' => [
                'assistant_message' => [
                    'structured' => $reply,
                ],
            ],
        ]);
});

test('quick prompts are tailored to vehicle type and fuel', function () {
    [$user, $token] = createEmergencyAuthUser('9876511117');
    $car = createEmergencyVehicle($user, 'Car', 'car', 'Petrol', 'KL 56 X 7004');
    $bike = createEmergencyVehicle($user, 'Bike', 'bike', 'Petrol', 'KL 56 Y 1111');
    $ev = createEmergencyVehicle($user, 'Car', 'car', 'Electric', 'KL 56 Z 2222');

    $carRes = $this->withHeader('Authorization', "Bearer {$token}")
        ->getJson("/api/emergency/quick-prompts?vehicle_id={$car->id}")
        ->assertOk();
    expect(collect($carRes->json('data.prompts'))->pluck('id')->all())->toContain('car-warning-light');

    $bikeRes = $this->withHeader('Authorization', "Bearer {$token}")
        ->getJson("/api/emergency/quick-prompts?vehicle_id={$bike->id}")
        ->assertOk();
    expect(collect($bikeRes->json('data.prompts'))->pluck('id')->all())->toContain('bike-chain');

    $evRes = $this->withHeader('Authorization', "Bearer {$token}")
        ->getJson("/api/emergency/quick-prompts?vehicle_id={$ev->id}")
        ->assertOk();
    expect(collect($evRes->json('data.prompts'))->pluck('id')->all())->toContain('ev-hv-warning');
});

test('clearing emergency conversation deletes record and stored attachments', function () {
    config(['services.gemini.api_key' => 'test-gemini-key']);
    Storage::fake('public');

    [$user, $token] = createEmergencyAuthUser('9876511118');
    $vehicle = createEmergencyVehicle($user);

    Http::fake([
        '*' => Http::response([
            'candidates' => [[
                'finishReason' => 'STOP',
                'content' => ['parts' => [['text' => json_encode([
                    'message' => 'Inspecting your tyre.',
                    'quick_replies' => ['Flat', 'Low pressure'],
                    'urgency' => 'high',
                    'temporary_actions' => null,
                    'urgent_checks' => null,
                ])]]],
            ]],
        ], 200),
    ]);

    $this->withHeader('Authorization', "Bearer {$token}")
        ->post('/api/emergency/conversation/messages', [
            'vehicle_id' => $vehicle->id,
            'photo' => UploadedFile::fake()->image('tyre.jpg'),
        ])
        ->assertOk();

    $conversation = Conversation::where('user_id', $user->id)->where('vehicle_id', $vehicle->id)->firstOrFail();
    $attachmentPath = $conversation->decodeHistory()[0]['attachment_path'];
    Storage::disk('public')->assertExists($attachmentPath);

    $this->withHeader('Authorization', "Bearer {$token}")
        ->deleteJson("/api/emergency/conversation?vehicle_id={$vehicle->id}")
        ->assertOk()
        ->assertJson([
            'hasError' => false,
            'errorCode' => 0,
            'data' => [
                'cleared' => true,
                'vehicle_id' => $vehicle->id,
            ],
        ]);

    $this->assertDatabaseMissing('conversations', ['id' => $conversation->id]);
    Storage::disk('public')->assertMissing($attachmentPath);

    $this->withHeader('Authorization', "Bearer {$token}")
        ->getJson("/api/emergency/conversation?vehicle_id={$vehicle->id}")
        ->assertOk()
        ->assertJson([
            'data' => [
                'message_count' => 0,
                'messages' => [],
            ],
        ]);
});
