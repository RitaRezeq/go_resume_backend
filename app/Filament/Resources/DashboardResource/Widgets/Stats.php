<?php

namespace App\Filament\Resources\DashboardResource\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Modules\Applicant\app\Models\Applicant;
use Modules\Company\app\Models\Company;
use Modules\Company\app\Models\JobVacancy;

class Stats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('All Companies', Company::count())
                ->description('increase in companies')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->chart([3, 5, 6, 3, 8, 1, 8, 4, 9]),
            Stat::make('All Applicants', Applicant::count())->chart([3, 2, 9, 0, 1])
                ->description('all applicants')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger')
                ->chart([1, 4, 7, 3, 9, 10]),
            Stat::make('All Job Vacancies', JobVacancy::count())->chart([0, 6, 2, 6, 3, 1, 6, 7]),


        ];
    }
}
