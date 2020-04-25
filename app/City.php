<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
	//has many streets
    public function streets(){
        return $this->hasMany('App\Street');
    }

   

    public function show($id)
    {
        return view('city.id', ['city' => City::findOrFail($id)]);
    }


}
