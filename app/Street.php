<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Street extends Model {
	//
	/**
	 * Get the city where this street belongs to
	 */
	public function city() {
		return $this->belongsTo('App\City');
	}

	//get all cars in a street
	// public function cars() {

	// 	return $this->hasManyThrough('\App\Car', '\App\House', 'street_id', 'house_id');
	// }

	/**
	 * Get the houses in a street
	 */
	public function houses() {
		return $this->hasMany('\App\House');
	}

	//get all people in a street
	public function people() {

		return $this->hasManyThrough('\App\People', '\App\House', 'street_id', 'house_id');
	}
}
