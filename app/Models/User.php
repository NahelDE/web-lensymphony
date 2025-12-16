<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Contracts\Auth\MustVerifyEmail;
class User extends Authenticatable implements MustVerifyEmail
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
            ->withPivot('est_like')
            ->withTimestamps();
    }

    //CES DEUX METHODES SERVENT A LA VUE EDIT BLADE, CAR DANS EDIT BLADE ON A UN CHAMPS NOM ET UN CHAMPS PRENOM
    //ET DANS LA DB ON A UN CHAMPS NAME, DUCOUP POUR old() C CHIANT , IL FAUT DONC FAIRE UNE METHODE QUI RENVOIE
    //LE NOM ET LE PRENOM

    public function getPrenomAttribute()
    {
        return explode(' ', $this->name)[0] ?? '';
    }

    public function getNomAttribute()
    {
        return isset(explode(' ', $this->name)[1]) ? implode(' ', array_slice(explode(' ', $this->name), 1)) : '';
    }

    public function isAdmin()
    {
        return $this->role === 'admin'; // ou 'ADMIN', selon comment tu stockes le rôle
    }

}
