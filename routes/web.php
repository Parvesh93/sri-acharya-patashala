<?php

use App\Http\Controllers\SiteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentManagementController;
use App\Http\Controllers\ProgrammeController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\GatewaySettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class,'home'])->name('home');
Route::get('/about', [SiteController::class,'about'])->name('about');
Route::get('/education', [SiteController::class,'education'])->name('education');
Route::get('/admissions', [SiteController::class,'admissions'])->name('admissions');
Route::post('/admissions', [SiteController::class,'submitAdmission'])->middleware('throttle:5,1')->name('admissions.submit');
Route::get('/contact', [SiteController::class,'contact'])->name('contact');
Route::post('/contact', [SiteController::class,'submitContact'])->middleware('throttle:5,1')->name('contact.submit');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class,'showLogin'])->name('login');
    Route::post('/login', [AuthController::class,'login'])->middleware('throttle:5,1')->name('login.submit');
});
Route::post('/logout', [AuthController::class,'logout'])->middleware('auth')->name('logout');
Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class,'index'])->name('index');
    Route::get('/settings/payments', [GatewaySettingsController::class,'index'])->name('settings.payments');
    Route::put('/settings/payments', [GatewaySettingsController::class,'update'])->middleware('throttle:5,1')->name('settings.payments.update');
    Route::get('/fees', [FeeController::class,'admin'])->name('fees');
    Route::put('/fees/programmes/{programme}', [FeeController::class,'configure'])->name('fees.configure');
    Route::post('/fees', [FeeController::class,'issue'])->name('fees.issue');
    Route::post('/fees/{fee}/offline', [FeeController::class,'offline'])->name('fees.offline');
    Route::post('/fees/{fee}/reconcile', [FeeController::class,'reconcile'])->name('fees.reconcile');
    Route::get('/fees/{fee}/receipt', [FeeController::class,'receipt'])->name('fees.receipt');
    Route::get('/students', [StudentManagementController::class,'index'])->name('students');
    Route::post('/students', [StudentManagementController::class,'store'])->name('students.store');
    Route::get('/students/{student}/edit', [StudentManagementController::class,'edit'])->name('students.edit');
    Route::put('/students/{student}', [StudentManagementController::class,'update'])->name('students.update');
    Route::get('/programmes', [ProgrammeController::class,'index'])->name('programmes');
    Route::put('/programmes/{programme}', [ProgrammeController::class,'update'])->name('programmes.update');
    Route::get('/courses', [AdminController::class,'courses'])->name('courses');
    Route::post('/courses', [AdminController::class,'storeCourse'])->name('courses.store');
    Route::delete('/courses/{course}', [AdminController::class,'deleteCourse'])->name('courses.delete');
    Route::get('/materials', [AdminController::class,'materials'])->name('materials');
    Route::post('/materials', [AdminController::class,'storeMaterial'])->name('materials.store');
    Route::delete('/materials/{material}', [AdminController::class,'deleteMaterial'])->name('materials.delete');
    Route::get('/enquiries', [AdminController::class,'enquiries'])->name('enquiries');
    Route::get('/admission-enquiries', [AdmissionController::class,'index'])->name('admission-enquiries');
    Route::get('/admission-enquiries/{admission}', [AdmissionController::class,'show'])->name('admissions.show');
    Route::post('/admission-enquiries/{admission}/approve', [AdmissionController::class,'approve'])->name('admissions.approve');
    Route::post('/admission-enquiries/{admission}/reject', [AdmissionController::class,'reject'])->name('admissions.reject');
});
Route::middleware(['auth','role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/', [StudentController::class,'index'])->name('index');
    Route::get('/library', [StudentController::class,'library'])->name('library');
    Route::get('/profile', [StudentController::class,'profile'])->name('profile');
    Route::put('/profile', [StudentController::class,'updateProfile'])->name('profile.update');
    Route::put('/password', [StudentController::class,'password'])->middleware('throttle:5,1')->name('password.update');
    Route::get('/fees', [FeeController::class,'student'])->name('fees');
    Route::post('/fees/{fee}/order', [FeeController::class,'order'])->middleware('throttle:10,1')->name('fees.order');
    Route::post('/fees/{fee}/verify', [FeeController::class,'verify'])->middleware('throttle:10,1')->name('fees.verify');
    Route::post('/fees/{fee}/reconcile', [FeeController::class,'reconcile'])->middleware('throttle:10,1')->name('fees.reconcile');
    Route::get('/fees/{fee}/receipt', [FeeController::class,'receipt'])->name('fees.receipt');
    Route::get('/materials/{material}/download', [StudentController::class,'download'])->name('download');
});
