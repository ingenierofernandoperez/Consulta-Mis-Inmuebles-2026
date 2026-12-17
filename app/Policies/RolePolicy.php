<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class RolePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user, Role $role)
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Role  $role
     * @return \Illuminate\Auth\Access\Response|bool
     */

    public function index(User $user)
    {
        return $user->is_admin() || $user->has_permission('index-role');
    }

    public function view(User $user, Role $role)
    {
        return $user->is_admin() || $user->has_permission('view-role');
    }

    public function create(User $user)
    {
        return $user->is_admin() || $user->has_permission('create-role');
    }

    public function update(User $user, Role $role)
    {
        return $user->is_admin() || $user->has_permission('update-role');
    }

    public function delete(User $user, Role $role)
    {
        if ($role->slug === config('app.administrador_role')) {
            return false;
        }
        return $user->is_admin() || $user->has_permission('delete-role');
    }

    public function restore(User $user, Role $role = null)
    {
        return $user->is_admin() || $user->has_permission('restore-role');
    }

    public function forceDelete(User $user, Role $role)
    {
        return $user->is_admin() || $user->has_permission('forcedelete-role');
    }

    public function print(User $user, Role $role = null)
    {
        return $user->is_admin() || $user->has_permission('print-role');
    }

    public function import(User $user, Role $role = null)
    {
        return $user->is_admin() || $user->has_permission('import-role');
    }

    public function export(User $user, Role $role = null)
    {
        return $user->is_admin() || $user->has_permission('export-role');
    }
}
