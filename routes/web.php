<?php
use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\PeopleController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\TruckKindController;
use App\Http\Controllers\TruckController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StoreServiceRequest;






// Route::get('/', function () {
//     return view ('index');
// });

// Route::get('/about', function () {
//     return view ('about');
// });


// Route::get('/contact', function () {
//     return view ('contact');
// });

// Route::get('/project', function () {
//     return view ('project');
// });

// Route::get('/service', function () {
//     return view ('service');
// });
// Route::get('truck_kind_store', [TruckKindController::class,'store']);


// Route::get('/truck/list', [TruckController::class, 'index']);
// Route::get('/truck/create', [TruckController::class, 'create']);
// Route::post('/truck/store', [TruckController::class, 'store']);

Route::get('/service_form', [ServiceController::class, 'form'])->name('service.request');
Route::post('/service_store', [ServiceController::class, 'store'])->name('service.store');
Route::get('/service_result', [ServiceController::class, 'result'])->name('service.result');

