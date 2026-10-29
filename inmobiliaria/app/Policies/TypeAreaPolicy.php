<?php

namespace App\Policies;

use App\Models\TypeArea;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TypeAreaPolicy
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
        return $user->has_permission('index-typearea');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TypeArea  $typearea
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, TypeArea $typearea)
    {
        return $user->has_permission('view-typearea');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-typearea');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeArea  $typearea
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, TypeArea $typearea)
    {
        return $user->has_permission('update-typearea');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeArea  $typearea
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, TypeArea $typearea)
    {
        return $user->has_permission('delete-typearea');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeArea  $typearea
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, TypeArea $typearea)
    {
        return $user->has_permission('restore-typearea');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeArea  $typearea
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, TypeArea $typearea)
    {
        return $user->has_permission('forcedelete-typearea');
    }

    public function print(User $user, TypeArea $typearea)
    {
        return $user->has_permission('print-typearea');
    }

    public function import(User $user, TypeArea $typearea)
    {
        return $user->has_permission('import-typearea');
    }

    public function export(User $user, TypeArea $typearea)
    {
        return $user->has_permission('export-typearea');
    }
}
