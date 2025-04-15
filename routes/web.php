<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RezervacijaController;
use App\Http\Controllers\SobaController;
use App\Http\Controllers\ZaposleniController;
use App\Http\Controllers\AuthController;


// Route::get('/', function () {
//     return view('welcome');
// });



// Početna stranica (spisak rezervacija)
Route::get('/', [RezervacijaController::class, 'index'])->name('pocetna');




// ruta za brisanje rezervacije
Route::delete('/rezervacija/{id}', [RezervacijaController::class, 'obrisi'])->name('rezervacija.obrisi');



// Ruta za izmenu
Route::get('/rezervacija/{id}/edit', [RezervacijaController::class, 'edit'])->name('rezervacija.edit');

Route::put('/rezervacija/{id}', [RezervacijaController::class, 'update'])->name('rezervacija.update');




// Ruta za prikazivanje liste zaposlenih
Route::get('/zaposleni', [ZaposleniController::class, 'index'])->name('zaposleni');

// Stranica zaposleni - dostupna samo administratoru (id = 2)
// Route::get('/zaposleni', [ZaposleniController::class, 'index'])
//     ->name('zaposleni')
//     ->middleware(['auth', 'admin']); // Dodajemo middleware za admina



// ruta za brisanje rezervacije
Route::delete('/zaposleni/{id}', [ZaposleniController::class, 'obrisi'])->name('zaposleni.obrisi');



// Ruta za izmenu
Route::get('/zaposleni/{id}/edit', [ZaposleniController::class, 'edit'])->name('zaposleni.edit');

Route::put('/zaposleni/{id}', [ZaposleniController::class, 'update'])->name('zaposleni.update');




Route::get('/sobe', [SobaController::class, 'index'])->name('sobe');


// Ruta za izmenu sobe
Route::get('/sobe/{id}/edit', [SobaController::class, 'edit'])->name('soba.edit');

// Ruta za ažuriranje sobe
Route::put('/sobe/{id}', [SobaController::class, 'update'])->name('soba.update');

// Ruta za brisanje sobe
Route::delete('/sobe/{id}', [SobaController::class, 'delete'])->name('soba.delete');




// Stranica za login (ugrađeni Laravel auth)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return view('pocetna'); 
})->middleware('auth');




