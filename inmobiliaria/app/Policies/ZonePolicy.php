<?php

namespace App\Policies;

use App\Models\Zone;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ZonePolicy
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
        return $user->has_permission('index-zone');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Zone  $zone
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Zone $zone)
    {
        return $user->has_permission('view-zone');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-zone');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\Zone  $zone
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Zone $zone)
    {
        return $user->has_permission('update-zone');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Zone  $zone
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Zone $zone)
    {
        return $user->has_permission('delete-zone');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\Zone  $zone
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Zone $zone)
    {
        return $user->has_permission('restore-zone');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Zone  $zone
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Zone $zone)
    {
        return $user->has_permission('forcedelete-zone');
    }

    public function print(User $user, Zone $zone)
    {
        return $user->has_permission('print-zone');
    }

    public function import(User $user, Zone $zone)
    {
        return $user->has_permission('import-zone');
    }

    public function export(User $user, Zone $zone)
    {
        return $user->has_permission('export-zone');
    }
}
