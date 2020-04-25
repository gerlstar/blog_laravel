<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Street extends Model
{
    //
    /**
     * Get the city where this street belongs to
     */
    public function city()
    {
        return $this->belongsTo('App\City');
    }
}
