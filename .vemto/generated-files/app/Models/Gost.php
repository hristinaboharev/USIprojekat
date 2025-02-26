<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Gost extends Model
{
    use HasFactory;

    protected $table = 'Gost';

    public $timestamps = false;

    protected $guarded = [];

    public function rezervacijas()
    {
        return $this->hasMany(Rezervacija::class, 'gost_id', 'GostId');
    }
}
