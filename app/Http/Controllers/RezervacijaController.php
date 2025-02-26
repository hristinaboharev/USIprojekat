<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rezervacija;

class RezervacijaController extends Controller
{
    public function index()
    {
        $rezervacije = Rezervacija::all();
        return view('pocetna', compact('rezervacije'));
    }
}
