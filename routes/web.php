<?php

use App\Http\Controllers\NewsController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ProgrammationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;

// MIDDLEWARE

Route::middleware(['isAdmin'])->group(function () {

    // Users
    Route::get('/admin/membres', [UserController::class, 'index'])
        ->name('admin.users')
        ->middleware('auth');

    Route::get('/admin/membres/reservations/{id}', [UserController::class, 'show'])
        ->name('user.show')
        ->middleware('auth');

    Route::get('/admin/membres/create', [UserController::class, 'create'])
        ->name('user.create')
        ->middleware('auth');

    Route::post('/admin/membres/create', [UserController::class, 'store'])
        ->name('user.store')
        ->middleware('auth');

    Route::get('/admin/membres/{id}', [UserController::class, 'edit'])
        ->name('user.edit')
        ->middleware('auth');

    Route::post('/admin/membres/{id}', [UserController::class, 'update'])
        ->name('user.update')
        ->middleware('auth');

    Route::post('/admin/membres', [UserController::class, 'destroy'])
        ->name('user.destroy')
        ->middleware('auth');

    // Movies
    Route::get('/admin/films', [MovieController::class, 'index'])
        ->name('admin.movies')
        ->middleware('auth');

    Route::get('/admin/films/create', [MovieController::class, 'create'])
        ->name('movie.create')
        ->middleware('auth');

    Route::post('/admin/films/create', [MovieController::class, 'store'])
        ->name('movie.store')
        ->middleware('auth');

    Route::get('/admin/films/{id}', [MovieController::class, 'edit'])
        ->name('movie.edit')
        ->middleware('auth');

    Route::post('/admin/films/{id}', [MovieController::class, 'update'])
        ->name('movie.update')
        ->middleware('auth');

    Route::post('/admin/films', [MovieController::class, 'destroy'])
        ->name('movie.destroy')
        ->middleware('auth');

    // News
    Route::get('/admin/actualites', [NewsController::class, 'indexAdmin'])
        ->name('admin.news')
        ->middleware('auth');

    Route::get('/admin/actualites/create', [NewsController::class, 'create'])
        ->name('article.create')
        ->middleware('auth');

    Route::post('/admin/actualites/create', [NewsController::class, 'store'])
        ->name('article.store')
        ->middleware('auth');

    Route::get('/admin/actualites/{id}', [NewsController::class, 'edit'])
        ->name('article.edit')
        ->middleware('auth');

    Route::post('/admin/actualites/{id}', [NewsController::class, 'update'])
        ->name('article.update')
        ->middleware('auth');

    Route::post('/admin/actualites', [NewsController::class, 'destroy'])
        ->name('article.destroy')
        ->middleware('auth');
});

Route::middleware(['isClient'])->group(function () {

    Route::get('/client', [ReservationController::class, 'index'])
        ->name('client')
        ->middleware('auth');
});

// ACCUEIL

Route::get('/', [WebsiteController::class, 'index'])
    ->name('index');

Route::get('/festival', [WebsiteController::class, 'festival'])
    ->name('festival.index');

// AUTH

Route::get('/connexion', [AuthController::class, 'connect'])
    ->name('connexion')
    ->middleware('guest');

Route::post('/connexion', [AuthController::class, 'authenticate'])
    ->name('connexion.authenticate')
    ->middleware('guest');

Route::get('/registering', [AuthController::class, 'register'])
    ->name('registering')
    ->middleware('guest');

Route::post('/registering', [AuthController::class, 'store'])
    ->name('registering.store')
    ->middleware('guest');

Route::post("/deconnexion", [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// USER RESERVATION

Route::post('/forfaits', [ReservationController::class, 'reserve'])
    ->name('reservation.reserve')
    ->middleware('auth');

// DESTROY RESERVATION
Route::post('/reservation/suppression', [ReservationController::class, 'destroy'])
    ->name('reservation.destroy')
    ->middleware('auth');

// ACTUALITÉS

Route::get('/actualites', [NewsController::class, 'index'])
    ->name('news.index');

Route::get('/actualites/{id}', [NewsController::class, 'show'])
    ->name('news.show');

// FORFAITS

Route::get('/forfaits', [PackageController::class, 'index'])
    ->name('packages.index');

// PROGRAMMATION

Route::get('/programmation', [ProgrammationController::class, 'index'])
    ->name('programmation.index');

Route::get('/programmation/movies/{movie}', [ProgrammationController::class, 'show'])
    ->name('programmation.movies.show');

Route::post('/programmation', [ProgrammationController::class, 'store'])
    ->name('programmation.store')
    ->middleware('auth');

Route::put('/programmation/{id}', [ProgrammationController::class, 'update'])
    ->name('programmation.update')
    ->middleware('auth');

Route::delete('/programmation/{id}', [ProgrammationController::class, 'destroy'])
    ->name('programmation.destroy')
    ->middleware('auth');
Route::get('/programmation/genre/{genre}', [ProgrammationController::class, 'filterByGenre'])
    ->name('programmation.genre');


// CONTACT

Route::post('/', [ContactController::class, 'store'])
    ->name('contact.store');
