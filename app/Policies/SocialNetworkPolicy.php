<?php

namespace App\Policies;

use App\Models\SocialNetwork;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SocialNetworkPolicy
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
        return $user->has_permission('index-socialnetwork');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\SocialNetwork  $socialnetwork
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, SocialNetwork $socialnetwork)
    {
        return $user->has_permission('view-socialnetwork');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-socialnetwork');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\SocialNetwork  $socialnetwork
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, SocialNetwork $socialnetwork)
    {
        return $user->has_permission('update-socialnetwork');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\SocialNetwork  $socialnetwork
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, SocialNetwork $socialnetwork)
    {
        return $user->has_permission('delete-socialnetwork');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\SocialNetwork  $socialnetwork
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, SocialNetwork $socialnetwork)
    {
        return $user->has_permission('restore-socialnetwork');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\SocialNetwork  $socialnetwork
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, SocialNetwork $socialnetwork)
    {
        return $user->has_permission('forcedelete-socialnetwork');
    }

    public function print(User $user, SocialNetwork $socialnetwork)
    {
        return $user->has_permission('print-socialnetwork');
    }

    public function import(User $user, SocialNetwork $socialnetwork)
    {
        return $user->has_permission('import-socialnetwork');
    }

    public function export(User $user, SocialNetwork $socialnetwork)
    {
        return $user->has_permission('export-socialnetwork');
    }
}
