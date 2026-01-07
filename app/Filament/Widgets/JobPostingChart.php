<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Modules\Core\app\Models\WorkField;

class JobPostingChart extends ChartWidget
{
    protected static ?string $heading = 'Job Posting Trends';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $data = $this->getJobVacancies();
        return [
            'datasets' => [
                [
                    'label' => 'Applications count',
                    'backgroundColor' => [
                        'rgb(255, 99, 132)',
                        'rgb(54, 162, 235)',
                        'rgb(255, 205, 86)',
                        'rgb(239, 68, 68)',

                    ],
                    'data' => $data['jobs_per_field']
                ]
            ],
            'labels' => $data['work_fields']
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    private function getJobVacancies()
    {
        $work_fields = WorkField::all()->pluck('name');
        $jobs_per_field = WorkField::withCount('jobVacancies')
            ->get()
            ->pluck('job_vacancies_count')
            ->toArray();
        return [
            'jobs_per_field' => $jobs_per_field,
            'work_fields' => $work_fields
        ];
    }
}
