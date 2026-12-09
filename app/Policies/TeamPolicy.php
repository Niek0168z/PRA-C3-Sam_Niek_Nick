<?php

namespace App\Policies;

use App\Models\Team;
use App\Models\User;

class TeamPolicy
{
    /**
     * Determine whether the user can add players to the team: only its coach can.
     */
    public function addPlayer(User $user, Team $team): bool
    {
        return $team->coach()->is($user);
    }
}
