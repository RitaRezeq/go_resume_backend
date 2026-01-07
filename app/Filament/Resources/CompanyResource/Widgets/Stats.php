<?php

namespace App\Filament\Resources\CompanyResource\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Modules\Company\app\Models\Company;

class Stats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('All Companies', Company::count()),
            Stat::make('Blocked Companies', Company::whereHas('user',function($q){
                return $q->where('is_blocked', true);
            })->count()),
        ];
    }
}
