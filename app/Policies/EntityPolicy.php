<?php

namespace App\Policies;

use App\Models\Entity;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class EntityPolicy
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
        return $user->has_permission('index-entity');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Entity  $entity
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Entity $entity)
    {
        return $user->has_permission('view-entity');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-entity');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\Entity  $entity
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Entity $entity)
    {
        return $user->has_permission('update-entity');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Entity  $entity
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Entity $entity)
    {
        return $user->has_permission('delete-entity');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\Entity  $entity
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Entity $entity)
    {
        return $user->has_permission('restore-entity');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Entity  $entity
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Entity $entity)
    {
        return $user->has_permission('forcedelete-entity');
    }

    public function print(User $user, Entity $entity)
    {
        return $user->has_permission('print-entity');
    }

    public function import(User $user, Entity $entity)
    {
        return $user->has_permission('import-entity');
    }

    public function export(User $user, Entity $entity)
    {
        return $user->has_permission('export-entity');
    }
}
