<?php

namespace App\Policies;

use App\Models\Swap;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SwapPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        return false;
    }

    public function index(User $user)
    {
        return $user->has_permission('index-swap');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Swap  $swap
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Swap $swap)
    {
        return $user->has_permission('view-swap');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-swap');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\Swap  $swap
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Swap $swap)
    {
        return $user->has_permission('update-swap');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Swap  $swap
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Swap $swap)
    {
        return $user->has_permission('delete-swap');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\Swap  $swap
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Swap $swap)
    {
        return $user->has_permission('restore-swap');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Swap  $swap
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Swap $swap)
    {
        return $user->has_permission('forcedelete-swap');
    }

    public function print(User $user, Swap $swap)
    {
        return $user->has_permission('print-swap');
    }

    public function import(User $user, Swap $swap)
    {
        return $user->has_permission('import-swap');
    }

    public function export(User $user, Swap $swap)
    {
        return $user->has_permission('export-swap');
    }
}
