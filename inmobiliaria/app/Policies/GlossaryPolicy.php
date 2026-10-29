<?php

namespace App\Policies;
use App\Models\Glossary;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class GlossaryPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user, Glossary $glossary)
    {
        return $user->has_permission('viewAny-glossary');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Glossary  $glossary
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Glossary $glossary)
    {
        return true;
       // return $user->has_permission('view-glossary');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */

    public function index(User $user)
    {
        return true;
       // return $user->has_permission('index-glossary');
    }

    public function create(User $user)
    {
        return true;
       // return $user->has_permission('create-glossary');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Glossary  $glossary
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Glossary $glossary)
    {
        return true;
        //return $user->has_permission('update-glossary');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Glossary  $glossary
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Glossary $glossary)
    {
        return $user->has_permission('delete-glossary');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Glossary  $glossary
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Glossary $glossary)
    {
        return $user->has_permission('restore-glossary');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Glossary  $glossary
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Glossary $glossary)
    {
        return $user->has_permission('forcedelete-glossary');
    }

    public function print(User $user, Glossary $glossary)
    {
        return $user->has_permission('print-glossary');
    }

    public function import(User $user)
    {
        return $user->has_permission('import-glossary');
    }

    public function export(User $user)
    {
        return $user->has_permission('export-glossary');
    }
}
