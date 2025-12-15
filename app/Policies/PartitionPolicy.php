<?php

namespace App\Policies;

use App\Models\Partition;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PartitionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Partition $partition): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role === 'arrangeur';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Partition $partition): bool
    {
        return $user->role === 'arrangeur' && $user->id === $partition->user_id;
    }
    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Partition $partition): bool
    {
        return $user->role === 'arrangeur' && $user->id === $partition->user_id;
    }
    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Partition $partition): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Partition $partition): bool
    {
        return false;
    }
}



