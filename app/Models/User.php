<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'date_creation',
        'role',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_creation' => 'date',
//        'password' => 'hashed',
    ];

    public function partitions(): HasMany
    {
        return $this->hasMany(Partition::class, 'id_createur');
    }

    public function arrangements(): HasMany
    {
        return $this->hasMany(Arrangement::class, 'id_arrangeur');
    }

    public function commentaires(): HasMany
    {
        return $this->hasMany(Commentaire::class, 'id_user');
    }

    public function likes(): BelongsToMany
    {
        return $this->belongsToMany(Arrangement::class, 'like', 'id_user', 'id_arrangement')
            ->withPivot('est_like') // Inclure le champ boolean like/dislike
            ->withTimestamps();
    }
}
