<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TipSobe extends Model
{
    use HasFactory;

    protected $table = 'TipSobe';

    public $timestamps = false;

    protected $primaryKey = 'TipSobeId';
    protected $guarded = [];

    public function sobas()
    {
        return $this->hasMany(Soba::class, 'tip_sobe_id', 'TipSobeId');
    }
}
