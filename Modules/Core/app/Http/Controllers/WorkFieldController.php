<?php

namespace Modules\Core\app\Http\Controllers;

use App\Actions\UpdateImageAction;
use App\Actions\UploadImageAction;
use App\Http\Controllers\Controller;
use Modules\Core\app\Http\Resources\WorkFieldResource;
use Modules\Core\app\Models\WorkField;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Spatie\QueryBuilder\QueryBuilder;

class WorkFieldController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $columns = Schema::getColumnListing('work_fields');
        $work_fields = QueryBuilder::for(WorkField::class)
            ->allowedFilters([
                ...$columns
            ])
            ->allowedSorts([
                ...$columns
            ])
            ->paginate($request->items_per_page);
        return apiResponse(
            'All work fields',
            WorkFieldResource::collection($work_fields),
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'unique:work_fields'],
            'icon' => ['required', 'mimes:svg'],
        ]);
        $data['icon'] = UploadImageAction::execute($data['icon'], 'work_fields');
        $work_field = WorkField::create($data);
        return apiResponse(
            'work field added successfully',
            new WorkFieldResource($work_field),
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(WorkField $work_field): JsonResponse
    {
        return apiResponse(
            'work field details',
            new WorkFieldResource($work_field),
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WorkField $work_field): JsonResponse
    {
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'unique:work_fields'],
            'icon' => ['sometimes', 'mimes:svg'],
        ]);
        if (isset($data['icon']))
            $data['icon'] = UpdateImageAction::execute($data, 'icon', $work_field->icon, 'work_fields');
        $work_field->update(array_filter($data));
        return apiResponse(
            'work field updated successfully',
            new WorkFieldResource($work_field),
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WorkField $work_field): JsonResponse
    {
        $work_field->delete();
        return apiResponse('work field deleted successfully');
    }
}
