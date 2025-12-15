<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Arrangement extends Model
{
    use HasFactory;

    protected $table = 'arrangement';

    protected $fillable = [
        'nom',
        'description',
        'fichier_audio',
        'id_partition',
        'id_arrangeur',
    ];

    public function partition(): BelongsTo
    {
        return $this->belongsTo(Partition::class, 'id_partition');
    }
    public function arrangeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_arrangeur');
    }
    public function commentaires(): HasMany
    {
        return $this->hasMany(Commentaire::class, 'id_arrangement');
    }

    public function instruments(): BelongsToMany
    {
        return $this->belongsToMany(Instrument::class, 'piste', 'id_arrangement', 'id_instrument')
            ->withPivot('numero_piste') // Champ pivot
            ->withTimestamps();
    }

    public function likes(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'like', 'id_arrangement', 'id_user')
            ->withPivot('est_like') // Champ pivot (true/false)
            ->withTimestamps();
    }
}
