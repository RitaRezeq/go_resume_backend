<?php

namespace App\Filament\Resources\JobVacancyResource\Widgets;

use Filament\Widgets\ChartWidget;

class JobVacancyOverview extends ChartWidget
{
    protected static ?string $heading = 'Chart';

    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
