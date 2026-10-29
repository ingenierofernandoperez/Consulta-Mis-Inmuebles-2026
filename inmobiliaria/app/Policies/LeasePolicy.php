<?php

namespace App\Policies;

use App\Models\Lease;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class LeasePolicy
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
        return $user->has_permission('index-lease');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Lease  $lease
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Lease $lease)
    {
        return $user->has_permission('view-lease');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-lease');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\Lease  $lease
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Lease $lease)
    {
        return $user->has_permission('update-lease');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Lease  $lease
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Lease $lease)
    {
        return $user->has_permission('delete-lease');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\Lease  $lease
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Lease $lease)
    {
        return $user->has_permission('restore-lease');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Lease  $lease
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Lease $lease)
    {
        return $user->has_permission('forcedelete-lease');
    }

    public function print(User $user, Lease $lease)
    {
        return $user->has_permission('print-lease');
    }

    public function import(User $user, Lease $lease)
    {
        return $user->has_permission('import-lease');
    }

    public function export(User $user, Lease $lease)
    {
        return $user->has_permission('export-lease');
    }
}
