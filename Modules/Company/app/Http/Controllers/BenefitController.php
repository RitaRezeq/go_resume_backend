<?php

namespace Modules\Company\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Modules\Company\app\Http\Requests\AddBenefitRequest;
use Modules\Company\app\Http\Requests\UpdateBenefitRequest;
use Modules\Company\app\Http\Resources\BenefitResource;
use Modules\Company\app\Models\Benefit;
use Modules\Company\app\Models\JobVacancy;
use Spatie\QueryBuilder\QueryBuilder;

class BenefitController extends Controller
{

    public function index(Request $request): JsonResponse
    {
        $columns = Schema::getColumnListing('benefits');
        $benefits = QueryBuilder::for(Benefit::class)
            ->allowedFilters([
                ...$columns
            ])
            ->paginate($request->items_per_page);
        return apiResponse(
            'All benefits',
            BenefitResource::collection($benefits)
        );
    }

    public function show(Benefit $benefit): JsonResponse
    {
        return apiResponse(
            'Benefit details',
            new BenefitResource($benefit)
        );
    }

    public function store(AddBenefitRequest $request, JobVacancy $job_vacancy): JsonResponse
    {
        $data = $request->validated();
        $benefit = Benefit::create($data);
        return apiResponse(
            'Benefit added successfully',
            new BenefitResource($benefit),
            201
        );
    }

    public function update(UpdateBenefitRequest $request, Benefit $benefit): JsonResponse
    {
        $data = $request->validated();
        $benefit->update(array_filter($data));
        return apiResponse(
            'Benefit updated successfully',
            new BenefitResource($benefit),
        );
    }

    public function destroy(Benefit $benefit): JsonResponse
    {
        $benefit->delete();
        return apiResponse('Benefit deleted successfully');
    }

    public function getJobBenefits(Request $request, JobVacancy $job_vacancy): JsonResponse
    {
        $benefits = $job_vacancy->benefits()->paginate($request->items_per_page);
        return apiResponse(
            'all job benefits',
            BenefitResource::collection($benefits)
        );
    }
}
