<?php
//Website Controller
use App\Http\Controllers\Frontend\WebsiteController;
use App\Http\Controllers\Frontend\WebAuthController;
use App\Http\Controllers\Frontend\WebSellerController;


//Admin Panel
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SellerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\OrderItemController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\WishListController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Frontend\AuthController;

Route::get('/', function () {
    return view('welcome');
});
//Website Route
Route::get('/website',[WebsiteController::class,'websiteIndex'])->name('website');
//Registration and Login
Route::get('/register',[WebAuthController::class,'register'])->name('register');
Route::post('register-store',[WebAuthController::class,'registerStore'])->name('register.store') ;
Route::get('/login',[WebAuthController::class,'login'])->name('login');
Route::post('/login-store',[WebAuthController::class,'loginStore'])->name('login.store');
Route::post('/logoout',[WebAuthController::class,'logout'])->name('logout');

//seller route
Route::get('/seller_registration',[WebSellerController::class,'sellerRegistration'])->name('seller.registration');

//Admin panel
//Dashboard
Route::get('/admin/dashboard',[AdminDashboardController::class,'dashboardIndex'])->name('admin.dashboard');

//Category Route
Route::get('/category',[CategoryController::class,'categoryIndex'])->name('category.list');
Route::get('/category_form',[CategoryController::class,'categoryForm'])->name('category.form');
Route::post('/category/store',[CategoryController::class,'categoryStore'])->name('category.store');
