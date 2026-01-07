<?php

namespace Modules\Company\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Modules\Company\app\Http\Requests\AddPolicyRequest;
use Modules\Company\app\Http\Requests\UpdatePolicyRequest;
use Modules\Company\app\Http\Resources\PolicyResource;
use Modules\Company\app\Models\Policy;
use Spatie\QueryBuilder\QueryBuilder;

class PolicyController extends Controller
{
    public function companyPolicies(Request $request): JsonResponse
    {
        $columns = Schema::getColumnListing('policies');
        $policies = QueryBuilder::for(Policy::class)
            ->where('company_id', auth()->user()->company->id)
            ->paginate($request->items_per_page);
        return apiResponse(
            'All Company\'s policies',
            PolicyResource::collection($policies)
        );
    }

    public function show(Policy $policy): JsonResponse
    {
        return apiResponse(
            'Policy details',
            new PolicyResource($policy)
        );
    }

    public function store(AddPolicyRequest $request): JsonResponse
    {
        $company_id = auth()->user()->company->id;
        $data = $request->validated();
        $policy = Policy::create($data + array("company_id" => $company_id));
        return apiResponse(
            'Policy added successfully',
            new PolicyResource($policy),
            201
        );
    }


    public function update(UpdatePolicyRequest $request, Policy $policy): JsonResponse
    {
        $data = $request->validated();
        $policy->update(array_filter($data));
        return apiResponse(
            'Policy updated successfully',
            new PolicyResource($policy),
        );
    }

    public function destroy(Policy $policy): JsonResponse
    {
        $policy->delete();
        return apiResponse('Policy deleted successfully');
    }
}
