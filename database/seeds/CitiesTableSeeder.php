<?php

use Illuminate\Database\Seeder;

class CitiesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        DB::table('cities')->insert([
            'name' => 'toronto'
        ]);
        DB::table('cities')->insert([
            'name' => 'calgary'
        ]);
        DB::table('cities')->insert([
            'name' => 'pickering'
        ]);
        DB::table('cities')->insert([
            'name' => 'vancouver'
        ]);
        DB::table('cities')->insert([
            'name' => 'montreal'
        ]);
    }
}
