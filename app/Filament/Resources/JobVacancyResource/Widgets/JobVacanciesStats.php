<?php

namespace App\Filament\Resources\JobVacancyResource\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Modules\Company\app\Models\JobVacancy;

class JobVacanciesStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('All Jobs', JobVacancy::count()),
            Stat::make('Open Jobs', JobVacancy::where('status','open')->count()),
            Stat::make('Closed Jobs', JobVacancy::where('status','closed')->count()),
        ];
    }
}
