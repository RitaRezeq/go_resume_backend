<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Modules\Core\app\Models\Cities;

class CitiesSeeder extends Seeder {

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Empty the cities table
        DB::table(Config::get('cities.table_name'))->delete();

        //Get all of the cities
        $cities = (new Cities)->getList();
        foreach ($cities as $cityId => $city){
            DB::table(Config::get('cities.table_name'))->insert(array(
                'id' => $cityId,
                'iso_3166_3' => $city['iso_3166_3'],
                'country_code' => $city['country_code'],
                'name' => $city['name'],
            ));
        }
    }
}
