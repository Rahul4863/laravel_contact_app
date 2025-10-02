<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
Route::get('/',[UserController::class,'showIndex']);
Route::post("/login",[UserController::class,'loginUser']);
Route::middleware(['admin.auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.dashboard');
    })->name('dashboard');
    Route::get('/create-contact', function () {
        return view('contact.create-contact');
    })->name('create-contact');
    Route::get('/contact', [UserController::class,'ShowContact'])->name('contact');
    Route::get('/edit-contact', function () {
        return view('contact.edit-contact');
    })->name('edit-contact');
    Route::get('/change-password', function () {
        return view('contact.password-change');
    })->name('change-password');
});
Route::get('/register',[UserController::class,'ShowRegister']);
Route::post('/register',[UserController::class,'UserRegister']);
Route::get('/logout', [UserController::class, 'logout'])->name('logout');
Route::post('/contact-register', [UserController::class, 'store'])->name('contact.store');


Route::get('/edit-contact/{id}', [UserController::class, 'edit'])->name('edit-contact');
Route::put('/update-contact/{id}', [UserController::class, 'update'])->name('update-contact');

// Delete contact
Route::delete('/delete-contact/{id}', [UserController::class, 'destroy'])->name('delete-contact');

Route::post('/password/update', [UserController::class, 'updatePassword'])->name('password.update');