<?php
use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\PeopleController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\TruckKindController;
use App\Http\Controllers\TruckController;



Route::get('/', function () {
    return view ('index');
});

Route::get('/about', function () {
    return view ('about');
});


Route::get('/contact', function () {
    return view ('contact');
});

Route::get('/project', function () {
    return view ('project');
});

Route::get('/service', function () {
    return view ('service');
});
Route::get('truck_kind_store', [TruckKindController::class,'store']);


Route::get('/truck/list', [TruckController::class, 'index']);
Route::get('/truck/create', [TruckController::class, 'create']);
Route::post('/truck/store', [TruckController::class, 'store']);