<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RezervacijaController;
use App\Http\Controllers\SobaController;
use App\Http\Controllers\ZaposleniController;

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


// Stranica za login (ugrađeni Laravel auth)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');



// Stranica sobe - dostupna svim zaposlenima i adminu
Route::get('/sobe', [SobaController::class, 'index'])->name('sobe')->middleware('auth');



