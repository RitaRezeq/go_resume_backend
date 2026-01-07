<?php

namespace Modules\Admin\app\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Admin\app\Models\Ad;
use Spatie\QueryBuilder\QueryBuilder;
use Modules\Admin\app\Http\Resources\AdResource;

class AdController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $columns = Schema::getColumnListing('ads');
        $ads = QueryBuilder::for(Ad::class)
            ->allowedFilters([
                ...$columns,
            ])
            ->allowedSorts([
                ...$columns
            ])
            ->paginate($request->items_per_page);
        return apiResponse(
            'All ads',
            AdResource::collection($ads)
        );
    }
}
