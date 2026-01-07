<?php

namespace App\Filament\Resources\DashboardResource\Widgets;

use Filament\Widgets\ChartWidget;

class ApplicationChart extends ChartWidget
{
    protected static ?string $heading = 'Chart';

    protected function getData(): array
    {
        return [
            'datasets' => [
                'label' => 'blog posts created',
                'data' => [0, 2, 4, 6, 8, 2, 1, 4]
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'June']
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
