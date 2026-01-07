<?php

use Illuminate\Support\Facades\Route;
use Modules\Applicant\app\Http\Controllers\SkillController;
use Modules\Core\app\Http\Controllers\WorkFieldController;
use Modules\Admin\app\Http\Controllers\AdController;


Route::middleware(['auth:api','is_blocked'])->group(function () {
    //Skills Management
    Route::apiResource('skills', SkillController::class);

    //WorkFields Management
    Route::apiResource('work_fields', WorkFieldController::class)->names('work_fields');

    //ads Management
    Route::apiResource('ads', AdController::class)->names('ads');

    //reports Management
    Route::apiResource('reports', Modules\Admin\app\Http\Controllers\ReportController::class)->only(['index', 'store'])->names('reports');
});
