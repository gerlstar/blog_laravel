<?php

use Illuminate\Database\Seeder;

class PeopleTableSeeder extends Seeder {
	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run() {
		//
		DB::table('people')->insert([
			'name' => 'nick cage',
			'is_car_owner' => 0,
			'house_id' => 2,
		]);
		DB::table('people')->insert([
			'name' => 'wendy cage',
			'is_car_owner' => 0,
			'house_id' => 2,
		]);
		DB::table('people')->insert([
			'name' => 'bill simpson',
			'is_car_owner' => 1,
			'house_id' => 1,
		]);
		DB::table('people')->insert([
			'name' => 'jenna smith',
			'is_car_owner' => 1,
			'house_id' => 3,
		]);
		DB::table('people')->insert([
			'name' => 'jordan smith',
			'is_car_owner' => 0,
			'house_id' => 3,
		]);
		DB::table('people')->insert([
			'name' => 'kyle parsons',
			'is_car_owner' => 0,
			'house_id' => 4,
		]);
	}
}
