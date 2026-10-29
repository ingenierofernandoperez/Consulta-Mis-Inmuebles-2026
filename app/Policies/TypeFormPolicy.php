<?php

namespace App\Policies;

use App\Models\TypeForm;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TypeFormPolicy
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
        return $user->has_permission('index-typeform');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TypeForm  $typeform
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, TypeForm $typeform)
    {
        return $user->has_permission('view-typeform');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-typeform');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeForm  $typeform
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, TypeForm $typeform)
    {
        return $user->has_permission('update-typeform');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeForm  $typeform
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, TypeForm $typeform)
    {
        return $user->has_permission('delete-typeform');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeForm  $typeform
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, TypeForm $typeform)
    {
        return $user->has_permission('restore-typeform');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeForm  $typeform
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, TypeForm $typeform)
    {
        return $user->has_permission('forcedelete-typeform');
    }

    public function print(User $user, TypeForm $typeform)
    {
        return $user->has_permission('print-typeform');
    }

    public function import(User $user, TypeForm $typeform)
    {
        return $user->has_permission('import-typeform');
    }

    public function export(User $user, TypeForm $typeform)
    {
        return $user->has_permission('export-typeform');
    }
}
