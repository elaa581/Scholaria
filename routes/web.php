<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


Auth::routes();
Route::middleware('auth')->get('/profile/data', function (Request $request) {
    return $request->user(); // ✅ C’est mieux reconnu que auth()->user()
});
Route::middleware('auth')->put('/profile/update', [ProfileController::class, 'update']);
// ⚠️ mettre la catch-all tout à la fin
Route::get('{any}', function () {
    return view('app');
})->where('any', '.*');




