<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Commentaire extends Model
{
    use HasFactory;

    protected $table = 'commentaire';

    protected $fillable = [
        'titre',
        'contenu',
        'note',
        'id_user',
        'id_arrangement',
    ];

    public function arrangement(): BelongsTo
    {
        return $this->belongsTo(Arrangement::class, 'id_arrangement');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function canModify($user)
    {
        return $user->id === $this->id_user || $user->role === 'admin';
    }
}
