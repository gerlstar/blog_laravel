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
			'age' => 23,
			'is_car_owner' => 0,
			'house_id' => 2,
		]);
		DB::table('people')->insert([
			'name' => 'wendy cage',
			'age' => 17,
			'is_car_owner' => 0,
			'house_id' => 2,
		]);
		DB::table('people')->insert([
			'name' => 'bill simpson',
			'age' => 29,
			'is_car_owner' => 1,
			'house_id' => 1,
		]);
		DB::table('people')->insert([
			'name' => 'jenna smith',
			'age' => 32,
			'is_car_owner' => 1,
			'house_id' => 3,
		]);
		DB::table('people')->insert([
			'name' => 'jordan smith',
			'age' => 11,
			'is_car_owner' => 0,
			'house_id' => 3,
		]);
		DB::table('people')->insert([
			'name' => 'kyle parsons',
			'age' => 13,
			'is_car_owner' => 0,
			'house_id' => 4,
		]);
	}
}
