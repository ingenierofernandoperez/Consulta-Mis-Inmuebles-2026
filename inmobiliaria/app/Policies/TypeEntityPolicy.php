<?php

namespace App\Policies;

use App\Models\TypeEntity;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TypeEntityPolicy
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
        return $user->has_permission('index-typeentity');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TypeEntity  $typeentity
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, TypeEntity $typeentity)
    {
        return $user->has_permission('view-typeentity');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-typeentity');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeEntity  $typeentity
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, TypeEntity $typeentity)
    {
        return $user->has_permission('update-typeentity');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeEntity  $typeentity
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, TypeEntity $typeentity)
    {
        return $user->has_permission('delete-typeentity');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeEntity  $typeentity
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, TypeEntity $typeentity)
    {
        return $user->has_permission('restore-typeentity');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeEntity  $typeentity
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, TypeEntity $typeentity)
    {
        return $user->has_permission('forcedelete-typeentity');
    }

    public function print(User $user, TypeEntity $typeentity)
    {
        return $user->has_permission('print-typeentity');
    }

    public function import(User $user, TypeEntity $typeentity)
    {
        return $user->has_permission('import-typeentity');
    }

    public function export(User $user, TypeEntity $typeentity)
    {
        return $user->has_permission('export-typeentity');
    }
}
