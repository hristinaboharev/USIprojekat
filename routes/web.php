<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RezervacijaController;
use App\Http\Controllers\SobaController;
use App\Http\Controllers\ZaposleniController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\AdminMiddleware;


// Route::get('/', function () {
//     return view('welcome');
// });



// Početna stranica (spisak rezervacija)
Route::get('/', [RezervacijaController::class, 'index'])
    ->middleware('auth')
    ->name('pocetna');


// ruta za brisanje rezervacije
Route::delete('/rezervacija/{id}', [RezervacijaController::class, 'obrisi'])->name('rezervacija.obrisi');



// Ruta za izmenu
Route::get('/rezervacija/{id}/edit', [RezervacijaController::class, 'edit'])->name('rezervacija.edit');

Route::put('/rezervacija/{id}', [RezervacijaController::class, 'update'])->name('rezervacija.update');






// Zaposleni - samo admin može da menja/briše

Route::get('/zaposleni', [ZaposleniController::class, 'index'])->name('zaposleni');

Route::get('/zaposleni/{id}/edit', [ZaposleniController::class, 'edit'])->name('zaposleni.edit');
Route::put('/zaposleni/{id}', [ZaposleniController::class, 'update'])->name('zaposleni.update');
Route::delete('/zaposleni/{id}', [ZaposleniController::class, 'obrisi'])->name('zaposleni.obrisi');


Route::get('/sobe', [SobaController::class, 'index'])->name('sobe');
Route::get('/sobe/{id}/edit', [SobaController::class, 'edit'])->name('soba.edit');
Route::put('/sobe/{id}', [SobaController::class, 'update'])->name('soba.update');
Route::delete('/sobe/{id}', [SobaController::class, 'delete'])->name('soba.delete');



// Stranica za login (ugrađeni Laravel auth)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



// Stranica za kreiranje nove rezervacije
Route::get('/rezervacija/dodaj', [RezervacijaController::class, 'create'])->name('rezervacija.create');
Route::post('/rezervacija/dodaj', [RezervacijaController::class, 'store'])->name('rezervacija.store');

