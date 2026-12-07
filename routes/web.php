<?php

use App\Http\Controllers\Admin\AdminProjectController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/projects/{project}/files/{file}', [ProjectController::class, 'download'])
    ->scopeBindings()
    ->name('projects.files.download');

Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('admin.login.store');

Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [AdminProjectController::class, 'index'])->name('dashboard');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::post('projects', [AdminProjectController::class, 'store'])->name('projects.store');
    Route::get('projects/{project}/edit', [AdminProjectController::class, 'edit'])->name('projects.edit');
    Route::put('projects/{project}', [AdminProjectController::class, 'update'])->name('projects.update');
    Route::delete('projects/{project}', [AdminProjectController::class, 'destroy'])->name('projects.destroy');
});
