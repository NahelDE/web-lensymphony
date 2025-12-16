<?php

namespace App\Policies;

use App\Models\Arrangement;
use App\Models\User;
use App\Models\Partition;

class ArrangementPolicy
{
    public function before(User $user, string $ability): bool|null
    {
        if ($user->role === 'admin') {
            return true;
        }
        return null;
    }

    public function create(User $user): bool
    {
        return $user->role === 'arrangeur';
    }

    public function update(User $user, Arrangement $arrangement): bool
    {
        return $user->id === $arrangement->id_arrangeur;
    }

    public function delete(User $user, Arrangement $arrangement): bool
    {
        return $user->id === $arrangement->id_arrangeur;
    }
}
