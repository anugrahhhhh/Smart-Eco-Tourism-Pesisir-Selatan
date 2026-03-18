<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ConservationActivity;

class ConservationActivityPolicy
{
    public function view(User $user, ConservationActivity $activity)
    {
        return true;
    }

    public function update(User $user, ConservationActivity $activity)
    {
        return $user->id === $activity->stakeholder_id;
    }

    public function delete(User $user, ConservationActivity $activity)
    {
        return $user->id === $activity->stakeholder_id;
    }
}
