<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterWithOtpController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', function () {
    return view('website');
});
Route::get('/users', function () {
    $name = 'sanju baba';
    return view('users')->with('user', $name)->with('city', 'indore');
 });


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('guest')->group(function () {
    Route::get('register',[RegisterWithOtpController::class,'create'])->name('register');

     Route::post('register', [RegisterWithOtpController::class, 'store']);

     Route::get('register',[RegisterWithOtpController::class,'create'])->name('register');
    Route::get('verify/otp', [RegisterWithOtpController::class, 'verifyOtp'])->name('verify.otp');
    Route::post('verify/otp/store', [RegisterWithOtpController::class, 'verifyOtpStore'])->name('verify.otp.store');
});


require __DIR__.'/auth.php';
