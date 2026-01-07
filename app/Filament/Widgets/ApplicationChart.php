<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;
use Modules\Company\app\Models\Application;

class ApplicationChart extends ChartWidget
{
    protected static ?string $heading = 'Job Applications Per Month';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $data = $this->getApplications();
        return [
            'datasets' => [
                [
                    'label' => 'Applications count',
                    'data' => $data['applications_per_month']
                ]
            ],
            'labels' => $data['months']
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    private function getApplications()
    {
        $applicationsPerMonth = Application::select(DB::raw('COUNT(id) as application_count, DATE_FORMAT(created_at, "%M-%Y") as month'))
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->pluck('application_count', 'month')
            ->toArray();
        return [
            'applications_per_month' => array_values($applicationsPerMonth),
            'months' => array_keys($applicationsPerMonth),
        ];
    }
}
