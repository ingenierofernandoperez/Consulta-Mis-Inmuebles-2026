<?php

namespace App\Policies;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PermissionPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user, Permission $permission)
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Permission  $permission
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Permission $permission)
    {
        return $user->is_admin() || $user->has_permission('view-permission');
    }

    public function index(User $user)
    {
        return $user->is_admin() || $user->has_permission('index-permission');
    }

    public function create(User $user)
    {
        return $user->is_admin() || $user->has_permission('create-permission');
    }

    public function update(User $user, Permission $permission)
    {
        return $user->is_admin() || $user->has_permission('update-permission');
    }

    public function delete(User $user, Permission $permission)
    {
        return $user->is_admin() || $user->has_permission('delete-permission');
    }

    public function restore(User $user, Permission $permission = null)
    {
        return $user->is_admin() || $user->has_permission('restore-permission');
    }

    public function forceDelete(User $user, Permission $permission)
    {
        return $user->is_admin() || $user->has_permission('forcedelete-permission');
    }

    public function print(User $user, Permission $permission = null)
    {
        return $user->is_admin() || $user->has_permission('print-permission');
    }

    public function import(User $user, Permission $permission = null)
    {
        return $user->is_admin() || $user->has_permission('import-permission');
    }

    public function export(User $user, Permission $permission = null)
    {
        return $user->is_admin() || $user->has_permission('export-permission');
    }
}
