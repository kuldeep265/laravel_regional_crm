<?php

namespace App\Policies;

use App\Models\Lead;
use App\Models\User;

class LeadPolicy
{
    /**
     * All authenticated users can view leads.
     * Only admin can create, edit, delete.
     * Admin AND sales manager can convert a lead to a deal.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Lead $lead): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Lead $lead): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Lead $lead): bool
    {
        return $user->isAdmin();
    }

    /**
     * Admin and sales manager can convert a lead to a deal.
     */
    public function convert(User $user, Lead $lead): bool
    {
        return $user->isAdmin() || $user->isSalesManager();
    }
}
