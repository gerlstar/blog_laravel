<?php

use App\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
 */

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::get('/v1/city/{id}', function ($id) {
	return City::find($id)->streets()->where('id', 1)->first();
});

Route::get('/v1/cars', function (Request $request) {
	return 'From the server: details of two cars';
});

Route::get('/v1/carsjson', function (Request $request) {
	return response()->json([
		'cars' => [
			'registration' => 'ABC001',
			'dateRegistered' => '2019-01-01',
			'color' => 'black',
			'make' => 'tesla',
			'model' => 's',
		],
	], 200);
});

Route::get('/v1/cars2', 'CitiesController@get');

//resource vs apiResource: apiResource excludes create & edit
Route::apiResource('/v1/cities', 'CitiesController');

//api to get all streets in city_id
Route::get('/v1/cities/{city_id}/streets', 'CitiesController@getStreetsByCityId');

//api to get all houses in a city_id
Route::get('/v1/cities/{city_id}/houses', 'CitiesController@getHouses');

//api to get all people in a city_id
// Route::get('/v1/cities/{city_id}/peoples', 'CitiesController@getPeople');

//api to get all people given a city name
Route::get('/v1/cities/{city_name}/peoples', 'CitiesController@getPeopleByCityName');

Route::get('/v1/city/{id}', 'CitiesController@get');

Route::get('/v1/testResource/{id}', 'CitiesController@testResource');

Route::get('/v1/testResource2', 'CitiesController@testResource2');

/******** STREET API ********/
Route::apiResource('/v1/streets', 'StreetsController');

Route::get('/v1/street/{street_id}/people', 'StreetsController@getPeople');

Route::get('/v1/street/{street_id}/houses', 'StreetsController@getHouseByStreetId');

Route::get('/v1/street/{street_id}/house-with-car', 'StreetsController@getHouseWithCarByStreetId');

Route::get('/v1/street/{street_name}/cars', 'StreetsController@getCarsByStreetName');

/****** END STREET  API ********/

/****** CAR API ********/
Route::get('/v1/car/{license}/people-owner', 'CarController@getPeopleOwnerByLicense');
/****** END OF CAR API ******/

/****** PEOPLE API ********/
Route::get('/v1/people/{people_name}/house-street', 'PeopleController@getHouseStreetByPeople2');
/****** END OF PEOPLE API ******/

// Route::apiResource('cities', 'CitiesController');
// Route::post('books/{book}/ratings', 'RatingController@store');