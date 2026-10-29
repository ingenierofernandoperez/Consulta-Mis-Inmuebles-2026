<?php

namespace App\Policies;

use App\Models\Commission;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CommissionPolicy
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
        return $user->has_permission('index-commission');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Commission  $commission
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Commission $commission)
    {
        return $user->has_permission('view-commission');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-commission');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\Commission  $commission
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Commission $commission)
    {
        return $user->has_permission('update-commission');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Commission  $commission
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Commission $commission)
    {
        return $user->has_permission('delete-commission');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\Commission  $commission
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Commission $commission)
    {
        return $user->has_permission('restore-commission');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Commission  $commission
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Commission $commission)
    {
        return $user->has_permission('forcedelete-commission');
    }

    public function print(User $user, Commission $commission)
    {
        return $user->has_permission('print-commission');
    }

    public function import(User $user, Commission $commission)
    {
        return $user->has_permission('import-commission');
    }

    public function export(User $user, Commission $commission)
    {
        return $user->has_permission('export-commission');
    }
}
