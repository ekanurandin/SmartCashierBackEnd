<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Products
Route::get('/products', 'App\Http\Controllers\ProductController@index');
Route::post('/products', 'App\Http\Controllers\ProductController@store');
Route::get('/products/{id}', 'App\Http\Controllers\ProductController@show');
Route::put('/products/{id}', 'App\Http\Controllers\ProductController@update');
Route::delete('/products/{id}', 'App\Http\Controllers\ProductController@destroy');

// Inventory
Route::get('/inventory', 'App\Http\Controllers\InventoryController@index');
Route::put('/inventory/{id}', 'App\Http\Controllers\InventoryController@updateStock');

// Transactions
Route::get('/transactions', 'App\Http\Controllers\TransactionController@index');
Route::post('/transactions', 'App\Http\Controllers\TransactionController@store');
Route::get('/transactions/{id}', 'App\Http\Controllers\TransactionController@show');

// AI Recommendations
Route::get('/recommendations', 'App\Http\Controllers\RecommendationController@index');
Route::post('/recommendations/refresh', 'App\Http\Controllers\RecommendationController@refresh');

// Customers
Route::get('/customers', 'App\Http\Controllers\CustomerController@index');
Route::post('/customers', 'App\Http\Controllers\CustomerController@store');
Route::get('/customers/{id}', 'App\Http\Controllers\CustomerController@show');
Route::put('/customers/{id}', 'App\Http\Controllers\CustomerController@update');
Route::delete('/customers/{id}', 'App\Http\Controllers\CustomerController@destroy');

// Reports
Route::get('/reports/sales', 'App\Http\Controllers\ReportController@sales');
Route::get('/reports/inventory', 'App\Http\Controllers\ReportController@inventory');
Route::get('/reports/customers', 'App\Http\Controllers\ReportController@customers');
Route::get('/reports/financial', 'App\Http\Controllers\ReportController@financial');

// Users
Route::get('/users', 'App\Http\Controllers\UserController@index');
Route::post('/users', 'App\Http\Controllers\UserController@store');
Route::get('/users/{id}', 'App\Http\Controllers\UserController@show');
Route::put('/users/{id}', 'App\Http\Controllers\UserController@update');
Route::delete('/users/{id}', 'App\Http\Controllers\UserController@destroy');