<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rezervacija;
use App\Models\Soba; 
use App\Models\Zaposleni; 
use App\Models\TipSobe;
use App\Models\Gost;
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
        $gosti = Gost::all();
        $tipsobe =TipSobe::all(); // Dodaj tipove soba


        // Preuzmi cenu sobe povezane sa ovom rezervacijom
        $cenaSobe = $rezervacija->soba->Cena; 

        
        $rezervacija->DatumPrijave = Carbon::parse($rezervacija->DatumPrijave)->format('Y-m-d\TH:i');
        $rezervacija->DatumOdjave = Carbon::parse($rezervacija->DatumOdjave)->format('Y-m-d\TH:i');
    
        return view('edit', compact('rezervacija', 'sobe', 'zaposleni', 'gosti','tipsobe', 'cenaSobe'));
    }
    


    // metoda update za stranicu edit
    public function update(Request $request, $id)
    {
        $rezervacija = Rezervacija::findOrFail($id);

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


    public function create()
    {
        $gosti = Gost::all();
        $sobe = Soba::all();
        $zaposleni = Zaposleni::all();

        return view('create', compact('gosti', 'sobe', 'zaposleni'));
    }

    public function store(Request $request)
{
    $request->validate([
        'GostId' => 'required|exists:gost,GostId',  // Ispravi naziv tabele
        'SobaId' => 'required|exists:soba,SobaId',
        'ZaposleniId' => 'required|exists:zaposleni,ZaposleniId',
        'DatumPrijave' => 'required|date',
        'DatumOdjave' => 'required|date|after_or_equal:DatumPrijave',
        'Status' => 'required|in:0,1,2',
    ]);
    
    // Dodavanje nove rezervacije u bazu
    Rezervacija::create([
        'gost_id' => $request->GostId,  
        'soba_id' => $request->SobaId, 
        'zaposleni_id' => auth()->user()->ZaposleniId,
        'DatumPrijave' => Carbon::parse($request->DatumPrijave), 
        'DatumOdjave' => Carbon::parse($request->DatumOdjave),
        'Status' => $request->Status,
    ]);

    return redirect()->route('pocetna')->with('success', 'Rezervacija uspešno dodata.');
}


    

}