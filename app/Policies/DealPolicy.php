<?php

namespace App\Policies;

use App\Models\Deal;
use App\Models\User;

class DealPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // pode listar negócios do tenant
    }

    public function view(User $user, Deal $deal): bool
    {
        return $user->tenant_id === $deal->tenant_id;
    }

    public function create(User $user): bool
    {
        return true; // qualquer user do tenant pode criar
    }

    public function update(User $user, Deal $deal): bool
    {
        return $user->tenant_id === $deal->tenant_id;
    }

    public function delete(User $user, Deal $deal): bool
    {
        return $user->tenant_id === $deal->tenant_id;
    }

    public function restore(User $user, Deal $deal): bool
    {
        return false;
    }

    public function forceDelete(User $user, Deal $deal): bool
    {
        return false;
    }
}
