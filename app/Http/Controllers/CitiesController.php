<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\City;
use App\Http\Resources\City as CityResource;

class CitiesController extends Controller
{
    //
    public function home(){
    	return 'this is homdsgasdgae';
    }

    /**
     * Get a city given an id
     */
    public function get(Request $request, $id) {
    	$city = City::find($id);

        if (is_null($city)) {
            return $this->sendError('Product not found.');
        }

        return $this->sendResponse(new CityResource($city), 'city retrieved successfully.');
    }

    /**
     * Get all cities
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $cities = City::all();

        return $this->sendResponse($cities->toArray(), 'cities retrieved successfully.');
    }

}
