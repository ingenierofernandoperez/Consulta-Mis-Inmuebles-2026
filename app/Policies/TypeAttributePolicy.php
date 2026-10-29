<?php

namespace App\Policies;

use App\Models\TypeAttribute;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TypeAttributePolicy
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
        return $user->has_permission('index-typeattribute');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TypeAttribute  $typeattribute
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, TypeAttribute $typeattribute)
    {
        return $user->has_permission('view-typeattribute');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-typeattribute');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeAttribute  $typeattribute
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, TypeAttribute $typeattribute)
    {
        return $user->has_permission('update-typeattribute');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeAttribute  $typeattribute
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, TypeAttribute $typeattribute)
    {
        return $user->has_permission('delete-typeattribute');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeAttribute  $typeattribute
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, TypeAttribute $typeattribute)
    {
        return $user->has_permission('restore-typeattribute');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeAttribute  $typeattribute
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, TypeAttribute $typeattribute)
    {
        return $user->has_permission('forcedelete-typeattribute');
    }

    public function print(User $user, TypeAttribute $typeattribute)
    {
        return $user->has_permission('print-typeattribute');
    }

    public function import(User $user, TypeAttribute $typeattribute)
    {
        return $user->has_permission('import-typeattribute');
    }

    public function export(User $user, TypeAttribute $typeattribute)
    {
        return $user->has_permission('export-typeattribute');
    }
}
