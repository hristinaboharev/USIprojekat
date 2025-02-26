<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pozicija extends Model
{
    use HasFactory;

    protected $table = 'Pozicija';

    public $timestamps = false;

    protected $guarded = [];

    public function zaposlenis()
    {
        return $this->hasMany(Zaposleni::class, 'pozicija_id', 'PozicijaId');
    }
}
