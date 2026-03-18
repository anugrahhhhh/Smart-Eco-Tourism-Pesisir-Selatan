<?php

namespace App\Policies;

use App\Models\User;
use App\Models\EnvironmentalReport;

class EnvironmentalReportPolicy
{
    public function view(User $user, EnvironmentalReport $report)
    {
        return true;
    }

    public function update(User $user, EnvironmentalReport $report)
    {
        return $user->id === $report->stakeholder_id;
    }

    public function delete(User $user, EnvironmentalReport $report)
    {
        return $user->id === $report->stakeholder_id;
    }
}
