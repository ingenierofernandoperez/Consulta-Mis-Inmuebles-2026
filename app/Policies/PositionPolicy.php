<?php

namespace App\Policies;

use App\Models\Position;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PositionPolicy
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
        return $user->is_admin() || $user->has_permission('index-position');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Position  $position
     * @return \Illuminate\Auth\Access\Response|bool
     */

    public function index(User $user)
    {
        return $user->is_admin() || $user->has_permission('index-position');
    }

    public function view(User $user, Position $position)
    {
        return $user->is_admin() || $user->has_permission('view-position');
    }

    public function create(User $user)
    {
        return $user->is_admin() || $user->has_permission('create-position');
    }

    public function update(User $user, Position $position)
    {
        return $user->is_admin() || $user->has_permission('update-position');
    }

    public function delete(User $user, Position $position)
    {
        return $user->is_admin() || $user->has_permission('delete-position');
    }

    public function restore(User $user, Position $position = null)
    {
        return $user->is_admin() || $user->has_permission('restore-position');
    }

    public function forceDelete(User $user, Position $position)
    {
        return $user->is_admin() || $user->has_permission('forcedelete-position');
    }

    public function print(User $user, Position $position = null)
    {
        return $user->is_admin() || $user->has_permission('print-position');
    }

    public function import(User $user, Position $position = null)
    {
        return $user->is_admin() || $user->has_permission('import-position');
    }

    public function export(User $user, Position $position = null)
    {
        return $user->is_admin() || $user->has_permission('export-position');
    }
}
