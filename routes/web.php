<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssuranceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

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
    Route::get('/types',[\App\Http\Controllers\TypeController::class,"index"])->name("types");

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



require __DIR__.'/auth.php';
