<?php

use Illuminate\Database\Seeder;

class PeopleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        DB::table('people')->insert([
            'name' => 'nick cage',
            'house_id' => 2
        ]);
        DB::table('people')->insert([
            'name' => 'wendy cage',
            'house_id' => 2
        ]);
        DB::table('people')->insert([
            'name' => 'bill simpson',
            'house_id' => 1
        ]);
        DB::table('people')->insert([
            'name' => 'jenna smith',
            'house_id' => 3
        ]);
        DB::table('people')->insert([
            'name' => 'jordan smith',
            'house_id' => 3
        ]);
        DB::table('people')->insert([
            'name' => 'kyle parsons',
            'house_id' => 4
        ]);
    }
}
