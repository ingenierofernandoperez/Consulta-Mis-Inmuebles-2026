<?php

namespace App\Policies;

use App\Models\TypeService;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TypeServicePolicy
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
        return $user->has_permission('index-typeservice');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TypeService  $typeservice
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, TypeService $typeservice)
    {
        return $user->has_permission('view-typeservice');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-typeservice');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeService  $typeservice
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, TypeService $typeservice)
    {
        return $user->has_permission('update-typeservice');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeService  $typeservice
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, TypeService $typeservice)
    {
        return $user->has_permission('delete-typeservice');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeService  $typeservice
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, TypeService $typeservice)
    {
        return $user->has_permission('restore-typeservice');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeService  $typeservice
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, TypeService $typeservice)
    {
        return $user->has_permission('forcedelete-typeservice');
    }

    public function print(User $user, TypeService $typeservice)
    {
        return $user->has_permission('print-typeservice');
    }

    public function import(User $user, TypeService $typeservice)
    {
        return $user->has_permission('import-typeservice');
    }

    public function export(User $user, TypeService $typeservice)
    {
        return $user->has_permission('export-typeservice');
    }
}
