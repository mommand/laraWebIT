<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;

Route::get('/', function () {
   
    return redirect()->route('login');
});

// available only to user who are not signed in
Route::middleware('guest')->group(function(){
 Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

 Route::post('/register', [AuthController::class, 'register'])
 ->middleware('throttle:5,1')->name('register.store');

 Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

 Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5, 1')
            ->name('login.store');

});

/// Available only to signed-in users.
Route::middleware('auth')->group(function () {

    // Load the courses and display the dashboard.
    Route::get('/dashboard', [
        CourseController::class, 'index',
    ])->name('dashboard');

    // Log out.
    Route::post('/logout', [
        AuthController::class, 'logout',
    ])->name('logout');

    // Register a new course.
    Route::post('/courses', [
        CourseController::class, 'store',
    ])->name('courses.store');

    // Load the selected course into the edit form.
    Route::get('/courses/{course}/edit', [
        CourseController::class, 'edit',
    ])->whereNumber('course')->name('courses.edit');

    // Display the selected course's details.
    Route::get('/courses/{course}', [
        CourseController::class, 'show',
    ])->whereNumber('course')->name('courses.show');

    // Save changes to the selected course.
    Route::put('/courses/{course}', [
        CourseController::class, 'update',
    ])->whereNumber('course')->name('courses.update');

    // Delete the selected course.
    Route::delete('/courses/{course}', [
        CourseController::class, 'destroy',
    ])->whereNumber('course')->name('courses.destroy');

});