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

Route::get('admin/home',[admincontroller::class,'user']);

Route::get('admin/chefmanage',[admincontroller::class,'chefmanage']);

Route::get('admin/shopmanage',[admincontroller::class,'shopmanage']);

Route::get('admin/studiomanage',[admincontroller::class,'studiomanage']);

Route::get('admin/confirmchef',[admincontroller::class,'chefconfirm']);

Route::get('admin/confirmshop',[admincontroller::class,'shopconfirm']);

Route::get('admin/confirmstudio',[admincontroller::class,'studioconfirm']);

Route::get('admin/checkchef', function () {
    return view('admin/checkchef');
});

Route::get('admin/edituser', function () {
    return view('admin/edituser');
});

Route::fallback(function () {
    return "<h1>มึงพิมพ์อะไรของมึง</h1>";
});