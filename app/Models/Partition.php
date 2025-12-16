<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partition extends Model
{
    use HasFactory;

    protected $table = 'partition';

    protected $fillable = [
        'nom',
        'categorie',
        'description',
        'fichier_musicxml',
        'fichier_pdf',
        'id_createur',
    ];

    public function createur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_createur');
    }

    public function arrangements(): HasMany
    {
        return $this->hasMany(Arrangement::class, 'id_partition');
    }
}
