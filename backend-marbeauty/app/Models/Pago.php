<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cita;

class Pago extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'cita_id',
        'monto',
        'metodo_pago',
        'fecha'
    ];

    public function cita() {
        return $this->belongsTo(Cita::class);
    }
}