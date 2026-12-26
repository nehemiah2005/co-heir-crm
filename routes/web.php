<?php

use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

Route::get('/customers/addresses/cities', [CustomerController::class, 'ncrCities'])
    ->name('customers.addresses.cities');
Route::get('/customers/addresses/cities/{cityCode}/barangays', [CustomerController::class, 'ncrBarangays'])
    ->where('cityCode', '[0-9]{10}')
    ->name('customers.addresses.barangays');
Route::resource('customers', CustomerController::class);
Route::get('/', [CustomerController::class, 'index']);
Route::post('/customers/{customer}/services', [CustomerController::class, 'addServiceRecord'])->name('customers.services.store');