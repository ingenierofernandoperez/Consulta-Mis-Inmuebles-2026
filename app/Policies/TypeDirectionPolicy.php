<?php

namespace App\Policies;

use App\Models\TypeDirection;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TypeDirectionPolicy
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
        return $user->has_permission('index-typedirection');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TypeDirection  $typedirection
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, TypeDirection $typedirection)
    {
        return $user->has_permission('view-typedirection');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-typedirection');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeDirection  $typedirection
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, TypeDirection $typedirection)
    {
        return $user->has_permission('update-typedirection');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeDirection  $typedirection
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, TypeDirection $typedirection)
    {
        return $user->has_permission('delete-typedirection');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeDirection  $typedirection
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, TypeDirection $typedirection)
    {
        return $user->has_permission('restore-typedirection');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeDirection  $typedirection
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, TypeDirection $typedirection)
    {
        return $user->has_permission('forcedelete-typedirection');
    }

    public function print(User $user, TypeDirection $typedirection)
    {
        return $user->has_permission('print-typedirection');
    }

    public function import(User $user, TypeDirection $typedirection)
    {
        return $user->has_permission('import-typedirection');
    }

    public function export(User $user, TypeDirection $typedirection)
    {
        return $user->has_permission('export-typedirection');
    }
}
