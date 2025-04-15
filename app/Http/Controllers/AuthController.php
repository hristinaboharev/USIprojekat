<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Zaposleni;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'zaposleni_id' => 'required|integer',
            'password' => 'required|string',
        ]);

        // Pronađi zaposlenog po ID-u
        $zaposleni = Zaposleni::where('ZaposleniId', $credentials['zaposleni_id'])->first();

        if (!$zaposleni) {
            return back()->withErrors(['Zaposleni ID nije pronađen.']);
        }

        // Provera lozinke
        if ($credentials['password'] === $zaposleni->Password) {
            Auth::login($zaposleni);
            return redirect()->intended('/');
        }

        return back()->withErrors(['Pogrešna lozinka.']);

    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('login');
    }

}
