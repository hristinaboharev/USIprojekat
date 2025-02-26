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



// Stranica za login (ugrađeni Laravel auth)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');



// Stranica sobe - dostupna svim zaposlenima i adminu
Route::get('/sobe', [SobaController::class, 'index'])->name('sobe')->middleware('auth');


// Stranica zaposleni - dostupna samo administratoru (id = 2)
Route::get('/zaposleni', [ZaposleniController::class, 'index'])
    ->name('zaposleni')
    ->middleware(['auth', 'admin']); // Dodajemo middleware za admina