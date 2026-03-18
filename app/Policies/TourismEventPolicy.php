<?php

namespace App\Policies;

use App\Models\User;
use App\Models\TourismEvent;

class TourismEventPolicy
{
    public function view(User $user, TourismEvent $event)
    {
        return true;
    }

    public function update(User $user, TourismEvent $event)
    {
        return $user->id === $event->stakeholder_id;
    }

    public function delete(User $user, TourismEvent $event)
    {
        return $user->id === $event->stakeholder_id;
    }
}
