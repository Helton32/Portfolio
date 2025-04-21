<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\BackgroundController;
use Illuminate\Support\Facades\Route;

// Routes publiques
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/services', function () {
    return view('cv');
})->name('services');

// Portfolio (accessible pour tous)
Route::get('/portfolio', [ProjectController::class, 'index'])->name('portfolio');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

// Garder l'ancienne route pour la compatibilité
Route::get('/cv', function () {
    return view('cv');
})->name('cv');

// Routes nécessitant une authentification
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Gestion des projets
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    
    // Gestion des arrière-plans
    Route::get('/admin/backgrounds', [BackgroundController::class, 'index'])->name('admin.backgrounds');
    Route::post('/admin/backgrounds/upload', [BackgroundController::class, 'upload'])->name('admin.backgrounds.upload');
    Route::post('/admin/backgrounds/set-active', [BackgroundController::class, 'setActive'])->name('admin.backgrounds.set-active');
    Route::delete('/admin/backgrounds/delete', [BackgroundController::class, 'delete'])->name('admin.backgrounds.delete');
});

// Routes d'authentification
require __DIR__.'/auth.php';
