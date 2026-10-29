<?php

namespace App\Policies;

use App\Models\TypeInventory;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TypeInventoryPolicy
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
        return $user->has_permission('index-typeinventory');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TypeInventory  $typeinventory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, TypeInventory $typeinventory)
    {
        return $user->has_permission('view-typeinventory');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-typeinventory');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeInventory  $typeinventory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, TypeInventory $typeinventory)
    {
        return $user->has_permission('update-typeinventory');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeInventory  $typeinventory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, TypeInventory $typeinventory)
    {
        return $user->has_permission('delete-typeinventory');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeInventory  $typeinventory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, TypeInventory $typeinventory)
    {
        return $user->has_permission('restore-typeinventory');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeInventory  $typeinventory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, TypeInventory $typeinventory)
    {
        return $user->has_permission('forcedelete-typeinventory');
    }

    public function print(User $user, TypeInventory $typeinventory)
    {
        return $user->has_permission('print-typeinventory');
    }

    public function import(User $user, TypeInventory $typeinventory)
    {
        return $user->has_permission('import-typeinventory');
    }

    public function export(User $user, TypeInventory $typeinventory)
    {
        return $user->has_permission('export-typeinventory');
    }
}
