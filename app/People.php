<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class People extends Model
{
  
    //belongs to a house
    public function house(){
        return $this->belongsTo('App\House');
    }
}
