<?php

namespace App\Services;

use App\Models\SleepSession;
use App\Models\User;

class SleepDebtService
{
    public function calculateForUser(User $user, int $days = 7): int
    {
        $sessions = SleepSession::query()
            ->where('user_id', $user->id)
            ->whereNotNull('ended_at')
            ->orderByDesc('ended_at')
            ->limit($days)
            ->get(['duration_minutes', 'target_minutes']);

        return (int) $sessions->sum(function (SleepSession $session): int {
            if ($session->duration_minutes === null) {
                return 0;
            }

            return max(0, $session->target_minutes - $session->duration_minutes);
        });
    }
}
