<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AboutController;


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
    return view('profile')
        ;
});
Route::get('/', [AboutController::class, 'profiles']);
// Route::get('/about-me', 'AboutController@aboutMe');
Route::get('/about', [AboutController::class, 'skills']);
Route::resource('articles', ArticleController::class);
// Route::resource('about', AboutController::class);


Route::get('/assets/css/{file}', 'AssetController@css')->where('file', '.*\.css');
Route::get('/assets/js/{file}', 'AssetController@css')->where('file', '.*\.js');