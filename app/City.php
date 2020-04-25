<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class City extends Model {
	//Get the streets for this city
	public function streets() {
		return $this->hasMany('App\Street');
	}

	//get all houses in a city
	public function houses() {

		return $this->hasManyThrough('\App\House', '\App\Street', 'city_id', 'street_id');
	}

	public function show($id) {
		return view('city.id', ['city' => City::findOrFail($id)]);
	}

}
