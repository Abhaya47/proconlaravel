<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WholeList;
use Illuminate\Auth\Access\Response;

class WholeListPolicy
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
    public function view(User $user, WholeList $wholeList): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, WholeList $wholeList): bool
    {
        return $user->id === $wholeList->uid;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, WholeList $wholeList): bool
    {
        return $user->id === $wholeList->uid;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WholeList $wholeList): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WholeList $wholeList): bool
    {
        return false;
    }
}
