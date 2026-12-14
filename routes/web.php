<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ElectricityBillController;

// Route::view('/', 'welcome')->name('home');
// Route::view('bills', 'bills')->name('bills');




Route::get('/', [ElectricityBillController::class, 'index'])
    ->name('bills.index');

Route::post('/upload', [ElectricityBillController::class, 'upload'])
    ->name('bills.upload');


Route::post('/submit', [ElectricityBillController::class, 'submit'])
    ->name('bills.submit');

Route::get('/upload', [ElectricityBillController::class, 'review'])
    ->name('bills.review');

Route::post('/validate-fields', [ElectricityBillController::class, 'validateFields'])
    ->name('bills.validate');

Route::get('/preview/{filename}', [ElectricityBillController::class, 'preview'])
    ->name('bills.preview');