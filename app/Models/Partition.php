<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partition extends Model
{
    use HasFactory;

    protected $table = 'partition';

    protected $fillable = [
        'nom',
        'categorie',
        'id_createur',
    ];

    public function createur()
    {
        return $this->belongsTo(User::class, 'id_createur');
    }
}
