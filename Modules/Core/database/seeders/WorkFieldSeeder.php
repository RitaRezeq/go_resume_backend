<?php

namespace Modules\Core\database\seeders;


use Modules\Core\app\Models\WorkField;

class WorkFieldSeeder extends \Illuminate\Database\Seeder
{
    public function run(): void
    {
        WorkField::create([
            'name' => 'Technology',
            'icon' => 'work_fields/img.svg',
        ]);

    }
}
