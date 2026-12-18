<?php

namespace App\Http\Controllers\Api;

use App\Enums\BannerType;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\EmergencyService;
use App\Models\OtherService;
use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OthersController extends Controller
{
    /**
     * Return active top carousel banners and nullable mid-screen promo banner.
     */
    public function banners(): JsonResponse
    {
        $banners = Banner::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'type', 'url']);

        $topBanners = $banners
            ->where('type', BannerType::Top)
            ->values()
            ->map(fn (Banner $banner): array => [
                'id' => $banner->id,
                'url' => $banner->url,
            ]);

        $promoBannerModel = $banners->firstWhere('type', BannerType::Promo);
        $promoBanner = $promoBannerModel !== null
            ? [
                'id' => $promoBannerModel->id,
                'url' => $promoBannerModel->url,
            ]
            : null;

        return $this->apiResponse(false, 0, 'Success', [
            'top_banners' => $topBanners,
            'promo_banner' => $promoBanner,
        ]);
    }

    /**
     * Return paginated active emergency services.
     */
    public function emergencyServices(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'page' => ['nullable', 'integer', 'min:1'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $page = (int) ($validated['page'] ?? 1);
        $limit = (int) ($validated['limit'] ?? 6);

        $paginator = EmergencyService::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate($limit, ['id', 'title', 'icon_url'], 'page', $page);

        $items = collect($paginator->items())->map(fn (EmergencyService $service): array => [
            'id' => $service->id,
            'title' => $service->title,
            'icon_url' => $service->icon_url,
        ]);

        return $this->apiResponse(false, 0, 'Success', [
            'title' => 'Emergency Services',
            'current_page' => $paginator->currentPage(),
            'total_pages' => $paginator->lastPage(),
            'total_count' => $paginator->total(),
            'items' => $items,
        ]);
    }

    /**
     * Return paginated active service categories and their services.
     */
    public function services(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'page' => ['nullable', 'integer', 'min:1'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $page = (int) ($validated['page'] ?? 1);
        $limit = (int) ($validated['limit'] ?? 10);
        $search = isset($validated['search']) ? trim((string) $validated['search']) : null;
        $search = $search !== '' ? $search : null;

        $serviceFilter = function (Builder $query) use ($search): void {
            $query->where('is_active', true);

            if ($search !== null) {
                $query->where('title', 'like', "%{$search}%");
            }
        };

        $query = ServiceCategory::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->withCount(['services as total_count' => $serviceFilter])
            ->with(['services' => function (HasMany $query) use ($serviceFilter): void {
                $serviceFilter($query->getQuery());
                $query->orderBy('sort_order')
                    ->orderBy('id')
                    ->select(['id', 'service_category_id', 'title', 'image_url']);
            }]);

        if ($search !== null) {
            $query->whereHas('services', $serviceFilter);
        }

        $paginator = $query->paginate($limit, ['*'], 'page', $page);

        $sections = collect($paginator->items())->map(fn (ServiceCategory $category): array => [
            'id' => $category->slug,
            'title' => $category->title,
            'total_count' => (int) $category->total_count,
            'items' => $category->services->map(fn (OtherService $service): array => [
                'id' => $service->id,
                'title' => $service->title,
                'image_url' => $service->image_url,
            ])->values(),
        ]);

        return $this->apiResponse(false, 0, 'Success', [
            'current_page' => $paginator->currentPage(),
            'total_pages' => $paginator->lastPage(),
            'total_count' => $paginator->total(),
            'sections' => $sections,
        ]);
    }
}
