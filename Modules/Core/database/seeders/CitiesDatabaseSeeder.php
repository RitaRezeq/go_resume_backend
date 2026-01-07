<?php

namespace Modules\Core\database\seeders;

use App\Models\Core\City;
use Illuminate\Database\Seeder;

class CitiesDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        City::insert(
            [
                "name" => "Deir Al Zor Governorate",
                "country_id" => 1
            ],
            [
                "name" => "Deir Al Zor Governorate",
                "country_id" => 1
            ],
            [
                "name" => "Damascus Governorate",
                "country_id" => 1
            ],
            [
                "name" => "Tartus Governorate",
                "country_id" => 1
            ],
            [
                "name" => "Idlib Governorate",
                "country_id" => 1
            ],
            [
                "name" => "Homs Governorate",
                "country_id" => 1
            ],
            [
                "name" => "Hama Governorate",
                "country_id" => 1
            ],
            [
                "name" => "Aleppo Governorate",
                "country_id" => 1
            ],
            [
                "name" => "Damascus Countryside Governorate",
                "country_id" => 1
            ],
            [
                "name" => "Al Suwayda Governorate",
                "country_id" => 1
            ],
            [
                "name" => "Al Raqqah Governorate",
                "country_id" => 1
            ],
            [
                "name" => "Quneitra Governorate",
                "country_id" => 1
            ],
            [
                "name" => "Latakia Governorate",
                "country_id" => 1
            ],
            [
                "name" => "Al-Hasakah Governorate",
                "country_id" => 1
            ],
            [
                "name" => "Daraa Governorate",
                "country_id" => 1
            ]
        );
    }
}
