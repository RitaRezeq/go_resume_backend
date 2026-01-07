<?php

use Illuminate\Support\Facades\Route;
use Modules\Applicant\app\Http\Controllers\ApplicantController;
use Modules\Applicant\app\Http\Controllers\EducationController;
use Modules\Applicant\app\Http\Controllers\ExperienceController;
use Modules\Applicant\app\Http\Controllers\SkillController;


Route::middleware(['auth:api','is_blocked'])->group(function () {

    Route::get('applicant/profile', [ApplicantController::class, 'showMyProfile']);
    Route::get('profile/education', [EducationController::class, 'applicantEducations']);
    Route::get('profile/experiences', [ExperienceController::class, 'applicantExperiences']);
    Route::get('profile/skills', [SkillController::class, 'applicantSkills']);

    Route::middleware(['applicant'])->group(function () {
        //Applicant Management
        Route::apiResource('applicants', ApplicantController::class)->except('update');
        Route::apiResource('education', EducationController::class)->except('index');
        Route::apiResource('experiences', ExperienceController::class)->except('index');

        //Applicant Profile Management
        Route::put('applicant/profile', [ApplicantController::class, 'updateMyProfile']);

        //Applications
        Route::get('applicant/profile/my_applications', [ApplicantController::class, 'getMyApplications']);
        Route::post('job_vacancies/{job_vacancy}/apply', [ApplicantController::class, 'applyForJob']);
        Route::post('job_vacancies/{job_vacancy}/cancel-application', [ApplicantController::class, 'cancelApplication']);

        //Favorite Companies
        Route::post('applicant/favorites/{company}/favorite-toggle', [ApplicantController::class, 'addToFavourite']);
        Route::get('applicant/favorites/{company}/is-favorite', [ApplicantController::class, 'isCompanyFavorite']);
        Route::get('applicant/favorites', [ApplicantController::class, 'getFavoriteCompanies']);

        //Saved Jobs
        Route::post('applicant/saved/{job_vacancy}/save-job-toggle', [ApplicantController::class, 'saveJob']);
        Route::get('applicant/saved/{job_vacancy}/is-saved', [ApplicantController::class, 'isJobSaved']);
        Route::get('applicant/saved', [ApplicantController::class, 'getSavedJobs']);
    });
});




