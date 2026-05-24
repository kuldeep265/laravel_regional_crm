<?php

namespace App\Policies;

use App\Models\Deal;
use App\Models\User;

class DealPolicy
{
    /**
     * All authenticated users can view deals.
     * Only admins can create, edit, delete.
     * Assigned users (any role) can accept or reject their own deal.
     */
    public function viewAny(User $user): bool
    {
        return true; // everyone sees the list
    }

    public function view(User $user, Deal $deal): bool
    {
        return true; // everyone can view a deal
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Deal $deal): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Deal $deal): bool
    {
        return $user->isAdmin();
    }

    public function updateStage(User $user, Deal $deal): bool
    {
        return $user->isAdmin();
    }

    /**
     * Any user assigned to the deal can accept (close_won) or reject (close_lost) it.
     */
    public function acceptOrReject(User $user, Deal $deal): bool
    {
        return $deal->assigned_to === $user->id && $deal->status === 'open';
    }
}
