<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ProgrammationController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/membres', [UserController::class, 'index'])->name('admin.users');
    Route::get('/admin/membres/reservations/{id}', [UserController::class, 'show'])->name('user.show');
    Route::get('/admin/membres/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/admin/membres/create', [UserController::class, 'store'])->name('user.store');
    Route::get('/admin/membres/{id}', [UserController::class, 'edit'])->name('user.edit');
    Route::post('/admin/membres/{id}', [UserController::class, 'update'])->name('user.update');
    Route::post('/admin/membres', [UserController::class, 'destroy'])->name('user.destroy');

    Route::get('/admin/films', [MovieController::class, 'index'])->name('admin.movies');
    Route::get('/admin/films/create', [MovieController::class, 'create'])->name('movie.create');
    Route::post('/admin/films/create', [MovieController::class, 'store'])->name('movie.store');
    Route::get('/admin/films/{id}', [MovieController::class, 'edit'])->name('movie.edit');
    Route::post('/admin/films/{id}', [MovieController::class, 'update'])->name('movie.update');
    Route::post('/admin/films', [MovieController::class, 'destroy'])->name('movie.destroy');

    Route::get('/admin/actualites', [NewsController::class, 'indexAdmin'])->name('admin.news');
    Route::get('/admin/actualites/create', [NewsController::class, 'create'])->name('article.create');
    Route::post('/admin/actualites/create', [NewsController::class, 'store'])->name('article.store');
    Route::get('/admin/actualites/{id}', [NewsController::class, 'edit'])->name('article.edit');
    Route::post('/admin/actualites/{id}', [NewsController::class, 'update'])->name('article.update');
    Route::post('/admin/actualites', [NewsController::class, 'destroy'])->name('article.destroy');
});

Route::middleware(['auth', 'isClient'])->group(function () {
    Route::get('/client', [ReservationController::class, 'index'])->name('client');
});

Route::get('/', [WebsiteController::class, 'index'])->name('index');
Route::get('/festival', [WebsiteController::class, 'festival'])->name('festival.index');

Route::get('/connexion', [AuthController::class, 'connect'])
    ->name('connexion')
    ->middleware('guest');

Route::post('/connexion', [AuthController::class, 'authenticate'])
    ->name('connexion.authenticate')
    ->middleware(['guest', 'throttle:5,1']);

Route::get('/registering', [AuthController::class, 'register'])
    ->name('registering')
    ->middleware('guest');

Route::post('/registering', [AuthController::class, 'store'])
    ->name('registering.store')
    ->middleware('guest');

Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

Route::post('/forfaits', [ReservationController::class, 'reserve'])
    ->name('reservation.reserve')
    ->middleware('auth');

Route::post('/reservation/suppression', [ReservationController::class, 'destroy'])
    ->name('reservation.destroy')
    ->middleware('auth');

Route::get('/actualites', [NewsController::class, 'index'])->name('news.index');
Route::get('/actualites/{id}', [NewsController::class, 'show'])->name('news.show');

Route::get('/forfaits', [PackageController::class, 'index'])->name('packages.index');

Route::get('/programmation', [ProgrammationController::class, 'index'])->name('programmation.index');
Route::get('/programmation/movies/{movie}', [ProgrammationController::class, 'show'])->name('programmation.movies.show');
Route::get('/programmation/genre/{genre}', [ProgrammationController::class, 'filterByGenre'])->name('programmation.genre');

Route::post('/', [ContactController::class, 'store'])->name('contact.store');
