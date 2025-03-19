<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rezervacija extends Model
{
    use HasFactory;

    protected $table = 'Rezervacija';

    public $timestamps = false;

    protected $guarded = [];

    protected $primaryKey = 'RezervacijaId';

    public function gost()
    {
        return $this->belongsTo(Gost::class, 'gost_id', 'GostId');
    }

    public function soba()
    {
        return $this->belongsTo(Soba::class, 'soba_id', 'SobaId');
    }

    public function zaposleni()
    {
        return $this->belongsTo(
            Zaposleni::class,
            'zaposleni_id',
            'ZaposleniId'
        );
    }
}
