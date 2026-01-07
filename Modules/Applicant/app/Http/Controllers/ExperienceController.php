<?php

namespace Modules\Applicant\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Modules\Applicant\app\Http\Requests\AddExperienceRequest;
use Modules\Applicant\app\Http\Requests\UpdateExperienceRequest;
use Modules\Applicant\app\Http\Resources\ExperienceResource;
use Modules\Applicant\app\Models\Experience;
use Spatie\QueryBuilder\QueryBuilder;

class ExperienceController extends Controller
{
    public function applicantExperiences(Request $request): JsonResponse
    {
        $applicant = auth()->user()->applicant->id;
        $columns = Schema::getColumnListing('experiences');
        $experiences = QueryBuilder::for(Experience::class)
            ->where('applicant_id', $applicant)
            ->allowedFilters([
                ...$columns
            ])
            ->allowedSorts([
                ...$columns
            ])
            ->paginate($request->items_per_page);
        return apiResponse(
            'All applicant experiences',
            ExperienceResource::collection($experiences)
        );
    }

    public function show(Experience $experience): JsonResponse
    {
        return apiResponse(
            'experience details',
            new ExperienceResource($experience)
        );
    }

    public function store(AddExperienceRequest $request): JsonResponse
    {
        $data = $request->validated();
        $experience = Experience::create($data + array('applicant_id' => auth()->user()->applicant->id));
        return apiResponse(
            'Experience added successfully',
            new ExperienceResource($experience),
            201
        );
    }


    public function update(UpdateExperienceRequest $request, Experience $experience): JsonResponse
    {
        $data = $request->validated();
        $experience->update(array_filter($data));
        return apiResponse(
            'Experience updated successfully',
            new ExperienceResource($experience),
        );
    }

    public function destroy(Experience $experience): JsonResponse
    {
        $experience->delete();
        return apiResponse('Experience deleted successfully');
    }
}
