<?php

namespace App\Policies;

use App\Models\Neighborhood;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class NeighborhoodPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user, Neighborhood $neighborhood)
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Neighborhood  $neighborhood
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Neighborhood $neighborhood)
    {
        return $user->has_permission('view-neighborhood');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */

    public function index(User $user)
    {
        return $user->has_permission('index-neighborhood');
    }

    public function create(User $user)
    {
        return $user->has_permission('create-neighborhood');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Neighborhood  $neighborhood
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Neighborhood $neighborhood)
    {
        return $user->has_permission('update-neighborhood');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Neighborhood  $neighborhood
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Neighborhood $neighborhood)
    {
        return $user->has_permission('delete-neighborhood');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Neighborhood  $neighborhood
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Neighborhood $neighborhood)
    {
        return $user->has_permission('restore-neighborhood');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Neighborhood  $neighborhood
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Neighborhood $neighborhood)
    {
        return $user->has_permission('forcedelete-neighborhood');
    }

    public function print(User $user, Neighborhood $neighborhood)
    {
        return $user->has_permission('print-neighborhood');
    }

    public function import(User $user, Neighborhood $neighborhood)
    {
        return $user->has_permission('import-neighborhood');
    }

    public function export(User $user, Neighborhood $neighborhood)
    {
        return $user->has_permission('export-neighborhood');
    }
}
