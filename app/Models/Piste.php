<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Piste extends Pivot
{
    protected $table = 'piste';
    public $incrementing = false;

    protected $fillable = [
        'id_arrangement',
        'id_instrument',
        'numero_piste',
    ];

    public function arrangement(): BelongsTo
    {
        return $this->belongsTo(Arrangement::class, 'id_arrangement');
    }

    public function instrument(): BelongsTo
    {
        return $this->belongsTo(Instrument::class, 'id_instrument');
    }
}
