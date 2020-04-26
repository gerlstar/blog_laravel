<?php

namespace App\Http\Controllers;

use App\City;
use App\Http\Resources\City as CityResource;
use App\Http\Resources\People as PeopleResource;
use App\Http\Resources\Street as StreetResource;
use App\People;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CitiesController extends Controller {

	private $tableName = 'cities';
	private $housesTblName = 'houses';
	private $houseCarTblName = 'house_car';

	//
	public function home() {
		return 'this is homdsgasdgae';
	}

	public function testResource($id) {
		return new CityResource(City::find($id));
	}

	public function testResource2() {
		return CityResource::collection(City::all());
	}

	public function getHouses($id) {

		$houses = City::find($id)->houses;
		// return HouseResource::collection($houses);
		//return json format of the response
		return response()->json($houses, 200);
		// return view('team.show', compact('goals'));

	}

	/**
	 * Get all people in a city, given the city id
	 */
	public function getPeople($id) {
		$houses = City::find($id)->houses;
		$house_ids = [];

		foreach ($houses as $key => $value) {
			array_push($house_ids, $value['id']);
		}

		//fetch all people where the house_id FK is the $house_ids array
		$people = People::whereIn('house_id', $house_ids)->get();

		return PeopleResource::collection($people);
	}

	public function getPeopleByCityName($city_name) {
		$city_id = DB::table($this->tableName)
			->where('name', '=', $city_name)
			->value('id');

		$houses = City::find($city_id)->houses;
		$house_ids = [];

		foreach ($houses as $key => $value) {
			array_push($house_ids, $value['id']);
		}

		//fetch all people where the house_id FK is the $house_ids array
		$people = People::whereIn('house_id', $house_ids)->get();

		return PeopleResource::collection($people);
	}

	public function getStreetsByCityId($id) {
		$streets = City::find($id)->streets;

		//return json format of the response
		// return response()->json($streets, 200);

		//return data using StreetResource
		return StreetResource::collection($streets);
		// return $this->sendResponse($streets, 'streets retrieved successfully.');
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
	 * $streets = App\City::find(1)->streets;

	foreach ($streets as $street) {
	//
	}
	 */

	/**
	 * Get all cities
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index() {
		$cities = City::all();
		$selectedCity = City::first()->name;
		// dd($selectedCity);
		// return $cities;
		// return view('welcome', ['cities' => $cities]);
		return view('welcome', compact('cities', 'selectedCity'));
	}

}
