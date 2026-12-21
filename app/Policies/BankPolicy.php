<?php

namespace App\Policies;

use App\Models\Bank;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BankPolicy
{
    use HandlesAuthorization;

    /**
     * Administradores tienen acceso total al módulo de Bancos.
     */
    public function before(User $user, $ability)
    {
        if (method_exists($user, 'is_admin') && $user->is_admin()) {
            return true;
        }
    }

    public function viewAny(User $user)
    {
        return $user->has_permission('index-bank');
    }

    public function index(User $user)
    {
        return $user->has_permission('index-bank');
    }

    public function view(User $user, ?Bank $bank = null)
    {
        return $user->has_permission('view-bank') || $user->has_permission('index-bank');
    }

    public function create(User $user)
    {
        return $user->has_permission('create-bank');
    }

    public function update(User $user, ?Bank $bank = null)
    {
        return $user->has_permission('update-bank');
    }

    public function delete(User $user, ?Bank $bank = null)
    {
        return $user->has_permission('delete-bank');
    }

    public function restore(User $user, ?Bank $bank = null)
    {
        return $user->has_permission('restore-bank') || $user->has_permission('update-bank');
    }

    public function forceDelete(User $user, ?Bank $bank = null)
    {
        return $user->has_permission('forcedelete-bank');
    }

    public function print(User $user, ?Bank $bank = null)
    {
        return $user->has_permission('print-bank') || $user->has_permission('index-bank');
    }

    public function import(User $user, ?Bank $bank = null)
    {
        return $user->has_permission('import-bank') || $user->has_permission('create-bank');
    }

    public function export(User $user, ?Bank $bank = null)
    {
        return $user->has_permission('export-bank') || $user->has_permission('index-bank');
    }
}
