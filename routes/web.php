<?php

use App\Http\Controllers\AboutMeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\ProjectAdminController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\CertificateAdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/project', [ProjectController::class, 'index'])->name('project.index');

Route::get('/certificate', [CertificateController::class, 'index']);

Route::get('/skill', function () {
    return view('skill');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/logout', [AuthController::class, 'logout']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/about_me', [AboutMeController::class, 'index'])->name('foto.index');

Route::middleware('auth')->group(function () {
    Route::get('/homeAdmin', function () {
        return view('admin.home');
    });

    Route::get('/about_meAdmin', [FotoController::class, 'index'])->name('foto.index');
    Route::post('/about_meAdmin', [FotoController::class, 'store'])->name('foto.store');
    Route::get('/about_meAdmin/{id}/edit', [FotoController::class, 'edit'])->name('foto.edit');
    Route::put('/about_meAdmin/{id}', [FotoController::class, 'update'])->name('foto.update');
    Route::delete('/about_meAdmin/{id}', [FotoController::class, 'destroy'])->name('foto.destroy');
    Route::get('/skillAdmin', function () {
        return view('admin.skill');
    }); 
    Route::get('/projectAdmin', [ProjectAdminController::class, 'index'])->name('project.index');
    Route::post('/projectAdmin', [ProjectAdminController::class, 'store'])->name('project.store');
    Route::get('/projectAdmin/{id}', [ProjectAdminController::class, 'edit'])->name('project.edit');
    Route::put('/projectAdmin/{id}', [ProjectAdminController::class, 'update'])->name('project.update');
    Route::delete('/projectAdmin/{id}', [ProjectAdminController::class, 'destroy'])->name('project.destroy');
    Route::get('/certificateAdmin', [CertificateAdminController::class, 'index'])->name('certificate.index');
    Route::post('/certificateAdmin', [CertificateAdminController::class, 'store'])->name('certificate.store');
    Route::get('/certificateAdmin/{id}', [CertificateAdminController::class, 'edit'])->name('certificate.edit');
    Route::put('/certificateAdmin/{id}', [CertificateAdminController::class, 'update'])->name('certificate.update');
    Route::delete('/certificateAdmin/{id}', [CertificateAdminController::class, 'destroy'])->name('certificate.destroy');
    Route::get('contactAdmin', function () {
        return view('admin.contact');
    });
});