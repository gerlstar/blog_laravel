<?php

use Illuminate\Database\Seeder;

class HouseCarSeeder extends Seeder {
	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run() {
		//
		DB::table('house_car')->insert([

			'house_id' => 1,

			'car_id' => 1,
		]);
		DB::table('house_car')->insert([

			'house_id' => 3,

			'car_id' => 2,
		]);
		DB::table('house_car')->insert([

			'house_id' => 5,

			'car_id' => 4,
		]);

	}
}
