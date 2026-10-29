<?php

namespace App\Policies;

use App\Models\AttributePost;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AttributePostPolicy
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
        return $user->has_permission('index-attributepost');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AttributePost  $attributepost
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, AttributePost $attributepost)
    {
        return $user->has_permission('view-attributepost');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-attributepost');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\AttributePost  $attributepost
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, AttributePost $attributepost)
    {
        return $user->has_permission('update-attributepost');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\AttributePost  $attributepost
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, AttributePost $attributepost)
    {
        return $user->has_permission('delete-attributepost');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\AttributePost  $attributepost
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, AttributePost $attributepost)
    {
        return $user->has_permission('restore-attributepost');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\AttributePost  $attributepost
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, AttributePost $attributepost)
    {
        return $user->has_permission('forcedelete-attributepost');
    }

    public function print(User $user, AttributePost $attributepost)
    {
        return $user->has_permission('print-attributepost');
    }

    public function import(User $user, AttributePost $attributepost)
    {
        return $user->has_permission('import-attributepost');
    }

    public function export(User $user, AttributePost $attributepost)
    {
        return $user->has_permission('export-attributepost');
    }
}
