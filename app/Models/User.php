<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Les attributs assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'date_creation',
        'role',
    ];

    /**
     * Les attributs cachés pour les sorties JSON.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts pour les attributs.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_creation' => 'date',
        'password' => 'hashed',
    ];

    /**
     * Relations : partitions créées par cet utilisateur.
     */
    public function partitions()
    {
        return $this->hasMany(Partition::class, 'id_createur');
    }
}
