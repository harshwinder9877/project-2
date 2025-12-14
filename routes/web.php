<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    $states = DB::table('states')->orderBy('name')->get();
    return view('home', ['states' => $states]);
});


Route::get('/results', function () {

    // validate state and dates
    request()->validate([
        'state_id' => 'required',
        'check_in' => 'required|date|after_or_equal:today',
        'check_out' => 'required|date|after:check_in',
    ]);

    $stateId = request('state_id');

    // get cities for the selected state
    $cities = DB::table('cities')
        ->join('places', 'places.city_id', '=', 'cities.id')
        ->where('cities.state_id', $stateId)
        ->select('cities.id', 'cities.name')
        ->distinct()
        ->orderBy('cities.name')
        ->get();

    // default values
    $searched = request()->has('do_search');
    $rooms = (int) request('rooms', 1);
    $guests = (int) request('guests', 1);

    if ($rooms < 1) $rooms = 1;
    if ($guests < 1) $guests = 1;

    $places = collect();

    // search listings only if user clicked search
    if ($searched) {

        request()->validate([
            'city_id' => 'required',
            'rooms' => 'required|integer|min:1',
            'guests' => 'required|integer|min:1',
        ]);

        $places = DB::table('places')
            ->where('city_id', request('city_id'))
            ->where('number_rooms', '>=', $rooms)
            ->where('max_guest', '>=', $guests)
            ->orderBy('name')
            ->get();
    }

    return view('results', [
        'cities' => $cities,
        'state_id' => $stateId,
        'check_in' => request('check_in'),
        'check_out' => request('check_out'),

        'searched' => $searched,
        'rooms' => $rooms,
        'guests' => $guests,
        'places' => $places,
    ]);
});


/*
|--------------------------------------------------------------------------
| Book Page
|--------------------------------------------------------------------------
| Shows booking confirmation details
*/
Route::get('/book', function () {

    request()->validate([
        'place_id' => 'required',
        'check_in' => 'required|date|after_or_equal:today',
        'check_out' => 'required|date|after:check_in',
    ]);

    $place = DB::table('places')
        ->join('users', 'users.id', '=', 'places.user_id')
        ->where('places.id', request('place_id'))
        ->select('places.*', 'users.first_name', 'users.last_name')
        ->first();

    if (!$place) {
        return redirect('/');
    }

    $nights = (new DateTime(request('check_in')))
        ->diff(new DateTime(request('check_out')))
        ->days;

    return view('book', [
        'place' => $place,
        'check_in' => request('check_in'),
        'check_out' => request('check_out'),
        'nights' => $nights,
    ]);
});


/*
|--------------------------------------------------------------------------
| Confirm Page
|--------------------------------------------------------------------------
| Final thank you page
*/
Route::post('/confirm', function () {
    return view('confirm');
});