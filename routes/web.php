<?php

use App\Http\Controllers\AssuranceController;
use App\Http\Controllers\TypeController;
use App\Models\Assurance;
use Illuminate\Support\Facades\Route;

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
    return  to_route('assurances');
});

//Assurance
Route::get('/assurances', [AssuranceController::class,"index"])->name("assurances");
Route::get('/createAssurance',[AssuranceController::class,"create"])->name("createAssurance");
Route::post('/storeAssurance',[AssuranceController::class,"store"])->name("storeAssurance");
Route::delete('/deleteAssurance/{id}',[AssuranceController::class,"delete"])->name("deleteAssurance");
Route::get('/editAssurance/{id}',[AssuranceController::class,"edit"])->name("editAssurance");
Route::put('/updateAssurance',[AssuranceController::class,"update"])->name("updateAssurance");

//Type
Route::get('/types',[TypeController::class,"index"])->name("types");

