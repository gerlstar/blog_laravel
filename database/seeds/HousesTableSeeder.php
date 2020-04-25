<?php

use Illuminate\Database\Seeder;

class HousesTableSeeder extends Seeder {
	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run() {
		//
		DB::table('houses')->insert([

			'number' => 12,
			'street_id' => 3,
			'has_car' => 1,
		]);
		DB::table('houses')->insert([

			'number' => 22,
			'street_id' => 3,
			'has_car' => 0,
		]);
		DB::table('houses')->insert([

			'number' => 63,
			'street_id' => 1,
			'has_car' => 1,
		]);
		DB::table('houses')->insert([

			'number' => 3,
			'street_id' => 2,
			'has_car' => 0,
		]);
		DB::table('houses')->insert([

			'number' => 89,
			'street_id' => 3,
			'has_car' => 1,
		]);
	}
}
