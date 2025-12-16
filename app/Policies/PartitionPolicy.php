<?php

namespace App\Policies;

use App\Models\Partition;
use App\Models\User;

class PartitionPolicy
{
    /**
     * Le "Super-Pouvoir" de l'Admin.
     * Cette méthode s'exécute avant toutes les autres.
     * Si c'est un admin, il a le droit (true) sans qu'on vérifie le reste.
     */
    public function before(User $user, string $ability): bool|null
    {
        if ($user->role === 'admin') {
            return true;
        }
        return null; // Si pas admin, on continue les vérifications normales
    }

    /**
     * Qui peut voir la liste ? (Tout le monde, même les visiteurs si on veut)
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Qui peut voir une partition précise ? (Tout le monde connecté)
     */
    public function view(User $user, Partition $partition): bool
    {
        return true;
    }

    /**
     * Qui peut CRÉER une partition ?
     * -> Uniquement les arrangeurs (l'admin est déjà géré par before)
     */
    public function create(User $user): bool
    {
        return $user->role === 'arrangeur';
    }

    /**
     * Qui peut MODIFIER une partition ?
     * -> Le propriétaire de la partition
     */
    public function update(User $user, Partition $partition): bool
    {
        // On vérifie si l'ID de l'utilisateur correspond à l'ID du créateur de la partition
        return $user->id === $partition->id_createur;
    }

    /**
     * Qui peut SUPPRIMER une partition ?
     * -> Le propriétaire
     */
    public function delete(User $user, Partition $partition): bool
    {
        return $user->id === $partition->id_createur;
    }
}
