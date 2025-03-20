<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Zaposleni;
use App\Models\Pozicija;

class ZaposleniController extends Controller
{
    public function index()
    {
        $zaposleni = Zaposleni::all();
        return view('zaposleni', compact('zaposleni'));
    }




    public function obrisi($id){

        $zaposleni = Zaposleni::findOrFail($id);
        $zaposleni->delete();

        return redirect()->route('zaposleni')->with('success', 'Zaposleni je uspešno obrisan.');
    
    }


    public function edit($id){
        $zaposleni= Zaposleni::findOrFail($id);
        

        $pozicije=Pozicija::all();


        return view('zaposleniEdit', compact('zaposleni', 'pozicije'));
    }


    public function update(Request $request, $id)
    {
        $zaposleni = Zaposleni::findOrFail($id);

        $zaposleni->update([
            'Ime' => $request->Ime,
            'Prezime' => $request->Prezime,
            'pozicija_id' => $request->pozicija_id,
        ]);

        return redirect()->route('zaposleni')->with('success', 'Profil zaposlenog je uspešno ažuriran.');
    }
}


