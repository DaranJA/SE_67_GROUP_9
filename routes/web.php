<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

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
    return view('welcome');
});

Route::get('admin/home',[AdminController::class,'user']);

Route::get('admin/chefmanage',[AdminController::class,'chefmanage']);

Route::get('admin/shopmanage',[AdminController::class,'shopmanage']);

Route::get('admin/studiomanage',[AdminController::class,'studiomanage']);

Route::get('admin/confirmchef', function () {
    return view('admin/confirmchef');
});

Route::get('admin/confirmshop', function () {
    return view('admin/confirmshop');
});

Route::get('admin/confirmstudio', function () {
    return view('admin/confirmstudio');
});

Route::get('admin/edituser', function () {
    return view('admin/edituser');
});

Route::fallback(function () {
    return "<h1>มึงพิมพ์อะไรของมึง</h1>";
});