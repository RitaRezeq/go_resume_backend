<?php

namespace Modules\Applicant\app\Http\Controllers;

use App\Actions\ViewCreateAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Modules\Applicant\Actions\ApplicantUpdateAction;
use Modules\Applicant\app\Http\Requests\UpdateApplicantRequest;
use Modules\Applicant\app\Models\Applicant;
use Modules\Applicant\app\Models\Favorite;
use Modules\Applicant\app\Models\Saved;
use Modules\Auth\app\Http\Resources\UserResource;
use Modules\Auth\app\Models\User;
use Modules\Company\app\Http\Resources\JobVacancyResource;
use Modules\Company\app\Models\Application;
use Modules\Company\app\Models\Company;
use Modules\Company\app\Models\JobVacancy;
use Modules\Core\app\Http\Controllers\TextSimilarityController;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ApplicantController extends Controller
{

    public $user;

    public function __construct()
    {
        $this->user = auth('api')->user();
    }

    public function index(Request $request): JsonResponse
    {
        $columns = Schema::getColumnListing('users');
        $applicants = QueryBuilder::for(User::class)
            ->whereHas('applicant')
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
            'All Applicants',
            UserResource::collection($applicants),
        );
    }

    public function show(Applicant $applicant): JsonResponse
    {
        ViewCreateAction::execute($applicant->user->id, auth()->user()->id);
        return apiResponse('Applicant details', new UserResource($applicant->user));
    }

    public function delete(Applicant $applicant): JsonResponse
    {
        $applicant->user()->delete();
        return apiResponse('Applicant deleted successfully');
    }

    public function applyForJob(JobVacancy $job_vacancy): JsonResponse
    {
        $applicant = $this->user->applicant;
        $experiences = $applicant->experiences->pluck('description');
        $applicant_experiences = implode(' ', json_decode($experiences));
        $skills = $applicant->skills->pluck('name');
        $applicant_experiences = $applicant_experiences . implode(' ', json_decode($skills));
        $education = $applicant->education->pluck('description');
        $applicant_experiences = $applicant_experiences . implode(' ', json_decode($education));
        $text_similarity = TextSimilarityController::findSimilarity($applicant_experiences, $job_vacancy->description);
        $application = Application::firstOrCreate([
            'applicant_id' => $applicant->id,
            'job_vacancy_id' => $job_vacancy->id,
            'similarity' => $text_similarity
        ]);
        return apiResponse('you\'ve applied to the job vacancy successfully', $application);
    }

    public function cancelApplication(JobVacancy $job_vacancy): JsonResponse
    {
        $applicant = $this->user->applicant;
        $application = Application::where([
            'applicant_id' => $applicant->id,
            'job_vacancy_id' => $job_vacancy->id
        ])->firstOrFail()->delete();
        return apiResponse('you\'ve cancelled your application successfully');
    }

    public function showMyProfile(): JsonResponse
    {
        return apiResponse(
            'Profile details',
            new  UserResource($this->user),
        );
    }

    public function updateMyProfile(UpdateApplicantRequest $request): JsonResponse
    {
        ApplicantUpdateAction::execute($this->user->applicant, $this->user, $request->validated());
        return apiResponse('Applicant details updated successfully', new UserResource($this->user));
    }

    public function getMyApplications(Request $request): JsonResponse
    {
        $applications = $this->user->applicant->jobVacancies()->paginate($request->items_per_page);
        return apiResponse(
            'All my applications',
            JobVacancyResource::collection($applications),
        );
    }


    public function addToFavourite(Company $company): JsonResponse
    {
        $applicant = $this->user->applicant;
        if (!Favorite::where('applicant_id', $applicant->id)->where('company_id', $company->id)->exists()) {
            Favorite::create([
                'applicant_id' => $applicant->id,
                'company_id' => $company->id
            ]);
            return apiResponse('company added to favorite successfully', ['is_favorite' => true]);

        } else {
            Favorite::where('applicant_id', $applicant->id)->where('company_id', $company->id)->delete();
            return apiResponse('company removed from favorite successfully', ['is_favorite' => false]);
        }
    }

    public function getFavoriteCompanies(Request $request): JsonResponse
    {
        $users = User::whereHas('company', function ($q) {
            return $q->whereHas('favorite_by_applicants', function ($q2) {
                return $q2->where('applicant_id', auth()->user()->applicant->id);
            });
        })->paginate($request->items_per_page);
        return apiResponse('Favorite Companies', UserResource::collection($users));
    }


    public function isCompanyFavorite(Company $company): JsonResponse
    {
        return apiResponse(null, ['is_favorite' => auth()->user() ? count($company->favorite_by_applicants()->where('applicant_id', auth()->user()->applicant->id)->get()) : 0,
        ]);
    }


    public function saveJob(JobVacancy $job_vacancy): JsonResponse
    {
        $applicant = $this->user->applicant;
        if (!Saved::where('applicant_id', $applicant->id)->where('job_vacancy_id', $job_vacancy->id)->exists()) {
            Saved::create([
                'applicant_id' => $applicant->id,
                'job_vacancy_id' => $job_vacancy->id
            ]);
            return apiResponse('company added to favorite successfully', ['is_saved' => true]);

        } else {
            Saved::where('applicant_id', $applicant->id)->where('job_vacancy_id', $job_vacancy->id)->delete();
            return apiResponse('company removed from favorite successfully', ['is_saved' => false]);
        }
    }


    public function getSavedJobs(Request $request): JsonResponse
    {
        $saved_jobs = $this->user->applicant->saved_jobs()->paginate($request->items_per_page);
        return apiResponse('Saved Jobs', JobVacancyResource::collection($saved_jobs));
    }

    public function isJobSaved(JobVacancy $job_vacancy): JsonResponse
    {
        return apiResponse(null, ['is_saved' => auth()->user() ? count($job_vacancy->saved_applicants()->where('applicant_id', auth()->user()->applicant->id)->get()) : 0,
        ]);
    }


}
