<?php

use Illuminate\Support\Facades\Route;
use Modules\Company\app\Http\Controllers\BenefitController;
use Modules\Company\app\Http\Controllers\CompanyController;
use Modules\Company\app\Http\Controllers\JobVacancyController;
use Modules\Company\app\Http\Controllers\PolicyController;
use Modules\Core\app\Http\Controllers\WorkFieldController;


Route::middleware(['auth:api','is_blocked'])->group(function () {

    Route::get('companies', [CompanyController::class, 'index']);
    Route::get('companies/{company}', [CompanyController::class, 'show']);

    Route::get('company/profile', [CompanyController::class, 'showProfile']);

    Route::get('policies', [PolicyController::class, 'companyPolicies']);

    Route::get('job_vacancies', [JobVacancyController::class, 'index']);
    Route::get('job_vacancies/{job_vacancy}', [JobVacancyController::class, 'show']);
    Route::get('job_vacancies/{job_vacancy}/is-closed', [JobVacancyController::class, 'isJobClosed']);
    Route::get('job_vacancies/{job_vacancy}/benefits', [BenefitController::class, 'getJobBenefits']);
    Route::get('job_vacancies/{job_vacancy}/is-applied-to', [JobVacancyController::class, 'isAppliedTo']);

    Route::get('benefits', [BenefitController::class, 'index']);
    Route::get('benefits/{benefit}', [BenefitController::class, 'show']);

    Route::middleware(['company'])->group(function () {
        //Company Management
        Route::put('company/profile', [CompanyController::class, 'updateProfile']);

        //Job Vacancies Management
        Route::apiResource('job_vacancies', JobVacancyController::class)->names('job_vacancy')->except('index', 'show');
        Route::post('job_vacancies/{job_vacancy}/reject-applicant/{applicant}', [CompanyController::class, 'rejectApplicant']);
        //Pinned Applicants
        Route::post('company/pins/{applicant}/pin-toggle', [CompanyController::class, 'pinApplicantToggle']);
        Route::get('company/pins', [CompanyController::class, 'getPinnedApplicants']);
        Route::get('company/pins/{applicant}/is-pinned', [CompanyController::class, 'isApplicantPinned']);

        //Job Vacancies Management
        Route::get('job_vacancies/{job_vacancy}/get_applications', [JobVacancyController::class, 'getApplications']);
        Route::get('job_vacancies/{job_vacancy}/top-applications', [JobVacancyController::class, 'getTopApplications']);
        Route::put('job_vacancies/{job_vacancy}/close-job-toggle', [JobVacancyController::class, 'closeJobToggle']);

        //Policies Management
        Route::apiResource('policies', PolicyController::class)->names('policy')->except('index');

        //Benefits Management
        Route::apiResource('job_vacancies/{job_vacancy}/benefits', BenefitController::class)->names('benefits')->except('index', 'show');
    });

});
