<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\StockProduitController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::redirect('/clients/Create', '/clients/create');
Route::redirect('/products/Create', '/products/create');

Route::resource('/clients', ClientController::class)
    ->whereNumber('client');

Route::resource('/products', ProduitController::class)
    ->whereNumber('product');

Route::resource('/stock-produits', StockProduitController::class)
    ->only(['index', 'update'])
    ->whereNumber('stock_produit');
