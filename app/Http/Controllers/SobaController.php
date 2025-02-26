<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Soba;

class SobaController extends Controller
{
    public function index()
    {
        $sobe = Soba::all();
        return view('sobe', compact('sobe'));
    }
}
