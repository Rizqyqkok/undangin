<?php

namespace App\Policies;

use App\Models\Invitation;
use App\Models\User;

class InvitationPolicy
{
    public function before(User $user): ?bool
    {
        return $user->is_suspended ? false : null;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Invitation $invitation): bool
    {
        return $user->id === $invitation->user_id || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Invitation $invitation): bool
    {
        return $user->id === $invitation->user_id && ! $invitation->isTakenDown();
    }

    /** Manage guests / moderate wishes / export */
    public function manage(User $user, Invitation $invitation): bool
    {
        return $user->id === $invitation->user_id || $user->isAdmin();
    }

    public function publish(User $user, Invitation $invitation): bool
    {
        return $this->update($user, $invitation) && $invitation->hasActivePlan();
    }

    public function pay(User $user, Invitation $invitation): bool
    {
        return $this->update($user, $invitation);
    }

    public function delete(User $user, Invitation $invitation): bool
    {
        return $user->id === $invitation->user_id || $user->isAdmin();
    }

    public function takedown(User $user, Invitation $invitation): bool
    {
        return $user->isAdmin();
    }
}
