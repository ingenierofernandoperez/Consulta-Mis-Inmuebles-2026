<?php

namespace App\Policies;
use App\Models\Agency;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AgencyPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user, Agency $agency)
    {
        return $user->has_permission('viewAny-agency');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Agency  $agency
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Agency $agency)
    {
        return $user->has_permission('view-agency');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */

    public function index(User $user)
    {
        return $user->has_permission('index-agency');
    }

    public function create(User $user)
    {
        return $user->has_permission('create-agency');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Agency  $agency
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Agency $agency)
    {
        return $user->has_permission('update-agency');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Agency  $agency
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Agency $agency)
    {
        return $user->has_permission('delete-agency');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Agency  $agency
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Agency $agency)
    {
        return $user->has_permission('restore-agency');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Agency  $agency
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Agency $agency)
    {
        return $user->has_permission('forcedelete-agency');
    }

    public function print(User $user, Agency $agency)
    {
        return $user->has_permission('print-agency');
    }

    public function import(User $user)
    {
        return $user->has_permission('import-agency');
    }

    public function export(User $user)
    {
        return $user->has_permission('export-agency');
    }
}
