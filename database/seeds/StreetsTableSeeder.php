<?php

use Illuminate\Database\Seeder;

class StreetsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        //
        DB::table('streets')->insert([
            'name' => '444 broadview',
            'city_id' => 2
        ]);
        DB::table('streets')->insert([
            'name' => '211 broadview',
            'city_id' => 1
        ]);
        DB::table('streets')->insert([
            'name' => '9 marx road',
            'city_id' => 3
        ]);
        DB::table('streets')->insert([
            'name' => '23 marx road',
            'city_id' => 2
        ]);
        DB::table('streets')->insert([
            'name' => '52 catalina dr',
            'city_id' => 1
        ]);
        DB::table('streets')->insert([
            'name' => '12 catalina dr',
            'city_id' => 1
        ]);
    }
}
