<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\City;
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


Route::get('/v1/cars', function (Request $request) {
	return 'From the server: details of two cars';
});

Route::get('/v1/carsjson', function (Request $request) {
	return response()->json([ 
		'cars'=> [ 
			'registration'=> 'ABC001', 
			'dateRegistered'=> '2019-01-01', 
			'color'=> 'black', 
			'make'=> 'tesla', 
			'model'=> 's'
		]
	], 200);
});

Route::get('/v1/cars2', 'CitiesController@get');

//resource vs apiResource: apiResource excludes create & edit 
Route::apiResource('/v1/cities', 'CitiesController');

Route::get('/v1/city/{id}', 'CitiesController@get');

Route::apiResource('/v1/streets', 'StreetsController');

// Route::apiResource('cities', 'CitiesController');
// Route::post('books/{book}/ratings', 'RatingController@store');