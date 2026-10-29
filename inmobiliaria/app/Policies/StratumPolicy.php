<?php

namespace App\Policies;

use App\Models\Stratum;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class StratumPolicy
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
        return $user->has_permission('index-stratum');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Stratum  $stratum
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Stratum $stratum)
    {
        return $user->has_permission('view-stratum');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-stratum');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\Stratum  $stratum
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Stratum $stratum)
    {
        return $user->has_permission('update-stratum');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Stratum  $stratum
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Stratum $stratum)
    {
        return $user->has_permission('delete-stratum');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\Stratum  $stratum
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Stratum $stratum)
    {
        return $user->has_permission('restore-stratum');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Stratum  $stratum
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Stratum $stratum)
    {
        return $user->has_permission('forcedelete-stratum');
    }

    public function print(User $user, Stratum $stratum)
    {
        return $user->has_permission('print-stratum');
    }

    public function import(User $user, Stratum $stratum)
    {
        return $user->has_permission('import-stratum');
    }

    public function export(User $user, Stratum $stratum)
    {
        return $user->has_permission('export-stratum');
    }
}
