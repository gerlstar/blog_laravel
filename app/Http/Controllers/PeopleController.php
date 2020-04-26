<?php

namespace App\Http\Controllers;
use App\House;
use App\People;
use App\Street;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeopleController extends Controller {
	private $tableName = 'people';
	private $housesTblName = 'houses';
	private $houseCarTblName = 'house_car';

	public function home() {

		return view('pages.people');
	}

	public function getHouseStreetByPeople($people_name) {
		$house_id = People::where('name', '=', $people_name)->value('house_id');

		$house_collection = House::where('id', '=', $house_id)->get();
		$street_collection = Street::where('id', '=', $house_collection[0]->street_id)->get();

		$house2 = $house_collection->toArray();
		$streets = $street_collection->toArray();
		$house = $house2[0];
		$street = $streets[0];

		return $this->sendResponse($house['number'] . ' ' . $street['name'], 'House number and street retrieved successfully.');
	}

	//Same as above but using joins
	public function getHouseStreetByPeople2($people_name) {
		$house_id = People::where('name', '=', $people_name)->value('house_id');
		// dd($house_id);
		// print_r($house_id);
		// $results = {};

		if (is_null($house_id) === false) {
			$streets = DB::table($this->housesTblName)
				->join('people', 'houses.id', '=', 'people.house_id')
			//add the street table attributes
				->join('streets', 'houses.street_id', '=', 'streets.id')
			//filter the results to only show where house_id = $house_id
				->where('house_id', '=', $house_id) //works
			//only send over these attributs to Front-end
				->select('streets.name', 'houses.number')
				->get();

			$results = $streets[0];

		} else {
			//just return an empty object
			$results = (object) array();
		}
		// print_r($results);
		return $this->sendResponse($results, 'House number and street retrieved successfully.');
	}

	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index() {
		//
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
