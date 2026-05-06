<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AdminDashboardController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    // return view('welcome');
    return auth::check() ? redirect('/dashboard') : redirect('/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
//     Route::resource('users', UserController::class);

//     // Add a default dashboard route inside the group
//     Route::get('/', [DashboardController::class, 'index'])->name('dashboard'); 
// });

// Admin Routes Group
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // This handles http://127.0.0
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // This handles http://127.0.0/users
    Route::resource('users', UserController::class);
});

// Route::get('/dashboard', function () {
//     // Only fetch tasks assigned to the logged-in user
//     $myTasks = auth()->user()->tasks()->where('status', '!=', 'done')->get();

//     return view('dashboard', compact('myTasks'));
// })->middleware(['auth', 'verified'])->name('dashboard');


// // WRONG: This only checks if they are logged in
// Route::middleware(['auth'])->prefix('admin')->group(...);

// // CORRECT: This checks if they are logged in AND if they are an admin
// Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
//     Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
//     Route::resource('users', UserController::class);
// });


require __DIR__ . '/auth.php';
