<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(name="Activities")
 */
class ActivityController extends Controller
{
    /**
     * @OA\Get(path="/api/activities/{activity}/organizations", tags={"Activities"}, security={{"api_key":{}}},
     *   @OA\Parameter(name="activity", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="OK"))
     */
    public function organizationsByActivity(Activity $activity)
    {
        $activity->load('children.children');
        $ids = $activity->collectDescendantIds(maxDepth: 3);

        $orgs = $activity->organizations()
            ->with(['building', 'phones', 'activities'])
            ->orWhereHas('activities', fn($q) => $q->whereIn('activities.id', $ids))
            ->paginate(20);

        return response()->json($orgs);
    }
}
