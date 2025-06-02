<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\BackgroundController;
use App\Http\Controllers\MobileAppController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\ConsultationController;
use Illuminate\Support\Facades\Route;

// Routes publiques
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/services', function () {
    return view('cv');
})->name('services');

// Portfolio (accessible pour tous)
Route::get('/portfolio', [ProjectController::class, 'index'])->name('portfolio');
Route::get('/mobile-apps', [MobileAppController::class, 'index'])->name('mobile-apps');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

// Garder l'ancienne route pour la compatibilité
Route::get('/cv', function () {
    return view('cv');
})->name('cv');

// Routes Stripe
Route::get('/payment', [StripeController::class, 'index'])->name('stripe.checkout');
Route::post('/stripe/create-checkout-session', [StripeController::class, 'createCheckoutSession'])->name('stripe.create-checkout-session');
Route::post('/stripe/create-payment-intent', [StripeController::class, 'createPaymentIntent'])->name('stripe.create-payment-intent');
Route::get('/payment/success', [StripeController::class, 'success'])->name('stripe.success');
Route::get('/payment/cancel', [StripeController::class, 'cancel'])->name('stripe.cancel');
Route::post('/stripe/webhook', [StripeController::class, 'webhook'])->name('stripe.webhook');
Route::get('/payment-details/{paymentIntentId}', [StripeController::class, 'getPaymentDetails'])->name('stripe.payment-details');

// Routes Consultations
Route::get('/consultations', [ConsultationController::class, 'index'])->name('consultations.index');
Route::post('/consultations/create-session', [ConsultationController::class, 'createConsultationSession'])->name('consultations.create-session');
Route::get('/consultations/success', [ConsultationController::class, 'success'])->name('consultations.success');
Route::get('/consultations/cancel', [ConsultationController::class, 'cancel'])->name('consultations.cancel');
Route::get('/api/slots/{date}', [ConsultationController::class, 'getSlotsByDate'])->name('consultations.slots');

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
    
    // Gestion des contacts
    Route::get('/admin/contacts', [ContactController::class, 'admin'])->name('admin.contacts');
    Route::get('/admin/contacts/{contact}', [ContactController::class, 'show'])->name('admin.contacts.show');
    Route::patch('/admin/contacts/{contact}/status', [ContactController::class, 'updateStatus'])->name('admin.contacts.status');
    Route::delete('/admin/contacts/{contact}', [ContactController::class, 'destroy'])->name('admin.contacts.destroy');
    Route::post('/admin/contacts/mark-read', [ContactController::class, 'markAsRead'])->name('admin.contacts.mark-read');
    
    // Gestion des consultations
    Route::get('/admin/consultations', [ConsultationController::class, 'admin'])->name('admin.consultations');
    Route::patch('/admin/consultations/{consultation}/complete', [ConsultationController::class, 'markComplete'])->name('admin.consultations.complete');
    Route::patch('/admin/consultations/{consultation}/contact', [ConsultationController::class, 'markContacted'])->name('admin.consultations.contact');
});

// Routes d'authentification
require __DIR__.'/auth.php';
