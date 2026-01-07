<?php

namespace Modules\Applicant\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Modules\Applicant\app\Http\Requests\AddEducationRequest;
use Modules\Applicant\app\Http\Requests\UpdateEducationRequest;
use Modules\Applicant\app\Http\Resources\EducationResource;
use Modules\Applicant\app\Models\Education;
use Spatie\QueryBuilder\QueryBuilder;

class EducationController extends Controller
{
    public function applicantEducations(Request $request): JsonResponse
    {
        $applicant = auth()->user()->applicant->id;
        $columns = Schema::getColumnListing('educations');
        $educations = QueryBuilder::for(Education::class)
            ->where('applicant_id', $applicant)
            ->allowedFilters([
                ...$columns
            ])
            ->allowedSorts([
                ...$columns
            ])
            ->paginate($request->items_per_page);
        return apiResponse(
            'All applicant education',
            EducationResource::collection($educations)
        );
    }

    public function show(Education $education): JsonResponse
    {
        return apiResponse(
            'education details',
            new EducationResource($education)
        );
    }

    public function store(AddEducationRequest $request): JsonResponse
    {
        $data = $request->validated();
        $education = Education::create($data + array('applicant_id' => auth()->user()->applicant->id));
        return apiResponse(
            'Education added successfully',
            new EducationResource($education),
            201
        );
    }

    public function update(UpdateEducationRequest $request, Education $education): JsonResponse
    {
        $data = $request->validated();
        $education->update(array_filter($data));
        return apiResponse(
            'Education updated successfully',
            new EducationResource($education),
        );
    }

    public function destroy(Education $education): JsonResponse
    {
        $education->delete();
        return apiResponse('Education deleted successfully');
    }

}
