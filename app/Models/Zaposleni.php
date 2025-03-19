<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Zaposleni extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    protected $table = 'Zaposleni'; // Naziv tabele

    protected $primaryKey = 'ZaposleniId'; // Ispravan primarni ključ

    public $timestamps = false; // Ako nema created_at i updated_at kolone

    protected $fillable = ['Ime', 'Prezime', 'pozicija_id', 'password']; // Mora biti 'password', ne 'Password'

    protected $hidden = ['password']; // Laravel podrazumeva "password", ne "Password"


    protected function casts(): array
    {
        return [
            'Password' => 'hashed',
        ];
    }

    public function rezervacijas()
    {
        return $this->hasMany(
            Rezervacija::class,
            'zaposleni_id',
            'ZaposleniId'
        );
    }

    public function pozicija()
    {
        return $this->belongsTo(Pozicija::class, 'pozicija_id', 'PozicijaId');
    }
}
