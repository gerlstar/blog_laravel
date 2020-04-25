<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class House extends Model {
	//belongs to a street
	public function street() {
		return $this->belongsTo('App\Street');
	}

	//Get all people in this house
	public function people() {
		return $this->hasMany('App\People');
	}

	//belongs to a car
	public function car() {
		return $this->belongsTo('App\Car');
	}
}
