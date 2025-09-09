<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(name="Organizations")
 */
class OrganizationController extends Controller
{
    /**
     * @OA\Get(
     *   path="/api/organizations",
     *   summary="List organizations with filters",
     *   tags={"Organizations"},
     *   security={{"api_key":{}}},
     *   @OA\Parameter(name="building_id", in="query", @OA\Schema(type="integer")),
     *   @OA\Parameter(name="activity", in="query", @OA\Schema(type="string", description="ID, slug или имя вида деятельности")),
     *   @OA\Parameter(name="recursive", in="query", @OA\Schema(type="boolean", default=true), description="Включать дочерние до 3-го уровня"),
     *   @OA\Response(response=200, description="OK")
     * )
     */
    public function index(Request $request): \Illuminate\Http\JsonResponse
    {
        $query = Organization::query()->with(['building', 'phones', 'activities']);

        // Фильтр по зданию
        if ($request->filled('building_id')) {
            $query->where('building_id', (int) $request->input('building_id'));
        }

        // Фильтр по деятельности (id | slug | name) + рекурсивно
        if ($request->filled('activity')) {
            $term = $request->query('activity');
            $recursive = $request->boolean('recursive', true);

            // 1) по id
            $activity = is_numeric($term) ? Activity::find((int) $term) : null;

            // 2) по slug (если колонка существует)
            if (!$activity && Schema::hasColumn('activities', 'slug')) {
                $activity = Activity::where('slug', $term)->first();
            }

            // 3) по имени (точное совпадение)
            if (!$activity) {
                $activity = Activity::where('name', $term)->first();
            }

            if ($activity) {
                // Собираем id самой и её потомков до depth <= 3 (если нужно рекурсивно)
                $ids = [$activity->id];

                if ($recursive) {
                    $activity->load('children.children');
                    $ids = $activity->collectDescendantIds(maxDepth: 3);
                }

                $query->whereHas('activities', fn ($q) => $q->whereIn('activities.id', $ids));
            } else {
                // если ничего не найдено — пустой результат
                $query->whereRaw('1=0');
            }
        }

        return response()->json($query->paginate(20));
    }

    /**
     * @OA\Get(path="/api/organizations/{id}", tags={"Organizations"}, security={{"api_key":{}}},
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="OK"))
     */
    public function show(int $id)
    {
        $organization = Organization::with(['building', 'phones', 'activities'])->findOrFail($id);
        return response()->json($organization);
    }

    /**
     * @OA\Get(path="/api/organizations/search", tags={"Organizations"}, security={{"api_key":{}}},
     *   @OA\Parameter(name="q", in="query", @OA\Schema(type="string")),
     *   @OA\Response(response=200, description="OK"))
     */
    public function searchByName(Request $request): \Illuminate\Http\JsonResponse
    {
        $term = $request->string('q', '')->toString();

        $organizations = Organization::with(['building', 'phones'])
            ->when($term !== '', fn ($q) => $q->searchByName($term))
            ->paginate(20);

        return response()->json($organizations);
    }

    /**
     * @OA\Get(path="/api/organizations/near", tags={"Organizations"}, security={{"api_key":{}}},
     *   @OA\Parameter(name="lat", in="query", @OA\Schema(type="number", format="float")),
     *   @OA\Parameter(name="lng", in="query", @OA\Schema(type="number", format="float")),
     *   @OA\Parameter(name="radius_km", in="query", @OA\Schema(type="number", format="float")),
     *   @OA\Parameter(name="min_lat", in="query", @OA\Schema(type="number", format="float")),
     *   @OA\Parameter(name="max_lat", in="query", @OA\Schema(type="number", format="float")),
     *   @OA\Parameter(name="min_lng", in="query", @OA\Schema(type="number", format="float")),
     *   @OA\Parameter(name="max_lng", in="query", @OA\Schema(type="number", format="float")),
     *   @OA\Response(response=200, description="OK"))
     */
    public function nearby(Request $request)
    {
        $lat = (float) $request->input('lat');
        $lng = (float) $request->input('lng');
        $radiusKm = (float) $request->input('radius_km', 1);

        $minLat = $request->input('min_lat');
        $maxLat = $request->input('max_lat');
        $minLng = $request->input('min_lng');
        $maxLng = $request->input('max_lng');

        $orgs = Organization::query()->with(['building', 'phones'])
            ->when(
                $minLat !== null && $maxLat !== null && $minLng !== null && $maxLng !== null,
                function ($q) use ($minLat, $maxLat, $minLng, $maxLng) {
                    $q->whereHas('building', function ($b) use ($minLat, $maxLat, $minLng, $maxLng) {
                        $b->whereBetween('latitude', [(float) $minLat, (float) $maxLat])
                            ->whereBetween('longitude', [(float) $minLng, (float) $maxLng]);
                    });
                },
                function ($q) use ($lat, $lng, $radiusKm) {
                    if (!($lat || $lng)) {
                        return $q;
                    }
                    $earthRadius = 6371; // km
                    $q->whereHas('building', function ($b) use ($lat, $lng, $radiusKm, $earthRadius) {
                        $b->whereRaw(
                            '(? * acos( cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)) )) <= ?',
                            [$earthRadius, $lat, $lng, $lat, $radiusKm]
                        );
                    });
                }
            )
            ->paginate(20);

        return response()->json($orgs);
    }
}
