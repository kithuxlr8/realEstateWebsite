<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware('auth')->group(function(){
    Route::get('/properties/create',[PropertyController::class,'create']);
    Route::post('/properties',[PropertyController::class,'store']);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/properties',[PropertyController::class,'index']);
    Route::get('/my-properties',[PropertyController::class,'myProperties']);
    Route::get('/properties/{property}/edit',[PropertyController::class,'edit']);
    Route::put('/properties/{property}',[PropertyController::class,'update']);
    Route::delete('/properties/{property}',[PropertyController::class,'destroy']);
});



require __DIR__.'/auth.php';
