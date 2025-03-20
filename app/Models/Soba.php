<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Soba extends Model
{
    use HasFactory;

    protected $table = 'Soba';

    public $timestamps = false;

    protected $primaryKey = 'SobaId';
    protected $guarded = [];

    public function tipSobe()
    {
        return $this->belongsTo(TipSobe::class, 'tip_sobe_id', 'TipSobeId');
    }

    public function rezervacijas()
    {
        return $this->hasMany(Rezervacija::class, 'soba_id', 'SobaId');
    }
}
