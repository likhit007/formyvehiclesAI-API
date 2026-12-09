<?php

namespace App\Http\Controllers\Api;

use App\Enums\VehicleWorkCycle;
use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\VehicleWork;
use App\Models\VehicleWorkType;
use App\Rules\ValidServiceTitle;
use App\Services\GeminiVehicleWorkDescriptionService;
use App\Services\ServiceTitleValidator;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;

class VehicleWorkController extends Controller
{
    /**
     * Display a listing of vehicle works for the user or a specific vehicle.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = VehicleWork::query()
            ->when($user, function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->with([
                'vehicle:id,registration_number,model_name',
                'workType:id,name,slug,icon',
            ]);

        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', (int) $request->input('vehicle_id'));
        }

        $works = $query->latest('id')->get();

        return $this->apiResponse(false, 0, 'Vehicle works retrieved successfully.', $works);
    }

    /**
     * Store details of work to be done regarding a vehicle.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150', new ValidServiceTitle],
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
            'type_id' => ['required', 'integer', 'exists:vehicle_work_types,id'],
            'date' => ['required', 'string', 'date_format:d-m-Y,j-n-Y'],
            'cycle' => ['required', 'integer', Rule::enum(VehicleWorkCycle::class)],
        ]);

        $user = $request->user();
        $vehicle = $user
            ? $user->vehicles()->find($data['vehicle_id'])
            : Vehicle::find($data['vehicle_id']);

        if (! $vehicle) {
            return $this->apiResponse(
                true,
                404,
                'Vehicle not found.',
                [
                    'isSuccess' => false,
                    'statusMessage' => 'Vehicle not found or does not belong to the authenticated user.',
                ],
            );
        }

        try {
            $workDate = Carbon::createFromFormat('d-m-Y', $data['date'])->format('Y-m-d');
        } catch (\Throwable) {
            $workDate = Carbon::parse($data['date'])->format('Y-m-d');
        }

        VehicleWork::create([
            'user_id' => $vehicle->user_id,
            'vehicle_id' => $vehicle->id,
            'type_id' => (int) $data['type_id'],
            'title' => trim($data['title']),
            'date' => $workDate,
            'cycle' => (int) $data['cycle'],
            'status' => 0,
        ]);

        return $this->apiResponse(
            false,
            0,
            'Vehicle work details added successfully.',
            [
                'isSuccess' => true,
                'statusMessage' => 'Vehicle work details added successfully.',
            ],
        );
    }

    /**
     * Return list of active vehicle work types.
     */
    public function types(Request $request): JsonResponse
    {
        $query = VehicleWorkType::query()
            ->where('is_active', true)
            ->select(['id', 'name', 'slug', 'icon']);

        if ($request->filled('search')) {
            $search = (string) $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $workTypes = $query->orderBy('id')->get();

        return $this->apiResponse(false, 0, 'Vehicle work types retrieved successfully.', $workTypes);
    }

    /**
     * Return vehicle info types with static response.
     */
    public function infoTypes(): JsonResponse
    {
        return $this->apiResponse(
            false,
            0,
            'Vehicle info types retrieved successfully.',
            [
                'types' => [
                    [
                        'id' => 1,
                        'name' => 'Alert',
                    ],
                ],
            ],
        );
    }

    /**
     * Return list of added vehicle works.
     * Filter by vehicle id if provided; if null, return all vehicle works for the user.
     */
    public function infoList(Request $request): JsonResponse
    {
        $request->validate([
            'id' => ['nullable', 'integer'],
            'vehicle_id' => ['nullable', 'integer'],
        ]);

        $vehicleId = $request->input('id') ?? $request->input('vehicle_id');
        $user = $request->user();

        if (! empty($vehicleId)) {
            $vehicle = $user->vehicles()->find($vehicleId);

            if (! $vehicle) {
                return $this->apiResponse(
                    true,
                    404,
                    'Vehicle not found.',
                    [
                        'status' => [],
                    ],
                );
            }
        }

        $works = $user->vehicleWorks()
            ->when(! empty($vehicleId), function ($q) use ($vehicleId) {
                $q->where('vehicle_id', $vehicleId);
            })
            ->with('type')
            ->latest('id')
            ->get();

        $status = $works->map(function (VehicleWork $work) {
            return [
                'id' => $work->id,
                'vehicle_id' => $work->vehicle_id,
                'type' => $work->type ? [
                    'id' => $work->type->id,
                    'name' => $work->type->name,
                    'slug' => $work->type->slug,
                    'icon' => $work->type->icon,
                ] : null,
                'title' => $work->title,
                'date' => $work->date ? $work->date->format('d-m-Y') : '',
                'cycle' => $work->cycle instanceof VehicleWorkCycle ? $work->cycle->value : (int) $work->cycle,
                'status' => (int) ($work->status ?? 0),
            ];
        })->values()->all();

        return $this->apiResponse(
            false,
            0,
            'Vehicle work info list retrieved successfully.',
            [
                'status' => $status,
            ],
        );
    }

    /**
     * Return details for a vehicle work with lazy Gemini AI description caching.
     */
    public function infoDetails(Request $request, GeminiVehicleWorkDescriptionService $geminiService): JsonResponse
    {
        $data = $request->validate([
            'id' => ['required', 'integer'],
        ]);

        $user = $request->user();
        $work = $user
            ->vehicleWorks()
            ->with([
                'type',
                'vehicle.brand',
                'vehicle.vehicleModel',
            ])
            ->find((int) $data['id']);

        if (! $work) {
            return $this->apiResponse(
                true,
                404,
                'Vehicle work not found.',
                null,
            );
        }

        $currentVersion = (int) config('services.gemini.description_version', 1);

        if (
            $work->description_status === VehicleWork::DESCRIPTION_STATUS_GENERATED
            && is_array($work->description)
            && $work->description !== []
            && (int) ($work->description_version ?? 0) === $currentVersion
        ) {
            return $this->formatInfoDetailsResponse($work, null);
        }

        if (
            $work->description_status === VehicleWork::DESCRIPTION_STATUS_SKIPPED
            && (int) ($work->description_version ?? 0) === $currentVersion
        ) {
            return $this->formatInfoDetailsResponse(
                $work,
                $work->description_skip_reason ?? 'Service title is not eligible for AI description generation.',
            );
        }

        $validation = ServiceTitleValidator::validateServiceTitle(
            (string) $work->title,
            $work->type?->slug,
        );

        if (! $validation['valid']) {
            $work->update([
                'description' => null,
                'description_status' => VehicleWork::DESCRIPTION_STATUS_SKIPPED,
                'description_skip_reason' => $validation['reason'],
                'description_version' => $currentVersion,
            ]);

            return $this->formatInfoDetailsResponse($work, $validation['reason']);
        }

        $cooldownSeconds = max(0, (int) config('services.gemini.retry_cooldown_seconds', 60));
        if (
            $work->description_status === VehicleWork::DESCRIPTION_STATUS_FAILED
            && $work->description_last_attempt_at !== null
            && $work->description_last_attempt_at->diffInSeconds(now()) < $cooldownSeconds
        ) {
            return $this->formatInfoDetailsResponse(
                $work,
                'AI description generation is temporarily unavailable. Please try again shortly.',
            );
        }

        $rateLimitKey = "gemini-info-details:user:{$user->id}";
        $maxAttempts = max(1, (int) config('services.gemini.rate_limit_per_minute', 10));

        if (RateLimiter::tooManyAttempts($rateLimitKey, $maxAttempts)) {
            return $this->formatInfoDetailsResponse(
                $work,
                'Too many AI description requests. Please try again in a minute.',
            );
        }

        $lockTtl = max(5, (int) config('services.gemini.lock_ttl_seconds', 30));
        $lock = Cache::lock("vehicle-work:generate-description:{$work->id}", $lockTtl);

        if (! $lock->get()) {
            return $this->formatInfoDetailsResponse(
                $work,
                'AI description generation is already in progress. Please refresh shortly.',
            );
        }

        try {
            $work->refresh();
            $work->load(['type', 'vehicle.brand', 'vehicle.vehicleModel']);

            if (
                $work->description_status === VehicleWork::DESCRIPTION_STATUS_GENERATED
                && is_array($work->description)
                && $work->description !== []
                && (int) ($work->description_version ?? 0) === $currentVersion
            ) {
                return $this->formatInfoDetailsResponse($work, null);
            }

            RateLimiter::hit($rateLimitKey, 60);

            $snapshot = [
                'title' => $work->title,
                'type_id' => $work->type_id,
                'date' => $work->date?->format('Y-m-d'),
                'vehicle_id' => $work->vehicle_id,
            ];

            $work->update([
                'description_status' => VehicleWork::DESCRIPTION_STATUS_GENERATING,
                'description_last_attempt_at' => now(),
            ]);

            $generated = $geminiService->generate($work);

            $fresh = $work->fresh(['type', 'vehicle.brand', 'vehicle.vehicleModel']);
            if (! $fresh) {
                return $this->apiResponse(true, 404, 'Vehicle work not found.', null);
            }

            $wasEditedDuringGeneration = $fresh->title !== $snapshot['title']
                || (int) $fresh->type_id !== (int) $snapshot['type_id']
                || $fresh->date?->format('Y-m-d') !== $snapshot['date']
                || (int) $fresh->vehicle_id !== (int) $snapshot['vehicle_id'];

            if ($wasEditedDuringGeneration) {
                return $this->formatInfoDetailsResponse(
                    $fresh,
                    'Service details were updated. Please refresh to generate an updated description.',
                );
            }

            if ($generated === null) {
                $fresh->update([
                    'description' => null,
                    'description_status' => VehicleWork::DESCRIPTION_STATUS_FAILED,
                    'description_last_attempt_at' => now(),
                ]);

                return $this->formatInfoDetailsResponse(
                    $fresh,
                    'Unable to generate AI description right now. Your service details are still available.',
                );
            }

            $fresh->update([
                'description' => $generated,
                'description_status' => VehicleWork::DESCRIPTION_STATUS_GENERATED,
                'description_skip_reason' => null,
                'description_generated_at' => now(),
                'description_version' => $currentVersion,
            ]);

            return $this->formatInfoDetailsResponse($fresh, null);
        } finally {
            $lock->release();
        }
    }

    /**
     * Format the standardized response for vehicle work info details.
     */
    private function formatInfoDetailsResponse(VehicleWork $work, ?string $descriptionMessage): JsonResponse
    {
        $vehicle = $work->vehicle;

        return $this->apiResponse(
            false,
            0,
            'Vehicle work details retrieved successfully.',
            [
                'id' => $work->id,
                'vehicle_id' => $work->vehicle_id,
                'type' => $work->type ? [
                    'id' => $work->type->id,
                    'name' => $work->type->name,
                    'slug' => $work->type->slug,
                    'icon' => $work->type->icon,
                ] : null,
                'title' => $work->title,
                'date' => $work->date ? $work->date->format('Y-m-d') : '',
                'vehicle_model' => $vehicle?->model_name ?? $vehicle?->vehicleModel?->name ?? '',
                'vehicle_name' => $vehicle?->registration_number ?? '',
                'reminder_time' => null,
                'is_reminder_enabled' => false,
                'cycle' => $work->cycle instanceof VehicleWorkCycle ? $work->cycle->value : (int) $work->cycle,
                'status' => (int) ($work->status ?? 0),
                'description_status' => $work->description_status ?? VehicleWork::DESCRIPTION_STATUS_PENDING,
                'description_message' => $descriptionMessage,
                'description' => is_array($work->description) && $work->description !== [] ? $work->description : null,
            ],
        );
    }

    /**
     * Update the status of a vehicle work (defaults to 1 / completed).
     */
    public function updateStatus(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id' => ['required_without:work_id', 'nullable', 'integer'],
            'work_id' => ['required_without:id', 'nullable', 'integer'],
            'status' => ['nullable', 'integer', Rule::in([0, 1])],
        ]);

        $workId = $data['id'] ?? $data['work_id'];
        $status = isset($data['status']) ? (int) $data['status'] : 1;

        $work = $request->user()->vehicleWorks()->find($workId);

        if (! $work) {
            return $this->apiResponse(
                true,
                404,
                'Vehicle work not found.',
                [
                    'isSuccess' => false,
                    'statusMessage' => 'Vehicle work not found or does not belong to the authenticated user.',
                ],
            );
        }

        $work->update([
            'status' => $status,
        ]);

        return $this->apiResponse(
            false,
            0,
            'Vehicle work status updated successfully.',
            [
                'isSuccess' => true,
                'statusMessage' => 'Vehicle work status updated successfully.',
                'id' => $work->id,
                'status' => (int) $work->status,
            ],
        );
    }
}
