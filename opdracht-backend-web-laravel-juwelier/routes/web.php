<?php

// Import alle benodigde controllers
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminFaqController;
use App\Http\Controllers\Admin\AdminJewelryController;
use App\Http\Controllers\Admin\AdminNewsController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JewelryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\TwoFactorSettingsController;
use Illuminate\Support\Facades\Route;

// PUBLIEKE ROUTES (iedereen kan deze pagina's bezoeken)

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Nieuwspagina's
Route::get('/nieuws', [NewsController::class, 'index'])->name('news.index');              // Overzicht alle nieuwsberichten
Route::get('/nieuws/{newsItem}', [NewsController::class, 'show'])->name('news.show');     // Detailpagina van één nieuwsbericht

// FAQ pagina
Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');

// Contactpagina's
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');     // Toon contactformulier
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store'); // Verstuur contactformulier (max 5 per 10 min)

// Privacyverklaring (GDPR)
Route::view('/privacy', 'privacy')->name('privacy');

// Voor zoekmachines
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// Juwelen pagina's
Route::get('/juwelen', [JewelryController::class, 'index'])->name('jewelry.index');       // Overzicht alle juwelen
Route::get('/juwelen/{product}', [JewelryController::class, 'show'])->name('jewelry.show'); // Detailpagina van één juweel

// ROUTES VOOR INGELOGDE GEBRUIKERS
// middleware(['auth']) = je moet ingelogd zijn om deze routes te gebruiken
Route::middleware(['auth'])->group(function () {

    // Profiel van een gebruiker bekijken (alleen voor ingelogde gebruikers)
    Route::get('/profiel/{user}', [ProfileController::class, 'show'])
        ->whereNumber('user')
        ->name('profile.show');

    // Profiel bewerken (formulier tonen)
    Route::get('/profiel', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    // Profiel updaten
    Route::put('/profiel', [ProfileController::class, 'update'])
        ->middleware('throttle:profile')
        ->name('profile.update');

    // Account verwijderen
    Route::delete('/profiel', [ProfileController::class, 'destroy'])
        ->middleware('throttle:profile')
        ->name('profile.destroy');

    // Tweestapsverificatie instellen
    Route::get('/profiel/tweestapsverificatie', [TwoFactorSettingsController::class, 'show'])
        ->name('two-factor.show');
    Route::post('/profiel/tweestapsverificatie', [TwoFactorSettingsController::class, 'store'])
        ->middleware('throttle:two-factor')
        ->name('two-factor.store');
    Route::post('/profiel/tweestapsverificatie/herstelcodes', [TwoFactorSettingsController::class, 'regenerateRecoveryCodes'])
        ->middleware('throttle:profile')
        ->name('two-factor.recovery-codes');
    Route::delete('/profiel/tweestapsverificatie', [TwoFactorSettingsController::class, 'destroy'])
        ->middleware('throttle:profile')
        ->name('two-factor.destroy');

    // Reactie plaatsen bij een nieuwsbericht.
    // 'verified' = enkel met een bevestigd e-mailadres (houdt spam-accounts tegen)
    Route::post('/nieuws/{newsItem}/reacties', [CommentController::class, 'store'])
        ->middleware(['verified', 'throttle:comments'])
        ->name('comments.store');
});

// ADMIN ROUTES (alleen voor beheerders)
// middleware(['auth', 'admin']) = je moet ingelogd zijn EN admin zijn
// prefix('admin') = alle routes beginnen met /admin/...
// name('admin.') = alle route namen beginnen met admin....
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Admin dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // CRUD voor nieuwsberichten (7 routes: index, create, store, show, edit, update, destroy)
    Route::resource('news', AdminNewsController::class);

    // CRUD voor FAQ (zonder 'show' pagina)
    Route::resource('faq', AdminFaqController::class)->except(['show']);

    // CRUD voor gebruikers beheren
    Route::resource('users', AdminUserController::class);

    // Extra route: zet gebruiker admin aan/uit
    Route::post('/users/{user}/toggle-admin', [AdminUserController::class, 'toggleAdmin'])->name('users.toggle-admin');

    // CRUD voor juwelen beheren
    Route::resource('jewelry', AdminJewelryController::class);

    // Contactberichten beheren (alleen bekijken en verwijderen)
    Route::get('/contact', [AdminContactController::class, 'index'])->name('contact.index');        // Overzicht
    Route::get('/contact/{message}', [AdminContactController::class, 'show'])->name('contact.show'); // Detail
    Route::delete('/contact/{message}', [AdminContactController::class, 'destroy'])->name('contact.destroy'); // Verwijder
});

// Laad de standaard Laravel authenticatie routes (login, register, etc.)
require __DIR__.'/auth.php';
