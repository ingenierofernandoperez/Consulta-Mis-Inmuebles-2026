<?php

namespace App\Policies;

use App\Models\Management;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ManagementPolicy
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
        return $user->has_permission('index-management');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Management  $management
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Management $management)
    {
        return $user->has_permission('view-management');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-management');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\Management  $management
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Management $management)
    {
        return $user->has_permission('update-management');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Management  $management
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Management $management)
    {
        return $user->has_permission('delete-management');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\Management  $management
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Management $management)
    {
        return $user->has_permission('restore-management');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Management  $management
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Management $management)
    {
        return $user->has_permission('forcedelete-management');
    }

    public function print(User $user, Management $management)
    {
        return $user->has_permission('print-management');
    }

    public function import(User $user, Management $management)
    {
        return $user->has_permission('import-management');
    }

    public function export(User $user, Management $management)
    {
        return $user->has_permission('export-management');
    }
}
