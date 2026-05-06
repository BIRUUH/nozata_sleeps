<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserBadge;

class BadgeService
{
    public function syncStreakBadges(User $user, int $streak): void
    {
        $milestones = [
            3 => '3 Hari Konsisten',
            7 => '7 Hari Konsisten',
            30 => '30 Hari Konsisten',
        ];

        foreach ($milestones as $days => $label) {
            if ($streak >= $days) {
                UserBadge::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'badge_key' => "streak_{$days}",
                    ],
                    [
                        'label' => $label,
                        'earned_at' => now(),
                    ]
                );
            }
        }
    }
}
