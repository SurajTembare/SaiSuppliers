<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontEndController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\ClientController;

Route::get('/', [FrontEndController::class, 'index'])->name('index');
Route::get('/about', [FrontEndController::class, 'about'])->name('about');

Route::get('/contact', [ContactController::class, 'contact'])->name('contact');
Route::post('/insertcontact', [ContactController::class, 'insertcontact'])->name('insertcontact');
Route::get('/clients', [FrontEndController::class, 'clients'])->name('clients');



Route::get('admin/index', [AdminController::class, 'index'])->name('admin.index');


Route::get('/admin/slider', [SliderController::class,'index'])->name('slider.index');
Route::get('/admin/slider/create', [SliderController::class,'create'])->name('slider.create');
Route::post('/admin/slider/store', [SliderController::class,'store'])->name('slider.store');
Route::get('/admin/slider/edit/{id}', [SliderController::class,'edit'])->name('slider.edit');
Route::post('/admin/slider/update/{id}', [SliderController::class,'update'])->name('slider.update');
Route::get('/admin/slider/delete/{id}', [SliderController::class,'destroy'])->name('slider.delete');

//clients



// List Clients
Route::get('admin/client', [ClientController::class, 'index'])->name('client.index');

// Add Client Form
Route::get('admin/client/create', [ClientController::class, 'create'])->name('client.create');

// Save Client
Route::post('admin/client/store', [ClientController::class, 'store'])->name('client.store');

// Edit Client Form
Route::get('admin/client/edit/{id}', [ClientController::class, 'edit'])->name('client.edit');

// Update Client
Route::put('admin/client/update/{id}', [ClientController::class, 'update'])->name('client.update');

// Delete Client
Route::delete('admin/client/delete/{id}', [ClientController::class, 'destroy'])->name('client.delete');