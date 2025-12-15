<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Instrument extends Model
{
    use HasFactory;

    protected $table = 'instrument';

    protected $fillable = ['nom'];

    public function arrangements(): BelongsToMany
    {
        return $this->belongsToMany(Arrangement::class, 'piste', 'id_instrument', 'id_arrangement')
            ->withPivot('numero_piste')
            ->withTimestamps();
    }
}
