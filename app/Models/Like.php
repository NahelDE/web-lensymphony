<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle pour la table pivot 'like'
 * Utilise la classe Pivot de Laravel car elle contient des données additionnelles.
 */
class Like extends Pivot
{
    protected $table = 'like';

    public $incrementing = false;

    protected $fillable = [
        'id_arrangement',
        'id_user',
        'est_like',
    ];

    protected $casts = [
        'est_like' => 'boolean',
    ];

    public function arrangement(): BelongsTo
    {
        return $this->belongsTo(Arrangement::class, 'id_arrangement');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
