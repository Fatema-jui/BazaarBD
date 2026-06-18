<?php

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

Route::get('/', function () {
    return view('welcome');
});
//Dashboard
Route::get('admin/dashboard',[AdminDashboardController::class,'dashboardIndex'])->name('admin.dashboard');

//Category Route
Route::get('/category',[CategoryController::class,'categoryIndex'])->name('category.list');
Route::get('/category_form',[CategoryController::class,'categoryForm'])->name('category.form');
Route::post('/category/store',[CategoryController::class,'categoryStore'])->name('category.store');
