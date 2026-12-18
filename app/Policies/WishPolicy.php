<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Wish;

class WishPolicy
{
    public function update(User $user, Wish $wish): bool
    {
        return $user->id === $wish->invitation->user_id || $user->isAdmin();
    }

    public function delete(User $user, Wish $wish): bool
    {
        return $this->update($user, $wish);
    }
}
