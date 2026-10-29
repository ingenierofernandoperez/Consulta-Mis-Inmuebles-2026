<?php

namespace App\Policies;

use App\Models\ExternalAttribute;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ExternalAttributePolicy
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
        return $user->has_permission('index-externalattribute');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ExternalAttribute  $externalattribute
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, ExternalAttribute $externalattribute)
    {
        return $user->has_permission('view-externalattribute');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-externalattribute');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\ExternalAttribute  $externalattribute
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, ExternalAttribute $externalattribute)
    {
        return $user->has_permission('update-externalattribute');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\ExternalAttribute  $externalattribute
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, ExternalAttribute $externalattribute)
    {
        return $user->has_permission('delete-externalattribute');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\ExternalAttribute  $externalattribute
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, ExternalAttribute $externalattribute)
    {
        return $user->has_permission('restore-externalattribute');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\ExternalAttribute  $externalattribute
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, ExternalAttribute $externalattribute)
    {
        return $user->has_permission('forcedelete-externalattribute');
    }

    public function print(User $user, ExternalAttribute $externalattribute)
    {
        return $user->has_permission('print-externalattribute');
    }

    public function import(User $user, ExternalAttribute $externalattribute)
    {
        return $user->has_permission('import-externalattribute');
    }

    public function export(User $user, ExternalAttribute $externalattribute)
    {
        return $user->has_permission('export-externalattribute');
    }
}
