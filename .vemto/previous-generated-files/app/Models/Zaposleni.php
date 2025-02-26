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

    protected $table = 'users';

    protected $fillable = ['Ime', 'Prezime', 'Password'];

    protected $hidden = ['Password'];

    protected function casts(): array
    {
        return [
            'Email' => 'datetime',
            'Password' => 'hashed',
        ];
    }

    public function rezervacijas()
    {
        return $this->hasMany(
            Rezervacija::class,
            'zaposleni_id',
            'Zaposleni_id'
        );
    }
}
