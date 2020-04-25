<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Car extends Model {
	//
	public function house() {
		return $this->belongsTo('App\House');
	}
}
