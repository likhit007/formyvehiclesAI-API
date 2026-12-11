<?php

namespace Database\Seeders;

use App\Models\VehicleModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class VehicleModelImageSeeder extends Seeder
{
    /**
     * Fetch missing vehicle model image URLs from Serper Google Images API and update the table.
     */
    public function run(): void
    {
        $apiKey = (string) config('services.serper.api_key', '');
        if ($apiKey === '') {
            $this->command?->warn('SERPER_API_KEY is not configured. Skipping VehicleModelImageSeeder.');

            return;
        }

        $models = VehicleModel::query()
            ->with('brand')
            ->where(function ($query): void {
                $query->whereNull('image_url')->orWhere('image_url', '');
            })
            ->get();

        if ($models->isEmpty()) {
            $this->command?->info('All vehicle models already have image_url populated.');

            return;
        }

        $updated = 0;

        foreach ($models as $vehicleModel) {
            $brandName = $vehicleModel->brand?->name ?? '';
            $searchBrand = $brandName === 'Maruthi Suzuki' ? 'Maruti Suzuki' : $brandName;
            $query = trim("{$searchBrand} {$vehicleModel->name} white background");

            $response = Http::connectTimeout(5)
                ->timeout(15)
                ->withHeaders([
                    'X-API-KEY' => $apiKey,
                    'Content-Type' => 'application/json',
                ])
                ->post('https://google.serper.dev/images', [
                    'q' => $query,
                    'gl' => 'in',
                    'num' => 1,
                ]);

            if (! $response->successful()) {
                $this->command?->warn("Failed for {$brandName} {$vehicleModel->name}: HTTP {$response->status()}");

                continue;
            }

            $imageUrl = $response->json('images.0.imageUrl');
            if (is_string($imageUrl) && trim($imageUrl) !== '') {
                $vehicleModel->update(['image_url' => trim($imageUrl)]);
                $updated++;
            }
        }

        $this->command?->info("VehicleModelImageSeeder updated {$updated} vehicle models.");
    }
}
