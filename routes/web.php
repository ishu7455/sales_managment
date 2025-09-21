<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\ManagerLoginController;

Route::get('/admin/login', [AdminLoginController::class,'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class,'login']);
Route::get('/admin/logout', [AdminLoginController::class,'logout'])->name('admin.logout');


Route::get('/manager/login', [ManagerLoginController::class,'showLoginForm'])->name('manager.login');
Route::post('/manager/login', [ManagerLoginController::class,'login']);
Route::get('/manager/logout', [AdminLoginController::class,'logout'])->name('manager.logout');


Route::middleware('auth')->group(function(){
    Route::get('/', [DashboardController::class,'index'])->name('dashboard');
    Route::get('/products', [ProductController::class,'index'])->name('products.index');
    Route::post('/products', [ProductController::class,'store'])->name('products.store');
    Route::patch('/products/{product}', [ProductController::class,'update'])->name('products.update');
    Route::get('/products/load-more', [ProductController::class,'loadMore'])->name('products.load_more');
   
    Route::middleware('role:admin')->group(function(){
        Route::post('/products/ajax-create', [ProductController::class,'ajaxCreate'])->name('products.ajax_create');
        Route::post('/products/ajax-update-price', [ProductController::class, 'ajaxUpdatePrice']);
        Route::post('/sales', [SaleController::class,'store'])->name('sales.store');

    });
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
