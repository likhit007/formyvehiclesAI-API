<?php

namespace App\Services;

use App\Models\VehicleWork;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class GeminiVehicleWorkDescriptionService
{
    private const PRIMARY_ENDPOINT = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash:generateContent';

    private const FALLBACK_ENDPOINT = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent';

    /**
     * Generate practical maintenance bullet points for a vehicle work via Gemini.
     *
     * @return array<int, string>|null
     */
    public function generate(VehicleWork $work): ?array
    {
        $apiKey = (string) config('services.gemini.api_key', '');
        if ($apiKey === '') {
            Log::warning('Gemini API key is not configured.');

            return null;
        }

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        [
                            'text' => $this->buildPrompt($work),
                        ],
                    ],
                ],
            ],
            'generationConfig' => [
                'responseMimeType' => 'application/json',
                'temperature' => 0.4,
            ],
        ];

        $response = $this->postToGemini(self::PRIMARY_ENDPOINT, $apiKey, $payload);

        if ($response === null || in_array($response->status(), [429, 503], true)) {
            $response = $this->postToGemini(self::FALLBACK_ENDPOINT, $apiKey, $payload);
        }

        if ($response === null || ! $response->successful()) {
            Log::warning('Gemini API request failed.', [
                'vehicle_work_id' => $work->id,
                'status' => $response?->status(),
            ]);

            return null;
        }

        return $this->parseBullets($response->json());
    }

    /**
     * Send a request to the given Gemini endpoint.
     *
     * @param  array<string, mixed>  $payload
     */
    private function postToGemini(string $endpoint, string $apiKey, array $payload): ?Response
    {
        try {
            return Http::connectTimeout(5)
                ->timeout(15)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'X-goog-api-key' => $apiKey,
                ])
                ->post($endpoint, $payload);
        } catch (Throwable $exception) {
            Log::warning('Gemini API connection error.', [
                'endpoint' => $endpoint,
                'message' => $exception->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Build the prompt describing the vehicle and maintenance status.
     */
    private function buildPrompt(VehicleWork $work): string
    {
        $vehicle = $work->vehicle;
        $year = $vehicle?->year ? (string) $vehicle->year : 'Unknown year';
        $brand = $vehicle?->brand?->name ?? 'Unknown brand';
        $model = $vehicle?->model_name ?? $vehicle?->vehicleModel?->name ?? 'Unknown model';
        $fuelType = $vehicle?->fuel_type ?? 'Unknown fuel type';
        $gearType = $vehicle?->gear_type ?? 'Unknown gear type';
        $typeName = $work->type?->name ?? 'Maintenance';
        $statusLabel = ((int) $work->status === 1) ? 'Completed' : 'Pending';

        return "You are a vehicle maintenance assistant. Given this vehicle ({$year} {$brand} {$model}, {$fuelType}, {$gearType}) and vehicle work \"{$work->title}\" (type: {$typeName}, status: {$statusLabel}), return ONLY a JSON array of practical bullet strings explaining what this status means and what action the owner should take.";
    }

    /**
     * Parse and validate the Gemini response into an array of non-empty strings.
     *
     * @return array<int, string>|null
     */
    private function parseBullets(mixed $responseData): ?array
    {
        $text = data_get($responseData, 'candidates.0.content.parts.0.text');

        if (! is_string($text) || trim($text) === '') {
            return null;
        }

        $cleaned = trim($text);
        if (preg_match('/^```(?:json)?\s*(.*?)\s*```$/is', $cleaned, $matches) === 1) {
            $cleaned = trim($matches[1]);
        }

        $decoded = json_decode($cleaned, true);

        if (! is_array($decoded) || ! array_is_list($decoded)) {
            return null;
        }

        $bullets = [];
        foreach ($decoded as $item) {
            if (! is_string($item)) {
                continue;
            }

            $trimmed = trim($item);
            if ($trimmed !== '') {
                $bullets[] = $trimmed;
            }
        }

        return $bullets !== [] ? $bullets : null;
    }
}
