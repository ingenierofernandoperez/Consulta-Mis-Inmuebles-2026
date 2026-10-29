<?php

namespace App\Policies;

use App\Models\TypeCommission;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TypeCommissionPolicy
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
        return $user->has_permission('index-typecommission');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TypeCommission  $typecommission
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, TypeCommission $typecommission)
    {
        return $user->has_permission('view-typecommission');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-typecommission');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeCommission  $typecommission
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, TypeCommission $typecommission)
    {
        return $user->has_permission('update-typecommission');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeCommission  $typecommission
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, TypeCommission $typecommission)
    {
        return $user->has_permission('delete-typecommission');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeCommission  $typecommission
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, TypeCommission $typecommission)
    {
        return $user->has_permission('restore-typecommission');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeCommission  $typecommission
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, TypeCommission $typecommission)
    {
        return $user->has_permission('forcedelete-typecommission');
    }

    public function print(User $user, TypeCommission $typecommission)
    {
        return $user->has_permission('print-typecommission');
    }

    public function import(User $user, TypeCommission $typecommission)
    {
        return $user->has_permission('import-typecommission');
    }

    public function export(User $user, TypeCommission $typecommission)
    {
        return $user->has_permission('export-typecommission');
    }
}
