<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CoruseController;
use App\Http\Controllers\StudioController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ShopController;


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

Route::get('/studio', function () {
    return view('studio/main');
});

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

        // user
        Route::get('admin/home',[AdminController::class,'user'])->name('admin.home');
        Route::get('admin/edituser/{id}', [AdminController::class,'editUser'])->name('admin.edituser');
        Route::post('admin/updateuser/{id}', [AdminController::class, 'updateUser'])->name('admin.updateuser');
        Route::delete('admin/deleteuser/{id}', [AdminController::class, 'destroy'])->name('admin.deleteuser');

        //chef
        Route::get('admin/chefmanage',[AdminController::class,'chefmanage']);
        Route::get('admin/confirmchef', [AdminController::class,'chefconfirm']);
        Route::get('admin/checkchef', function () {
            return view('admin/checkchef');
        });

        //shop
        Route::get('admin/shopmanage',[AdminController::class,'shopmanage']);
        Route::get('admin/confirmshop', [AdminController::class,'shopconfirm']);
        Route::get('admin/checkshop', function () {
            return view('admin/checkshop');
        });

        //studio
        Route::get('admin/studiomanage',[AdminController::class,'studiomanage']);
        Route::get('admin/confirmstudio', [AdminController::class,'studioconfirm']);
        Route::get('admin/checkstudio', function () {
            return view('admin/checkstudio');
        });
        

        //Test function
        Route::get('admin/test', [AdminController::class,'getRole']);

        

        Route::get('studio/main', [StudioController::class,'main'])->name('studio.main');


        Route::get('course/main', [CoruseController::class,'main'])->name('course.main');

        Route::get('user/profile', [UserController::class,'index'])->name('user.index');

        Route::post('login/changerole', [LoginController::class,'changerole'])->name('login.changerole');

        Route::get('user/mainshop', [ShopController::class,'mainshop'])->name('user.mainshop');

        Route::get('shop/main', [ShopController::class,'main'])->name('shop.main');

       

    });