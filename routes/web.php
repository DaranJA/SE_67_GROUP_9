<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\StudioController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudioRentController;
use App\Http\Controllers\StudioManageController;
use App\Http\Controllers\ChefController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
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
Route::get('/studio/all', [StudioController::class, 'userindex'])->name('studio.userindex');

Route::get('/studio/rent/{id}', [StudioRentController::class, 'create'])->name('studio.rent');
Route::post('/studio/rent/{id}', [StudioRentController::class, 'store'])->name('studio.rent.store');
Route::get('/studio/manage', [StudioManageController::class, 'index'])->name('studio.manage');
Route::get('/studio/manage/approve/{id}', [StudioManageController::class, 'approve']);
Route::post('/studio/manage/decline/{id}', [StudioManageController::class, 'reject'])->name('studio.manage.decline');
Route::post('/studio/manage/reject/{id}', [StudioManageController::class, 'reject'])->name('studio.reject');

Route::get('/studio/mybooking', [StudioManageController::class, 'chefbookingindex'])->name('chef.booking');

// แก้ไข route สำหรับการชำระเงินให้ชี้ไปที่ StudioRentController
Route::post('/studio/payment/complete/{id}', [StudioRentController::class, 'completePayment'])->name('studio.payment.complete');

Route::get('/studio/manage/equipment/{bookingId}', [StudioManageController::class, 'getEquipmentDetails'])->name('studio.equipment.details');
Route::post('/studio/manage/equipment/confirm', [StudioManageController::class, 'confirmEquipmentStatus'])->name('equipment.confirm');

