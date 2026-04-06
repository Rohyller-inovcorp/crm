<?php

namespace App\Policies;

use App\Models\User;
use App\Models\LeadForm;

class LeadFormPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, LeadForm $form): bool
    {
        return $user->tenant_id === $form->tenant_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, LeadForm $form): bool
    {
        return $user->tenant_id === $form->tenant_id;
    }

    public function delete(User $user, LeadForm $form): bool
    {
        return $user->tenant_id === $form->tenant_id;
    }
}
