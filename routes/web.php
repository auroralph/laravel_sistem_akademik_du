<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgdiController;
use App\Http\Controllers\PribadisController;
use App\Http\Controllers\MahasiswaController;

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

Route::get('/', function () {return view('welcome');
Route::get('/', [HomeController::class, 'index'])->name('home.index');
});
Route::resource('progdi', ProgdiController::class);
Route::resource('pribadi', PribadisController::class);
Route::resource('home', HomeController::class);
Route::resource('mahasiswa', MahasiswaController::class);
Route::get('/home', [HomeController::class, 'index'])->name('home.index');
Route::get('/search', [MahasiswaController::class, 'search'])->name('search');
Route::get('/mahasiswa/daftar/{id}','App\Http\Controllers\MahasiswaController@daftar');