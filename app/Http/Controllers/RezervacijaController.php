<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rezervacija;
use App\Models\Soba; 
use App\Models\Zaposleni; 
use Carbon\Carbon; // zbog datetime

class RezervacijaController extends Controller
{
    public function index()
    {
        $rezervacije = Rezervacija::all();
        return view('pocetna', compact('rezervacije'));
    }



    public function obrisi($id)
    {
        $rezervacija = Rezervacija::findOrFail($id); // Pretraži rezervaciju prema ID-u
        $rezervacija->delete(); // Obriši rezervaciju
        return redirect()->route('pocetna')->with('success', 'Rezervacija je uspešno obrisana.');
    }


    // Metoda za edit
    public function edit($id)
    {
        $rezervacija = Rezervacija::findOrFail($id); // Preuzimanje rezervacije prema ID-u
        $sobe = Soba::all(); // Preuzimanje svih soba
        $zaposleni = Zaposleni::all(); // Preuzimanje svih zaposlenih

        $gost = $rezervacija->gost; // Trenutni gost koji je vezan za ovu rezervaciju

        // Formatiranje datuma u format koji `datetime-local` input očekuje
        $rezervacija->DatumPrijave = Carbon::parse($rezervacija->DatumPrijave)->format('Y-m-d\TH:i');
        $rezervacija->DatumOdjave = Carbon::parse($rezervacija->DatumOdjave)->format('Y-m-d\TH:i');
    
        return view('edit', compact('rezervacija', 'sobe', 'zaposleni', 'gost'));
    }
    


    // metoda update za stranicu edit
    public function update(Request $request, $id)
    {
        $rezervacija = Rezervacija::findOrFail($id);

        // Pronađi i ažuriraj rezervaciju sa podacima sa forme
        $rezervacija->update([
            'gost_id' => $request->gost_id,
            'soba_id' => $request->soba_id,
            'zaposleni_id' => $request->zaposleni_id,
            'DatumPrijave' => Carbon::parse($request->DatumPrijave), // Koristi Carbon za parsiranje i formatiranje
            'DatumOdjave' => Carbon::parse($request->DatumOdjave),  // Isto za DatumOdjave
            'Status' => $request->Status,
        ]);

        return redirect()->route('pocetna')->with('success', 'Rezervacija je uspešno ažurirana.');
    }



}
