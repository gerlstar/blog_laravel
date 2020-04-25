<?php

use Illuminate\Database\Seeder;

class CarsTableSeeder extends Seeder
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
        DB::table('cars')->insert([
            
            'license_plate' => '12N316',
            'brand' => 'toyota',
            'color' => 'red'
        ]);
        DB::table('cars')->insert([
            
            'license_plate' => 'A72HM2',
            'brand' => 'toyota',
            'color' => 'blue'
        ]);
        DB::table('cars')->insert([
           
            'license_plate' => 'DH2KGY',
            'brand' => 'acura',
            'color' => 'white'
        ]);
        DB::table('cars')->insert([
            
            'license_plate' => '2KSNT8',
            'brand' => 'buick',
            'color' => 'black'
        ]);
        DB::table('cars')->insert([
            
            'license_plate' => '2JD6KD',
            'brand' => 'acura',
            'color' => 'red'
        ]);
    }
}
