<?php

namespace Modules\Company\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Modules\Applicant\app\Http\Resources\ApplicationResource;
use Modules\Auth\app\Http\Resources\UserResource;
use Modules\Auth\app\Models\User;
use Modules\Company\app\Http\Requests\AddJobVacancyRequest;
use Modules\Company\app\Http\Requests\UpdateJobVacancyRequest;
use Modules\Company\app\Http\Resources\JobVacancyResource;
use Modules\Company\app\Models\Application;
use Modules\Company\app\Models\JobVacancy;
use Modules\Core\app\Actions\CreateNotificationAction;
use Modules\Core\app\Http\Controllers\FirebaseNotificationController;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class JobVacancyController extends Controller
{

    public function index(Request $request): JsonResponse
    {
        $columns = Schema::getColumnListing('job_vacancies');
        $jobs = QueryBuilder::for(JobVacancy::class)
            ->allowedFilters([
                AllowedFilter::scope('region'),
                AllowedFilter::scope('search'),
                AllowedFilter::scope('minSalary'),
                AllowedFilter::scope('maxSalary'),
                ...$columns
            ])
            ->allowedSorts([
                ...$columns
            ])
            ->orderBy('id', 'desc')
            ->paginate($request->items_per_page);
        return apiResponse(
            'All jobs',
            JobVacancyResource::collection($jobs)
        );
    }

    public function show(JobVacancy $job_vacancy): JsonResponse
    {
        return apiResponse(
            'job details',
            new JobVacancyResource($job_vacancy)
        );
    }


    public function store(AddJobVacancyRequest $request): JsonResponse
    {
        $company_id = auth()->user()->company->id;
        $data = $request->validated();
        $benefits = [];
        if (isset($data['benefits'], $data)) {
            $benefits = $data['benefits'];
            unset($data['benefits']);
        }
        if (!isset($data['city_id'], $data)) {
            $data['city_id'] = auth()->user()->company->user->city_id;
        }
        $job = JobVacancy::create($data + array("company_id" => $company_id));
        $job->benefits()->sync($benefits);
        return apiResponse(
            'Job Vacancy added successfully',
            new JobVacancyResource($job),
            201
        );
    }


    public function update(UpdateJobVacancyRequest $request, JobVacancy $job_vacancy): JsonResponse
    {
        $data = $request->validated();
        if (isset($data['benefits'], $data)) {
            $job_vacancy->benefits()->sync($data['benefits']);
            unset($data['benefits']);
        }
        $job_vacancy->update(array_filter($data));
        return apiResponse(
            'Job Vacancy updated successfully',
            new JobVacancyResource($job_vacancy),
        );
    }

    public function destroy(JobVacancy $job_vacancy): JsonResponse
    {
        $job_vacancy->delete();
        return apiResponse('Job Vacancy deleted successfully');
    }

    public function getApplications(Request $request, JobVacancy $job_vacancy): JsonResponse
    {
        $columns = Schema::getColumnListing('users');
        $applicants = QueryBuilder::for(User::class)
            ->whereHas('applicant', function ($q) use ($job_vacancy) {
                return $q->whereHas('jobVacancies', function ($q2) use ($job_vacancy) {
                    return $q2->where('job_vacancy_id', $job_vacancy->id);
                });
            })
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
            'All applicants',
            UserResource::collection($applicants)
        );
    }


    public function getTopApplications(JobVacancy $job_vacancy): JsonResponse
    {
        $vacancyId = $job_vacancy->id;;
        $users = User::select('users.*')
            ->join('applicants', 'users.id', '=', 'applicants.user_id')
            ->join('applications', 'applicants.id', '=', 'applications.applicant_id')
            ->where('applications.job_vacancy_id', $vacancyId)->orderBy('similarity', 'desc')->get();
        return apiResponse(
            'top applicants',
            UserResource::collection($users)
        );
    }


    public function closeJobToggle(JobVacancy $job_vacancy): JsonResponse
    {
        $notification = [
            "title" => "Job Closed",
            "body" => "",
        ];
        $notification = [
            'title' => [
                'en' => "Job Closed",
                'ar' => "الوظيفة اغلقت"
            ],
            "body" => [
                'en' => "please continue to check our profile for future job opportunities",
                'ar' => "يرجى الاستمرار في مراجعة ملفنا الشخصي للحصول على فرص عمل مستقبلية"
            ],
        ];

        $applicants = $job_vacancy->applicants()->get();
        if ($job_vacancy->status == 'open') {
            $job_vacancy->update(['status' => 'closed']);
            foreach ($applicants as $applicant) {
                if ($applicant->user->locale == 'en') {
                    $push_notification = [
                        "title" => "Job Closed",
                        "body" => "please continue to check our profile for future job opportunities"
                    ];
                }
                else{
                    $push_notification = [
                        "title" => "الوظيفة اغلقت",
                        "body" => "يرجى الاستمرار في مراجعة ملفنا الشخصي للحصول على فرص عمل مستقبلية"
                    ];
                }
                $res = FirebaseNotificationController::send($push_notification, $applicant->user);
                if ($res) {
                    CreateNotificationAction::execute($notification, $applicant->user->id);
                }
            }
            return apiResponse('job vacancy is closed', ['is_closed' => 1]);
        } else {
            {
                $notification = [
                    'title' => [
                        'en' => "Job Opened Again!",
                        'ar' => "توفرت فرصة العمل مجدداً!"
                    ],
                    "body" => [
                        'en' => "The position is open again, are you still interested?",
                        'ar' => "فرصة العمل أصبحت متوفرة، هل ما زلت مهتماً؟؟"
                    ],
                ];
                foreach ($applicants as $applicant) {
                    if ($applicant->user->locale == 'en') {
                        $push_notification = [
                            "title" => "Job Opened Again!",
                            "body" => "The position is open again, are you still interested?"
                        ];
                    }
                    else{
                        $push_notification = [
                            "title" => "توفرت فرصة العمل مجدداً!",
                            "body" => "فرصة العمل أصبحت متوفرة، هل ما زلت مهتماً؟؟"
                        ];
                    }
                    $res = FirebaseNotificationController::send($push_notification, $applicant->user);
                    if ($res) {
                        CreateNotificationAction::execute($notification, $applicant->user->id);
                    }
                }
                $job_vacancy->update(['status' => 'open']);
                return apiResponse('job vacancy is open', ['is_closed' => 0]);
            }
        }

    }

    public function isJobClosed(JobVacancy $job_vacancy): JsonResponse
    {
        return apiResponse(null, ['is_closed' => $job_vacancy->status == 'closed' ? 1 : 0,
        ]);
    }

    public function isAppliedTo(JobVacancy $job_vacancy): JsonResponse
    {
        $application = Application::where('applicant_id', auth()->user()->applicant->id)
            ->where('job_vacancy_id', $job_vacancy->id)
            ->first();
        if ($application == null) {
            return apiResponse('user have not applied to the job before', ['is_applied_to' => false]);
        }
        return apiResponse('user have not applied to the job before', ['is_applied_to' => true]);
    }
}
