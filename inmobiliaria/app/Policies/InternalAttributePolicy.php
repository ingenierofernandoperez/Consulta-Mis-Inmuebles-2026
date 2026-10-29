<?php

namespace App\Policies;

use App\Models\InternalAttribute;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class InternalAttributePolicy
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
        return $user->has_permission('index-internalattribute');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\InternalAttribute  $internalattribute
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, InternalAttribute $internalattribute)
    {
        return $user->has_permission('view-internalattribute');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-internalattribute');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\InternalAttribute  $internalattribute
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, InternalAttribute $internalattribute)
    {
        return $user->has_permission('update-internalattribute');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\InternalAttribute  $internalattribute
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, InternalAttribute $internalattribute)
    {
        return $user->has_permission('delete-internalattribute');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\InternalAttribute  $internalattribute
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, InternalAttribute $internalattribute)
    {
        return $user->has_permission('restore-internalattribute');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\InternalAttribute  $internalattribute
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, InternalAttribute $internalattribute)
    {
        return $user->has_permission('forcedelete-internalattribute');
    }

    public function print(User $user, InternalAttribute $internalattribute)
    {
        return $user->has_permission('print-internalattribute');
    }

    public function import(User $user, InternalAttribute $internalattribute)
    {
        return $user->has_permission('import-internalattribute');
    }

    public function export(User $user, InternalAttribute $internalattribute)
    {
        return $user->has_permission('export-internalattribute');
    }
}
