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
            'name' => 'broadview',
            'city_id' => 2
        ]);
        DB::table('streets')->insert([
            'name' => 'mcleod',
            'city_id' => 1
        ]);
        DB::table('streets')->insert([
            'name' => 'marx road',
            'city_id' => 3
        ]);
        DB::table('streets')->insert([
            'name' => 'york st',
            'city_id' => 2
        ]);
        DB::table('streets')->insert([
            'name' => 'simona ave',
            'city_id' => 1
        ]);
        DB::table('streets')->insert([
            'name' => 'montclair crescent',
            'city_id' => 1
        ]);
    }
}
