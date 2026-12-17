<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    public function index(User $user)
    {
        return $user->is_admin() || $user->has_permission('index-user');
    }

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        return $user->has_permission('view-any-user');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\User  $model
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, User $model)
    {
        return $user->id == $model->id || $user->is_admin() || $user->has_permission('view-user');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->is_admin() || $user->has_permission('create-user');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\User  $model
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, User $model)
    {
        if ($user->id == $model->id) {
            return true;
        }

        if ($user->is_admin()) {
            return true;
        }

        if ($user->has_permission('update-user')) {
            if ($user->has_role(config('app.secretario_role')) && !$model->has_role(config('app.administrador_role'))) {
                return true;
            }
        }
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\User  $model
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, User $model)
    {
        if ($user->id == $model->id) {
            return false;
        }
        return $user->is_admin() || $user->has_permission('delete-user');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\User  $model
     * @return \Illuminate\Auth\Access\Response|bool
     */

    public function restore(User $user, User $model = null)
    {
        return $user->is_admin() || $user->has_permission('restore-user');
    }
/*
    public function make_restore(User $user)
    {
        return $user->has_permission('make-restore-user');
    }
*/
    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\User  $model
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user)
    {
        return $user->has_permission('force-delete-user');
    }

    public function print(User $user)
    {
        return $user->has_permission('print-user');
    }

    public function send(User $user)
    {
        return $user->has_permission('send-user');
    }

    public function generatePdfUser(User $user)
    {
        return $user->has_permission('generate-pdf-user');
    }

    public function viewProfileUser(User $user)
    {
        return $user->has_permission('view-profile-user');
    }

    public function accessApiUser(User $user)
    {
        return $user->has_permission('access-api-user');
    }

    public function search(User $user)
    {
        return $user->has_permission('search-user');
    }

    public function assign_user_user(User $user)
    {
        return $user->has_permission('assign-user-user');
    }

    public function assign_role(User $user)
    {
        return $user->is_admin() || $user->has_permission('assign-role-user');
    }

    public function assign_position(User $user)
    {
        return $user->is_admin() || $user->has_permission('assign-position-user');
    }

    public function assign_speciality(User $user)
    {
        return $user->is_admin() || $user->has_permission('assign-speciality-user');
    }

    public function assign_permission(User $user)
    {
        return $user->is_admin() || $user->has_permission('assign-permission-user');
    }

    public function import(User $user)
    {
        return $user->is_admin() || $user->has_permission('import-user');
    }

    public function export(User $user)
    {
        return $user->is_admin() || $user->has_permission('export-user');
    }

    public function update_password(User $user, User $model)
    {
        return $user->id == $model->id;
    }

    public function view_appointments_calendar(User $user, User $model)
    {
        if($user->has_role(config('app.agente_role')))
        {
            return $user->id == $model->id;
        }
        else
        {
            return true;
        }
    }
}
