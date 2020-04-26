<?php

namespace App\Http\Controllers;
use App\Car;
use App\Http\Resources\People as PeopleResource;
use App\People;
use Illuminate\Support\Facades\DB;

class CarController extends Controller {
	private $tableName = 'cars';
	private $housesTblName = 'houses';
	private $houseCarTblName = 'house_car';

	public function home() {

		return view('pages.car');
	}

	public function getPeopleOwnerByLicense($license) {
		//get the single car with $license
		$car_id = Car::where('license_plate', '=', $license)->value('id');

		// find the house that has the car_id = $car_id
		$house_id = DB::table($this->houseCarTblName)
			->where('car_id', '=', $car_id)
			->value('house_id');

		// dd($house_id);

		//get the people who is a car owner & has hosue_id = $house_id
		$people = People::where('house_id', '=', $house_id)
			->where('is_car_owner', '=', 1)
			->get();

		// dd($people);
		return PeopleResource::collection($people);

	}
}
