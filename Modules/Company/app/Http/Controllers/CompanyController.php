<?php

namespace Modules\Company\app\Http\Controllers;

use App\Actions\ViewCreateAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Modules\Applicant\app\Models\Applicant;
use Modules\Auth\app\Http\Resources\UserResource;
use Modules\Auth\app\Models\User;
use Modules\Company\Actions\CompanyUpdateAction;
use Modules\Company\app\Http\Requests\UpdateCompanyRequest;
use Modules\Company\app\Models\Application;
use Modules\Company\app\Models\Company;
use Modules\Company\app\Models\JobVacancy;
use Modules\Company\app\Models\Pin;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;


class CompanyController extends Controller
{

    public function index(Request $request): JsonResponse
    {
        $columns = Schema::getColumnListing('users');
        $companies = QueryBuilder::for(User::class)
            ->whereHas('company')
            ->allowedFilters([
                ...$columns,
                AllowedFilter::scope('workField'),
                AllowedFilter::scope('region'),
                AllowedFilter::scope('search'),
            ])
            ->allowedSorts([
                ...$columns
            ])
            ->paginate($request->items_per_page);
        return apiResponse(
            'All Companies',
            UserResource::collection($companies)
        );
    }

    public function showProfile(): JsonResponse
    {
        return apiResponse('company details', new  UserResource(auth()->user()));
    }

    public function show(Company $company): JsonResponse
    {
        ViewCreateAction::execute($company->user->id, auth()->user()->id);
        return apiResponse('company details', new  UserResource($company->user));

    }

    public function updateProfile(UpdateCompanyRequest $request): JsonResponse
    {
        CompanyUpdateAction::execute(auth()->user(), $request->validated());
        return apiResponse('company details updated successfully', new  UserResource(auth()->user()));
    }


    public function pinApplicantToggle(Applicant $applicant): JsonResponse
    {
        $company = auth()->user()->company;
        if (!$company->pinned_applicants()->where('applicant_id', $applicant->id)->exists()) {
            Pin::create([
                'applicant_id' => $applicant->id,
                'company_id' => $company->id
            ]);
            return apiResponse('applicant added to pins successfully', ['is_pinned' => true]);

        } else {
            Pin::where('applicant_id', $applicant->id)->where('company_id', $company->id)->delete();
            return apiResponse('applicant removed from pins successfully', ['is_pinned' => false]);
        }
    }

    public function getPinnedApplicants(): JsonResponse
    {
        $pinned_applicants = auth()->user()->company->pinned_applicants()->with('user')->get();
        $pinned_applicants = $pinned_applicants->pluck('user');
        return apiResponse('Pinned Applicants', UserResource::collection($pinned_applicants));
    }

    public function isApplicantPinned(Applicant $applicant): JsonResponse
    {
        return apiResponse(null, ['is_pinned' => auth()->user() ? count(auth()->user()->company->pinned_applicants()->where('applicant_id', $applicant->id)->get()) : 0,
        ]);
    }

    public function RejectApplicant(JobVacancy $job_vacancy,Applicant $applicant): JsonResponse
    {
        if($job_vacancy->company_id == auth()->user()->company->id){
            $application = Application::where([
                'applicant_id' => $applicant->id,
                'job_vacancy_id' => $job_vacancy->id
            ])->firstOrFail()->delete();
            return apiResponse('you\'ve rejected the applicant successfully');

        }
        return apiResponse('unauthorized',403);
    }
}
