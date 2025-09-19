<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::controller(ProductController::class)
    ->prefix('/products')
    ->name('products.')
    ->group(static function (): void {
        route::get('', 'list')->name('list');
        route::get('/create', 'showCreateForm')->name('create-form');
        route::post('/create', 'create')->name('create');
        route::prefix('/{product}')->group(static function (): void {
            route::get('', 'view')->name('view');
            route::get('/update', 'showUpdateForm')->name('update-form');
            route::post('/update', 'update')->name('update');
            route::post('/delete', 'delete')->name('delete');
            Route::prefix('/shops')->group(static function (): void {
                Route::get('', 'viewShops')->name('view-shops');
                Route::get('/add', 'showAddShopsForm')->name('add-shops-form');
                Route::post('/add', 'addShop')->name('add-shop');
                Route::post('/remove', 'removeShop')->name('remove-shop');
            });
        });
    });
Route::controller(ShopController::class)
    ->prefix('/shops')
    ->name('shops.')
    ->group(static function (): void {
        route::get('', 'list')->name('list');
        route::get('/create', 'showCreateForm')->name('create-form');
        route::post('/create', 'create')->name('create');
        route::prefix('/{product}')->group(static function (): void {
            route::get('', 'view')->name('view');
            route::get('/update', 'showUpdateForm')->name('update-form');
            route::post('/update', 'update')->name('update');
            route::post('/delete', 'delete')->name('delete');
            Route::prefix('/products')->group(static function (): void {
                Route::get('', 'viewProducts')->name('view-products');
                Route::get('/add', 'showAddProductForm')->name('add-product-form');
                Route::post('/add', 'addProduct')->name('add-product');
                Route::post('/remove', 'removeProduct')->name('remove-product');



            });
        });
    });
Route::controller(CategoryController::class)
    ->prefix('/categorys')
    ->name('categorys.')
    ->group(static function (): void {
        route::get('', 'list')->name('list');
        route::get('/create', 'showCreateForm')->name('create-form');
        route::post('/create', 'create')->name('create');
        route::prefix('/{product}')->group(static function (): void {
            route::get('', 'view')->name('view');
            route::get('/update', 'showUpdateForm')->name('update-form');
            route::post('/update', 'update')->name('update');
            route::post('/delete', 'delete')->name('delete');
            Route::prefix('/products')->group(static function (): void {
                Route::get('', 'viewProducts')->name('view-products');
                Route::get('/add', 'showAddCateForm')->name('add-cate-form');
                Route::post('/add', 'addCate')->name('add-cate');
            });
        });
    });