Route::get('/chef', function () {
    return view('chef/navbarchef');
});
Route::middleware(['auth'])->group(function() {
    Route::get('/chef/mymenu', [App\Http\Controllers\ChefController::class, 'myMenu'])->name('chef.mymenu');
    Route::get('/chef/mymenu/create', [App\Http\Controllers\ChefController::class, 'createMenu'])->name('chef.menu.create');
    Route::post('/chef/mymenu/store', [App\Http\Controllers\ChefController::class, 'storeMenu'])->name('chef.menu.store');
    Route::get('/chef/mymenu/edit/{id}', [App\Http\Controllers\ChefController::class, 'editMenu'])->name('chef.menu.edit');
    Route::post('/chef/mymenu/update/{id}', [App\Http\Controllers\ChefController::class, 'updateMenu'])->name('chef.menu.update');
    Route::delete('/chef/mymenu/delete/{id}', [App\Http\Controllers\ChefController::class, 'deleteMenu'])->name('chef.menu.delete');
    Route::get('/course/mycourse', [CourseController::class, 'myCourse'])->name('course.myCourse');
    Route::get('/chef/courses', [CourseController::class, 'myCourses'])->name('chef.courses');
    Route::get('/allcourse', [CourseController::class, 'main'])->name('course.main');
    Route::get('/course/detail/{id}', [CourseController::class, 'detail'])->name('course.detail');
    Route::post('/course/{id}/register', [CourseController::class, 'register'])->name('course.register');
    Route::get('/course/registered', [CourseController::class, 'registeredCourses'])->name('course.registered');
    Route::get('/course/mycourse/search', [CourseController::class, 'myCourseSearch'])->name('course.myCourseSearch');
    Route::get('/course/main/search', [CourseController::class, 'mainSearch'])->name('course.mainSearch');
    Route::get('/chef/create-course', [App\Http\Controllers\ChefController::class, 'createCourse'])->name('chef.createCourse');
    Route::post('/chef/course/store', [CourseController::class, 'store'])->name('course.store');
    Route::post('/course/{id}/payment', [CourseController::class, 'payment'])->name('course.payment');
    Route::get('/chef/courses/{id}/edit', [CourseController::class, 'edit'])->name('chef.courses.edit');
    Route::put('/chef/courses/{id}', [CourseController::class, 'update'])->name('chef.courses.update');
    Route::delete('/chef/courses/{course}/delete', [ChefController::class, 'deleteCourse'])->name('chef.courses.delete');
    Route::post('/chef/courses/{id}/open', [CourseController::class, 'openCourse'])->name('chef.courses.open');
    Route::post('/chef/courses/{id}/close', [CourseController::class, 'closeCourse'])->name('chef.courses.close');
    Route::post('/chef/courses/{id}/complete', [CourseController::class, 'completeCourse'])->name('chef.courses.complete');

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
    Route::get('/course/all', [CourseController::class, 'main'])->name('course.main');

        //Admin

                // user
                Route::get('admin/home',[AdminController::class,'user'])->name('admin.home');
                Route::get('admin/userprofile/{id}', [AdminController::class,'profileUser'])->name('admin.userprofile');
                Route::post('admin/updateuser/{id}', [AdminController::class, 'updateUser'])->name('admin.updateuser');
                Route::delete('admin/deleteuser/{id}', [AdminController::class, 'destroy'])->name('admin.deleteuser');
                Route::get('admin/searchUser', [AdminController::class, 'searchUser'])->name('admin.searchUser');
                Route::get('user/formedit_address', [UserController::class, 'formedit_address'])->name('user.formedit_address');
                Route::get('user/deleteAddress/{idLocation}', [UserController::class, 'deleteAddress'])->name('user.deleteAddress');
                Route::post('user/editaddress', [UserController::class, 'editAddress'])->name('user.edit_address');

               
                //chef
                Route::get('admin/chefmanage',[AdminController::class,'chefmanage'])->name('admin.chefmanage');
                Route::get('admin/confirmchef', [AdminController::class,'chefconfirm'])->name('admin.confirmchef');
                Route::get('admin/checkchef/{idChef}/{idAccount}', [AdminController::class, 'verifyChef'])->name('admin.checkchef');
                Route::post('admin/updateChefStatus/{idChef}/{idAccount}', [AdminController::class, 'updateChefStatus'])->name('admin.updateChefStatus');
                Route::get('admin/searchChef', [AdminController::class, 'searchChef'])->name('admin.searchChef');


                //shop
                Route::get('admin/shopmanage',[AdminController::class,'shopmanage'])->name('admin.shopmanage');
                Route::get('admin/confirmshop', [AdminController::class,'shopconfirm'])->name('admin.confirmshop');
                Route::get('admin/checkshop/{idShop}/{idAccount}', [AdminController::class, 'verifyShop'])->name('admin.checkshop');
                Route::post('admin/updateShopStatus/{idShop}/{idAccount}', [AdminController::class, 'updateShopStatus'])->name('admin.updateShopStatus');
                Route::get('admin/searchShop', [AdminController::class, 'searchShop'])->name('admin.searchShop');

                //
                Route::get('admin/studiomanage',[AdminController::class,'studiomanage'])->name('admin.studiomanage');
                Route::get('admin/confirmstudio', [AdminController::class,'studioconfirm'])->name('admin.confirmstudio');
                Route::get('admin/checkstudio/{idStudio}/{idAccount}', [AdminController::class, 'verifyStudio'])->name('admin.checkstudio');
                Route::post('admin/updateStudioStatus/{idStudio}/{idAccount}', [AdminController::class, 'updateStudioStatus'])->name('admin.updateStudioStatus');
                Route::get('admin/searchStudio', [AdminController::class, 'searchStudio'])->name('admin.searchStudio');

               
                //Test function 
                Route::get('admin/test', [AdminController::class,'getRole']);
                Route::get('admin/test2', [ShopController::class,'testShopIngredient']);
                //Test function 

        //Admin

        //Main
            
            Route::post('login/changerole', [LoginController::class,'changerole'])->name('login.changerole');
            
            Route::get('user/profile', [UserController::class,'index'])->name('user.index');
            Route::get('user/formeditprofile', [UserController::class,'formeditprofile'])->name('user.formeditprofile');
            Route::post('user/editprofile', [UserController::class,'editprofile'])->name('user.editprofile');
            Route::get('user/mainshop', [ShopController::class,'mainshop'])->name('user.mainshop');
            Route::get('user/formchef', [UserController::class,'formchef'])->name('user.formchef');
            Route::get('user/formshop', [UserController::class,'formshop'])->name('user.formshop');
            Route::get('user/formstudio', [UserController::class,'formstudio'])->name('user.formstudio');
            Route::post('user/chef', [UserController::class,'chef'])->name('user.chef');
            Route::post('user/shop', [UserController::class,'shop'])->name('user.shop');
            Route::post('user/studio', [UserController::class,'studio'])->name('user.studio');
            Route::get('user/checkrole', [UserController::class,'checkrole'])->name('user.checkrole');
            Route::get('search/shop-by-ingredient', [ShopController::class, 'searchShopByIngredient'])->name('shop.searchByIngredient');
            Route::get('/ajax/all-shops', [ShopController::class, 'getAllShopsAjax'])->name('shop.all.ajax');

            Route::get('studio', [StudioController::class,'index'])->name('studio.index');
            Route::get('course/main', [CourseController::class,'main'])->name('course.main');
            Route::get('user/address', [UserController::class,'address'])->name('user.address');
            Route::post('user/address', [UserController::class,'add_address'])->name('user.add_address');


         //Main
         //Shop
         Route::get('/shop/orders', [ShopController::class, 'order'])->name('shop.orders');

            Route::get('shop/main', [ShopController::class,'main'])->name('shop.main');
            Route::get('manageshop', [ShopController::class,'myShops'])->name('shop.manageshop');
            Route::get('shopfrontMain/{id}', [ShopController::class,'selectShopFirstPage'])->name('shop.shopfrontMain');
            Route::get('shopfrontProduct/{id}', [ShopController::class,'selectShopProduct'])->name('shop.shopfrontProduct');
            Route::get('productdetail/{idShop}/{idProduct}', [ShopController::class,'editProduct'])->name('shop.editProduct');
            Route::get('addproduct', [ShopController::class,'addProduct'])->name('shop.addProduct');
            Route::post('storeProduct', [ShopController::class,'storeProduct'])->name('shop.storeProduct');
            Route::post('updateProduct', [ShopController::class,'updateProduct'])->name('shop.updateProduct');
            Route::delete('destroyProduct/{idProduct}', [ShopController::class, 'destroyProduct'])->name('shop.destroyProduct');
            Route::get('orderhistory', [ShopController::class, 'shopOrderHistory'])->name('shop.shopOrderHistory');

            Route::get('/orderstatus', function () {
                return view('shop.orderstatus');
            });
            
            
            Route::post('addToCart', [OrderController::class, 'addTocart'])->name('order.addTocart');
            Route::get('cart', [OrderController::class, 'checkCart'])->name('order.checkCart');
            Route::post('order/store', [OrderController::class, 'store'])->name('order.store');
            Route::get('/checkout', [OrderController::class, 'viewCheckout'])->name('checkout.view');
            Route::delete('/cart/delete/{id}', [OrderController::class, 'destroy'])->name('cart.delete');
            Route::delete('/cart/deleteByShop/{idShop}', [OrderController::class, 'deleteByShop'])->name('cart.deleteByShop');


            Route::post('order/updatestatus', [ShopController::class, 'updateStatus'])->name('order.updateStatus');
            Route::post('order/updateShipping', [ShopController::class, 'updateShipping'])->name('order.updateShipping');
            Route::post('order/updateComplete', [ShopController::class, 'updateComplete'])->name('order.updateComplete');
            Route::post('/order/confirm-received/{id}', [OrderController::class, 'confirmReceived'])->name('order.confirmReceived');



          

            
            


        //Shop
    });