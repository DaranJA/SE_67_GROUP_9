<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\StudioController;
use App\Http\Controllers\CoruseController;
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

//ของ neo
Route::get('/nav', function () {
    return view('layouts/navbaruser');
});

Route::get('/studio', [StudioController::class, 'index'])->name('studio.index');
Route::get('/studio/detail/{id}', [StudioController::class, 'detail'])->name('studiodetail');
Route::get('/studio/rent/{id}', [StudioController::class, 'rent'])->name('studio.rent');
Route::delete('/studio/picture/{id}', [StudioController::class, 'deletePicture'])->name('studio.picture.delete');
Route::post('/studio/upload-picture/{id}', [StudioController::class, 'uploadPicture'])->name('studio.uploadPicture');
Route::post('/studio/update/{id}', [StudioController::class, 'update'])->name('studio.update');
Route::delete('/studio/kitchen/{id}', [StudioController::class, 'destroyKitchen'])->name('studio.kitchen.delete');
Route::post('/studio/add-equipment', [StudioController::class, 'addEquipment'])->name('studio.addEquipment');
Route::get('/studio/edit/{id}', [StudioController::class, 'edit'])->name('studio.edit');
Route::get('/studio/mystudios', [StudioController::class, 'myKitchens'])->name('studio.myKitchens');
Route::get('/studio/create', [StudioController::class, 'create'])->name('studio.create');
Route::post('/studio/store', [StudioController::class, 'store'])->name('studio.store');

Route::get('/studio/mystudios/search', [StudioController::class, 'searchMyStudio'])->name('mystudio.search');
Route::get('/studio/search', [StudioController::class, 'searchStudios'])->name('studio.search');


Route::get('/chef', function () {
    return view('chef/navbarchef');
});

Route::get('/chef/mymenu', function () {
    return view('chef/mymenu');
});


Route::get('/aa', [LoginController::class, 'hashAllPasswords']);

Route::get('/logout', [LoginController::class, 'logout'])->name('login.logout');

Route::get('/', function () {
    return view('form_login');
});

Route::post('/form_register/register', [LoginController::class, 'register'])->name('login.register');



Route::post('/form_login', [LoginController::class, 'login'])->name('login.login');
// Route::get('/form_login', [LoginController::class, 'login'])->name('login.login');

Route::get('/form_login', [LoginController::class, 'form_login'])->name('login.form_login');


Route::get('/form_register', [LoginController::class, 'form_register'])->name('login.form_register');

Route::middleware(['auth'])->group(function () {    


    Route::get('user/maincourse', function () {
        // สร้าง Role เองเป็น Array
        $roles = [
            ['id' => 1, 'name' => 'Chef'],
            ['id' => 2, 'name' => 'Shop'],
            ['id' => 3, 'name' => 'Studio'],
        ];
    
        // ส่งไปยัง View
        return view('user/maincourse', compact('roles'));
    });

        Route::get('admin/home',[AdminController::class,'user'])->name('admin.home');

        Route::get('admin/chefmanage',[AdminController::class,'chefmanage']);

        Route::get('admin/shopmanage',[AdminController::class,'shopmanage']);

        Route::get('admin/studiomanage',[AdminController::class,'studiomanage']);

        Route::get('admin/confirmchef', [AdminController::class,'chefconfirm']);

        Route::get('admin/confirmshop', [AdminController::class,'shopconfirm']);

        Route::get('admin/confirmstudio', [AdminController::class,'studioconfirm']);

        Route::get('admin/checkchef', function () {
            return view('admin/checkchef');
        });

        Route::get('admin/checkshop', function () {
            return view('admin/checkshop');
        });

        Route::get('admin/checkstudio', function () {
            return view('admin/checkstudio');
        });

        Route::get('admin/edituser', function () {
            return view('admin/edituser');
        });

        Route::get('studio', [StudioController::class,'index'])->name('studio.index');


        Route::get('course/main', [CoruseController::class,'main'])->name('course.main');

        Route::get('user/profile', [UserController::class,'index'])->name('user.index');

        Route::post('login/changerole', [LoginController::class,'changerole'])->name('login.changerole');

       

    });