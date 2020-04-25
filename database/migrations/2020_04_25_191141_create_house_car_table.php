<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHouseCarTable extends Migration {
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up() {
		Schema::create('house_car', function (Blueprint $table) {
			//

			$table->integer('house_id')->unsigned();
			$table->foreign('house_id')->references('id')->on('houses');

			$table->integer('car_id')->unsigned();
			$table->foreign('car_id')->references('id')->on('cars');

		});

	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down() {
		Schema::table('house_car', function (Blueprint $table) {
			//
		});
	}
}
