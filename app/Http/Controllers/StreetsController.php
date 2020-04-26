<?php

namespace App\Http\Controllers;

use App\Car;
use App\Http\Resources\Car as CarResource;
use App\Street;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StreetsController extends Controller {

	private $tableName = 'streets';
	private $housesTblName = 'houses';
	private $houseCarTblName = 'house_car';

	/**
	 * Get people in a street
	 */
	public function getPeople($id) {

		$people = Street::find($id)->people;
		// return HouseResource::collection($houses)
		//return json format of the response
		return response()->json($people, 200);

	}

	/**
	 * Get all houses that has a car given the street id
	 */
	public function getHouseByStreetId($id) {
		$houses = Street::find($id)->houses;

		$houses_has_car = $houses->filter(function ($item) {
			return $item->has_car;
		})->values();

		// return HouseResource::collection($houses_has_car);
		return $houses_has_car;

	}

	public function getHouseWithCarByStreetName($street_name) {

		$street_id = DB::table($this->tableName)
			->where('name', '=', $street_name)
			->value('id');
		// dd($streets);

		$houses_has_car = DB::table($this->housesTblName)
		// ->where('name', '=', $street_name)
			->where('street_id', '=', $street_id)
			->where(function ($query) {
				$query->where('has_car', '=', 1);
			})

			->get();

		return $houses_has_car;
	}

	/**
	 * Get all cars in a street
	 */
	public function getCarsByStreetName($street_name) {
		$houses_has_car = $this->getHouseWithCarByStreetName($street_name);
		// dd($houses_has_car);
		$house_id_arr = [];

		foreach ($houses_has_car as $house) {
			array_push($house_id_arr, $house->id);
		}

		//query our house_car table that has house ids that are in array $house_id_arr
		$house_cars = DB::table($this->houseCarTblName)
			->whereIn('house_id', $house_id_arr)
			->get();

		$cars = DB::table('cars')
			->whereIn('id', $house_id_arr)->get();

		return CarResource::collection($cars);

	}

	public function home() {
		$streets = Street::all();
		$selectedStreet = Street::first()->name;

		return view('pages.street', compact('streets', 'selectedStreet'));
	}
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index() {
		$streets = Street::all();

		return $this->sendResponse($streets->toArray(), 'streets retrieved successfully.');
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function create() {
		//
	}

	/**
	 * Store a newly created resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return \Illuminate\Http\Response
	 */
	public function store(Request $request) {
		//
	}

	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function show($id) {
		//
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function edit($id) {
		//
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function update(Request $request, $id) {
		//
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function destroy($id) {
		//
	}
}
