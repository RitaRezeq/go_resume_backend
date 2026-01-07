<?php

namespace Modules\Core\database\seeders;

use Database\Seeders\CitiesSeeder;
use Illuminate\Database\Seeder;

class CoreDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CountriesDatabaseSeeder::class);
        $this->call(CitiesSeeder::class);

       // $this->call(CitiesDatabaseSeeder::class);
        $this->call(WorkFieldSeeder::class);
    }
}
