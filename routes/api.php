<?php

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

//api to get all people given a city name
Route::get('/v1/cities/{city_name}/peoples', 'CitiesController@getPeopleByCityName');

/******** STREET API ********/
Route::get('/v1/street/{street_name}/cars', 'StreetsController@getCarsByStreetName');

/****** END STREET  API ********/

/****** CAR API ********/
Route::get('/v1/car/{license}/people-owner', 'CarController@getPeopleOwnerByLicense');
/****** END OF CAR API ******/

/****** PEOPLE API ********/
Route::get('/v1/people/{people_name}/house-street', 'PeopleController@getHouseStreetByPeople2');
/****** END OF PEOPLE API ******/
