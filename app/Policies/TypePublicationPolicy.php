<?php

namespace App\Policies;

use App\Models\TypePublication;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TypePublicationPolicy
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
        return $user->has_permission('index-typepublication');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TypePublication  $typepublication
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, TypePublication $typepublication)
    {
        return $user->has_permission('view-typepublication');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-typepublication');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypePublication  $typepublication
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, TypePublication $typepublication)
    {
        return $user->has_permission('update-typepublication');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypePublication  $typepublication
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, TypePublication $typepublication)
    {
        return $user->has_permission('delete-typepublication');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypePublication  $typepublication
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, TypePublication $typepublication)
    {
        return $user->has_permission('restore-typepublication');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypePublication  $typepublication
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, TypePublication $typepublication)
    {
        return $user->has_permission('forcedelete-typepublication');
    }

    public function print(User $user, TypePublication $typepublication)
    {
        return $user->has_permission('print-typepublication');
    }

    public function import(User $user, TypePublication $typepublication)
    {
        return $user->has_permission('import-typepublication');
    }

    public function export(User $user, TypePublication $typepublication)
    {
        return $user->has_permission('export-typepublication');
    }
}
