<?php

namespace App\Http\Controllers;

use App\Models\TipSobe;
use Illuminate\Http\Request;
use App\Models\Soba;

class SobaController extends Controller
{
    public function index()
    {


        $soba = Soba::all();
        return view('soba', compact('soba'));
    }



    
    public function edit($id){


        if (auth()->user()->pozicija_id != 2) {
            abort(403, 'Nemate privilegije za pristup ovoj stranici.');
        }

        $soba= Soba::findOrFail($id);
        $tipsobe=TipSobe::all();


        return view('sobeEdit', compact('soba', 'tipsobe'));
    }


    public function update(Request $request, $id)
    {
        if (auth()->user()->pozicija_id != 2) {
            abort(403, 'Nemate privilegije za pristup ovoj stranici.');
        }



        $soba = Soba::findOrFail($id);

        $soba->update([
            'Cena' => $request->Cena,
            'tip_sobe_id' => $request->tip_sobe_id,
        ]);

        return redirect()->route('sobe')->with('success', 'Soba je uspešno ažurirana.');
    }

    public function delete($id){


        if (auth()->user()->pozicija_id != 2) {
            abort(403, 'Nemate privilegije za pristup ovoj stranici.');
        }

        $sobe = Soba::findOrFail($id);
        $sobe->delete();

        return redirect()->route('sobe')->with('success', 'Soba je uspešno obrisana.');
    
    }
}
