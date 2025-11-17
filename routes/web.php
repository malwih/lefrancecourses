<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Category;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\MyProfileController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\NewsDashboardController;
use App\Http\Controllers\DashboardCourseController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('home', [
        "title" => "Home",
        "active" => "home",
        "courses" => \App\Models\Course::latest()->take(6)->get()
    ]);
});

Route::get('/courses', [CourseController::class, 'index']);
Route::get('/news', [NewsController::class, 'index']);
Route::get('/courses/{course:slug}', [CourseController::class, 'show']);
Route::get('/news/{news:slug}', [NewsController::class, 'show']);

Route::get('/categories', function () {
    return view('categories', [
        'title' => 'Course Categories',
        'categories' => Category::all()
    ]);
});

Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout']);

Route::get('/register', [RegisterController::class, 'index'])->middleware('guest');
Route::post('/register', [RegisterController::class, 'store']);

// Enrollment routes
Route::get('/enroll/course/{course}', function ($courseId) {
    if (!auth()->check()) {
        return redirect()->route('login', ['redirect_to' => url()->current()]);
    }
    return redirect()->route('addcourse', ['course' => $courseId]);
})->name('enroll.course');

Route::post('/enroll/course', [DashboardCourseController::class, 'storeCourse'])->name('enroll.course.store');

// Dashboard routes group
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardCourseController::class, 'dashboard'])->name('dashboard');
    
    // Course enrollment
    Route::get('/dashboard/courses/checkSlug', [DashboardCourseController::class, 'checkSlug']);
    
    // Course routes
    Route::get('/course/{id}/take', [CourseController::class, 'take'])->name('course.take');
    Route::get('/course/{id}/complete', [CourseController::class, 'complete'])->name('course.complete');
    
    // Add course routes
    Route::get('/dashboard/addcourse/{course?}', [DashboardCourseController::class, 'addcourse'])->name('addcourse');
    Route::post('/dashboard/addcourse', [DashboardCourseController::class, 'storeCourse'])->name('courses.store');
});

Route::get('/dashboard/myprofile', [MyProfileController::class, 'index'])->name('myprofile.index');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/editprofile', [MyProfileController::class, 'edit'])->name('editprofile.edit');
    Route::put('/dashboard/editprofile', [MyProfileController::class, 'update'])->name('editprofile.update');
    // Route PDF Report
    Route::get('/dashboard/news/pdf', [NewsDashboardController::class, 'pdfReport'])->name('pdfReport');
    // Route Student List
    Route::get('/dashboard/student', [MyProfileController::class, 'studentList'])->name('studentList');
    Route::delete('/dashboard/student/{userId}', [MyProfileController::class, 'deleteUser'])->name('deleteUser');
    Route::get('/dashboard/student/pdfstudent', [MyProfileController::class, 'pdfStudent'])->name('pdfStudent');
});



Route::resource('/dashboard/courses', DashboardCourseController::class)
    ->middleware('auth');

Route::resource('/dashboard/news', NewsDashboardController::class)
    ->middleware('auth');



Route::resource('/dashboard/categories', AdminCategoryController::class)->except('show')->middleware('admin');

Route::get('auth/google', [GoogleController::class, 'redirectToGoogle']);
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);
