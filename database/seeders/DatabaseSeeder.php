<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Admin\database\seeders\AdminDatabaseSeeder;
use Modules\Auth\database\seeders\AuthDatabaseSeeder;
use Modules\Company\database\seeders\CompanyDatabaseSeeder;
use Modules\Core\database\seeders\CoreDatabaseSeeder;



class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(AdminDatabaseSeeder::class);
        $this->call(AuthDatabaseSeeder::class);
        $this->call(CoreDatabaseSeeder::class);
        $this->call(CompanyDatabaseSeeder::class);
    }
}
