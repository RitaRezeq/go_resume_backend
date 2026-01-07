<?php

namespace App\Filament\Resources\ApplicantResource\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Modules\Applicant\app\Models\Applicant;
use Modules\Company\app\Models\JobVacancy;

class Stats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('All Applicants', Applicant::count()),
            Stat::make('Blocked Applicants', Applicant::whereHas('user',function($q){
                return $q->where('is_blocked', true);
            })->count()),
        ];
    }
}
