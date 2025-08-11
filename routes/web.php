<?php

use App\Http\Controllers\apply_page;
use App\Http\Controllers\Formsender_1;
use App\Http\Controllers\Formsender_2;
use App\Http\Controllers\Formsender_3;
use App\Http\Controllers\Formsender_4;
use Illuminate\Support\Facades\Route;

// Customer Profile Routes
Route::get('/customer-profile', [Formsender_1::class, 'index'])->name('customer-profile-form');
Route::post('/customer-profile', [Formsender_1::class, 'store']);

// Employer Form Routes
Route::get('/employer-form', [Formsender_2::class, 'index'])->name('employer-form');
Route::post('/employer-form', [Formsender_2::class, 'store']);

// Income Deduction Form Routes
Route::get('/income-deduction-form', [Formsender_3::class, 'index'])->name('income-deduction-form');
Route::post('/income-deduction-form', [Formsender_3::class, 'store']);

// Spouse Form Routes
Route::get('/spouse-form', [Formsender_4::class, 'index'])->name('spouse-form');
Route::post('/spouse-form', [Formsender_4::class, 'store']);

// Home Route
Route::get('/apply', [apply_page::class, 'index'])->name('apply');
