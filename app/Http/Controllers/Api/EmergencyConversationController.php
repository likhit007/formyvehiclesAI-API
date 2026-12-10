<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Vehicle;
use App\Services\GeminiEmergencyChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EmergencyConversationController extends Controller
{
    /**
     * Return the signed-in user's saved emergency conversation for a vehicle, or an empty one.
     */
    public function show(Request $request): JsonResponse
    {
        $data = $request->validate([
            'vehicle_id' => ['required', 'integer'],
        ]);

        $user = $request->user();
        $vehicle = $user->vehicles()->find((int) $data['vehicle_id']);

        if (! $vehicle) {
            return $this->apiResponse(true, 404, 'Vehicle not found.', null);
        }

        $conversation = Conversation::query()
            ->where('user_id', $user->id)
            ->where('vehicle_id', $vehicle->id)
            ->first();

        $messages = $conversation ? $this->formatMessagesForResponse($conversation->decodeHistory()) : [];

        return $this->apiResponse(
            false,
            0,
            'Emergency conversation retrieved successfully.',
            [
                'conversation_id' => $conversation?->id,
                'vehicle_id' => $vehicle->id,
                'title' => $conversation?->title,
                'message_count' => $conversation?->message_count ?? 0,
                'messages' => $messages,
            ],
        );
    }

    /**
     * Send a text message, photo, or both to the emergency AI assistant and persist the transcript.
     */
    public function sendMessage(Request $request, GeminiEmergencyChatService $gemini): JsonResponse
    {
        $data = $request->validate([
            'vehicle_id' => ['required', 'integer'],
            'message' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'max:5120'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $userText = isset($data['message']) ? trim($data['message']) : null;
        $photo = $request->file('photo') ?? $request->file('image');

        if (($userText === null || $userText === '') && $photo === null) {
            return response()->json([
                'message' => 'Please provide a message or a photo.',
                'errors' => [
                    'message' => ['Please provide a message or a photo.'],
                ],
            ], 422);
        }

        $user = $request->user();
        $vehicle = $user->vehicles()
            ->with(['vehicleType', 'brand', 'vehicleModel'])
            ->find((int) $data['vehicle_id']);

        if (! $vehicle) {
            return $this->apiResponse(true, 404, 'Vehicle not found.', null);
        }

        $rateKey = "emergency-chat:user:{$user->id}";
        if (RateLimiter::tooManyAttempts($rateKey, 20)) {
            return $this->apiResponse(
                true,
                429,
                'Too many emergency messages sent. Please wait a minute and try again.',
                null,
            );
        }
        RateLimiter::hit($rateKey, 60);

        $conversation = Conversation::query()
            ->where('user_id', $user->id)
            ->where('vehicle_id', $vehicle->id)
            ->first();

        $history = $conversation ? $conversation->decodeHistory() : [];

        $aiReply = $gemini->reply($vehicle, $history, $userText, $photo);
        if ($aiReply === null) {
            return $this->apiResponse(
                true,
                502,
                'Unable to reach emergency AI assistant right now. Please try again.',
                null,
            );
        }

        $attachmentPath = null;
        $attachmentUrl = null;
        if ($photo !== null) {
            $attachmentPath = Storage::disk('public')->putFile(
                "emergency/{$user->id}/{$vehicle->id}",
                $photo,
            );
            if (is_string($attachmentPath)) {
                $attachmentUrl = '/storage/'.ltrim($attachmentPath, '/');
            }
        }

        $now = now()->toIso8601String();

        $userMessage = [
            'id' => (string) Str::uuid(),
            'role' => 'user',
            'text' => $userText !== '' ? $userText : null,
            'attachment_path' => $attachmentPath ?: null,
            'attachment_url' => $attachmentUrl,
            'created_at' => $now,
        ];

        $assistantMessage = [
            'id' => (string) Str::uuid(),
            'role' => 'assistant',
            'text' => $aiReply['message'],
            'structured' => $aiReply,
            'created_at' => $now,
        ];

        $history[] = $userMessage;
        $history[] = $assistantMessage;

        $title = $conversation?->title;
        if ($title === null || $title === '') {
            $title = $userText !== null && $userText !== ''
                ? Str::limit($userText, 80)
                : 'Photo Emergency Check';
        }

        $encodedBlob = Conversation::encodeHistory($history);

        if ($conversation) {
            $conversation->update([
                'title' => $title,
                'message_count' => count($history),
                'history_blob' => $encodedBlob,
            ]);
        } else {
            $conversation = Conversation::create([
                'user_id' => $user->id,
                'vehicle_id' => $vehicle->id,
                'title' => $title,
                'message_count' => count($history),
                'history_blob' => $encodedBlob,
            ]);
        }

        return $this->apiResponse(
            false,
            0,
            'Emergency message processed successfully.',
            [
                'conversation_id' => $conversation->id,
                'vehicle_id' => $vehicle->id,
                'title' => $conversation->title,
                'message_count' => $conversation->message_count,
                'user_message' => $this->stripInternalFields($userMessage),
                'assistant_message' => $this->stripInternalFields($assistantMessage),
                'messages' => $this->formatMessagesForResponse($history),
            ],
        );
    }

    /**
     * Return quick prompts for the + sheet, tailored to the selected vehicle's type and fuel.
     */
    public function quickPrompts(Request $request): JsonResponse
    {
        $data = $request->validate([
            'vehicle_id' => ['nullable', 'integer'],
        ]);

        $vehicle = null;
        if (! empty($data['vehicle_id'])) {
            $vehicle = $request->user()
                ->vehicles()
                ->with('vehicleType')
                ->find((int) $data['vehicle_id']);

            if (! $vehicle) {
                return $this->apiResponse(true, 404, 'Vehicle not found.', null);
            }
        }

        $prompts = $this->buildQuickPromptsForVehicle($vehicle);

        return $this->apiResponse(
            false,
            0,
            'Emergency quick prompts retrieved successfully.',
            [
                'vehicle_id' => $vehicle?->id,
                'prompts' => $prompts,
            ],
        );
    }

    /**
     * Clear the saved conversation and its stored attachments for a vehicle.
     */
    public function destroy(Request $request): JsonResponse
    {
        $data = $request->validate([
            'vehicle_id' => ['required', 'integer'],
        ]);

        $user = $request->user();
        $vehicle = $user->vehicles()->find((int) $data['vehicle_id']);

        if (! $vehicle) {
            return $this->apiResponse(true, 404, 'Vehicle not found.', null);
        }

        $conversation = Conversation::query()
            ->where('user_id', $user->id)
            ->where('vehicle_id', $vehicle->id)
            ->first();

        if ($conversation) {
            foreach ($conversation->decodeHistory() as $message) {
                $path = $message['attachment_path'] ?? null;
                if (is_string($path) && $path !== '') {
                    Storage::disk('public')->delete($path);
                }
            }

            $conversation->delete();
        }

        return $this->apiResponse(
            false,
            0,
            'Emergency conversation cleared successfully.',
            [
                'cleared' => true,
                'vehicle_id' => $vehicle->id,
            ],
        );
    }

    /**
     * @param  array<int, array<string, mixed>>  $messages
     * @return array<int, array<string, mixed>>
     */
    private function formatMessagesForResponse(array $messages): array
    {
        return array_map(
            fn (array $message): array => $this->stripInternalFields($message),
            $messages,
        );
    }

    /**
     * Remove internal storage paths before returning messages to clients.
     *
     * @param  array<string, mixed>  $message
     * @return array<string, mixed>
     */
    private function stripInternalFields(array $message): array
    {
        unset($message['attachment_path']);

        if (isset($message['attachment_url']) && is_string($message['attachment_url'])) {
            $parsedPath = parse_url($message['attachment_url'], PHP_URL_PATH);
            if (is_string($parsedPath) && $parsedPath !== '') {
                $message['attachment_url'] = '/'.ltrim($parsedPath, '/');
            }
        }

        return $message;
    }

    /**
     * @return array<int, array{id: string, title: string, prompt: string, icon: string}>
     */
    private function buildQuickPromptsForVehicle(?Vehicle $vehicle): array
    {
        $typeSlug = strtolower((string) ($vehicle?->vehicleType?->slug ?? $vehicle?->vehicle_type ?? ''));
        $fuelType = strtolower((string) ($vehicle?->fuel_type ?? ''));

        if (str_contains($fuelType, 'electric') || $fuelType === 'ev') {
            return [
                ['id' => 'ev-hv-warning', 'title' => 'HV Battery Warning', 'prompt' => 'High-voltage battery warning light is on', 'icon' => 'battery_alert'],
                ['id' => 'ev-not-charging', 'title' => 'Not Charging', 'prompt' => 'Vehicle is not charging when plugged in', 'icon' => 'ev_station'],
                ['id' => 'ev-limp-mode', 'title' => 'Power Loss / Limp Mode', 'prompt' => 'Sudden drop in power or range', 'icon' => 'speed'],
                ['id' => 'ev-12v-dead', 'title' => '12V Battery Dead', 'prompt' => 'Vehicle is completely unresponsive and won\'t power on', 'icon' => 'battery_0_bar'],
                ['id' => 'ev-flat-tyre', 'title' => 'Flat Tyre / TPMS', 'prompt' => 'Flat tyre or sudden tyre pressure drop', 'icon' => 'tire_repair'],
            ];
        }

        if (str_contains($typeSlug, 'bike') || str_contains($typeSlug, 'scooter') || str_contains($typeSlug, 'two') || str_contains($typeSlug, 'motor')) {
            return [
                ['id' => 'bike-wont-start', 'title' => 'Won\'t Start', 'prompt' => 'Bike won\'t start with self-start or kick', 'icon' => 'power_settings_new'],
                ['id' => 'bike-flat-tyre', 'title' => 'Flat Tyre / Puncture', 'prompt' => 'Rear or front tyre is flat', 'icon' => 'tire_repair'],
                ['id' => 'bike-chain', 'title' => 'Chain Issue', 'prompt' => 'Chain is loose, slipped, or making loud noise', 'icon' => 'link_off'],
                ['id' => 'bike-overheat', 'title' => 'Engine Overheating', 'prompt' => 'Engine feels excessively hot or warning light is on', 'icon' => 'thermostat'],
                ['id' => 'bike-brake', 'title' => 'Brake Problem', 'prompt' => 'Brakes feel weak or making grinding noise', 'icon' => 'warning'],
            ];
        }

        return [
            ['id' => 'car-warning-light', 'title' => 'Warning Light', 'prompt' => 'Yellow check engine warning light is on', 'icon' => 'warning'],
            ['id' => 'car-wont-start', 'title' => 'Won\'t Start', 'prompt' => 'Car won\'t start / battery seems dead', 'icon' => 'battery_alert'],
            ['id' => 'car-overheating', 'title' => 'Overheating', 'prompt' => 'Engine temperature is high or steam from bonnet', 'icon' => 'thermostat'],
            ['id' => 'car-flat-tyre', 'title' => 'Flat Tyre', 'prompt' => 'I have a flat tyre on the road', 'icon' => 'tire_repair'],
            ['id' => 'car-brake-issue', 'title' => 'Brake Issue', 'prompt' => 'Brake pedal feels spongy or making noise', 'icon' => 'car_crash'],
        ];
    }
}
