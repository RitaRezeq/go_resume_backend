<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Modules\Admin\app\Http\ReportRequest;
use Modules\Admin\app\Http\Resources\reportResource;
use Modules\Admin\app\Models\Report;
use Spatie\QueryBuilder\QueryBuilder;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $columns = Schema::getColumnListing('reports');
        $reports = QueryBuilder::for(Report::class)
            ->allowedFilters([
                ...$columns,
            ])
            ->allowedSorts([
                ...$columns
            ])
            ->paginate($request->items_per_page);
        return apiResponse(
            'All reports',
            ReportResource::collection($reports)
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ReportRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['reporter_id'] = auth()->user()->id;
        $report = Report::firstOrCreate($data);
        return apiResponse(
            'report added successfully',
            new reportResource($report),
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Report $report)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Report $report)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Report $report)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Report $report)
    {
        //
    }
}
