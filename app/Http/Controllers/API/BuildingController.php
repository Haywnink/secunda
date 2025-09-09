<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Building;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(name="Buildings")
 */
class BuildingController extends Controller
{
    /**
     * @OA\Get(path="/api/buildings", tags={"Buildings"}, security={{"api_key":{}}},
     *   @OA\Response(response=200, description="OK"))
     */
    public function index()
    {
        return response()->json(
            Building::query()->withCount('organizations')->paginate(50)
        );
    }
}
