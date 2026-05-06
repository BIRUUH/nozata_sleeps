<?php

namespace App\Services;

use App\Models\SleepScore;
use App\Models\SleepSession;
use App\Models\User;
use Carbon\CarbonInterface;

class SleepScoreService
{
    public function calculateAndPersist(SleepSession $session): SleepScore
    {
        $metrics = $this->buildMetrics($session);

        return SleepScore::updateOrCreate(
            ['sleep_session_id' => $session->id],
            [
                'user_id' => $session->user_id,
                'score' => $metrics['score'],
                'category' => $metrics['category'],
                'duration_component' => $metrics['duration_component'],
                'consistency_component' => $metrics['consistency_component'],
                'disturbance_component' => $metrics['disturbance_component'],
                'subjective_component' => $metrics['subjective_component'],
                'streak_component' => $metrics['streak_component'],
                'weekly_comparison_percent' => $metrics['weekly_comparison_percent'],
                'insight' => $metrics['insight'],
            ]
        );
    }

    public function buildMetrics(SleepSession $session): array
    {
        $durationComponent = $this->durationComponent($session);
        $consistencyComponent = $this->consistencyComponent($session);
        $disturbanceComponent = $this->disturbanceComponent($session);
        $subjectiveComponent = $this->subjectiveComponent($session);
        $streak = $this->consistencyStreak($session->user, $session->ended_at);
        $streakComponent = min(10, (int) floor($streak / 3));

        $rawScore = $durationComponent + $consistencyComponent + $disturbanceComponent + $subjectiveComponent + $streakComponent;
        $score = max(0, min(100, $rawScore));
        $category = $this->categoryFromScore($score);
        $weeklyComparisonPercent = $this->weeklyComparisonPercent($session->user, $score, $session->ended_at);

        return [
            'score' => $score,
            'category' => $category,
            'duration_component' => $durationComponent,
            'consistency_component' => $consistencyComponent,
            'disturbance_component' => $disturbanceComponent,
            'subjective_component' => $subjectiveComponent,
            'streak_component' => $streakComponent,
            'weekly_comparison_percent' => $weeklyComparisonPercent,
            'insight' => $this->buildInsight($category, $weeklyComparisonPercent, $streak),
        ];
    }

    public function categoryFromScore(int $score): string
    {
        return match (true) {
            $score >= 85 => 'Excellent',
            $score >= 70 => 'Good',
            $score >= 55 => 'Fair',
            $score >= 40 => 'Poor',
            default => 'Critical',
        };
    }

    public function consistencyStreak(User $user, ?CarbonInterface $reference = null): int
    {
        $datePointer = ($reference ?? now())->copy()->startOfDay();
        $streak = 0;

        while (true) {
            $session = SleepSession::query()
                ->where('user_id', $user->id)
                ->whereDate('ended_at', $datePointer->toDateString())
                ->whereNotNull('duration_minutes')
                ->orderByDesc('ended_at')
                ->first(['duration_minutes', 'target_minutes']);

            if (! $session) {
                break;
            }

            if ($session->duration_minutes < (int) floor($session->target_minutes * 0.9)) {
                break;
            }

            $streak++;
            $datePointer->subDay();
        }

        return $streak;
    }

    private function durationComponent(SleepSession $session): int
    {
        if (! $session->duration_minutes || $session->target_minutes <= 0) {
            return 0;
        }

        $ratio = $session->duration_minutes / $session->target_minutes;

        if ($ratio >= 1) {
            return 35;
        }

        if ($ratio >= 0.9) {
            return 30;
        }

        if ($ratio >= 0.8) {
            return 24;
        }

        if ($ratio >= 0.7) {
            return 18;
        }

        if ($ratio >= 0.6) {
            return 12;
        }

        return 5;
    }

    private function consistencyComponent(SleepSession $session): int
    {
        if (! $session->started_at) {
            return 0;
        }

        $history = SleepSession::query()
            ->where('user_id', $session->user_id)
            ->where('id', '!=', $session->id)
            ->whereNotNull('started_at')
            ->orderByDesc('started_at')
            ->limit(7)
            ->get(['started_at']);

        if ($history->isEmpty()) {
            return 14;
        }

        $targetMinute = $history->avg(function (SleepSession $item): float {
            return (float) ($item->started_at->hour * 60 + $item->started_at->minute);
        });
        $currentMinute = $session->started_at->hour * 60 + $session->started_at->minute;
        $diff = abs((int) round($currentMinute - $targetMinute));
        $wrappedDiff = min($diff, 1440 - $diff);

        if ($wrappedDiff <= 20) {
            return 20;
        }

        if ($wrappedDiff <= 40) {
            return 17;
        }

        if ($wrappedDiff <= 60) {
            return 13;
        }

        if ($wrappedDiff <= 90) {
            return 9;
        }

        return 4;
    }

    private function disturbanceComponent(SleepSession $session): int
    {
        return match (true) {
            $session->disturbance_count <= 0 => 15,
            $session->disturbance_count === 1 => 12,
            $session->disturbance_count <= 3 => 8,
            $session->disturbance_count <= 5 => 4,
            default => 2,
        };
    }

    private function subjectiveComponent(SleepSession $session): int
    {
        if (! $session->subjective_rating) {
            return 8;
        }

        $rawRating = (int) $session->subjective_rating;
        $normalized = $rawRating <= 5 ? $rawRating * 2 : $rawRating;
        $normalized = max(1, min(10, $normalized));

        return (int) round(($normalized / 10) * 20);
    }

    private function weeklyComparisonPercent(User $user, int $currentScore, ?CarbonInterface $reference = null): float
    {
        $anchor = ($reference ?? now())->copy();
        $prevWeekStart = $anchor->copy()->subDays(14)->startOfDay();
        $prevWeekEnd = $anchor->copy()->subDays(8)->endOfDay();

        $previousAverage = SleepScore::query()
            ->where('user_id', $user->id)
            ->whereBetween('created_at', [$prevWeekStart, $prevWeekEnd])
            ->avg('score');

        if (! $previousAverage || $previousAverage <= 0) {
            return 0.0;
        }

        return round((($currentScore - $previousAverage) / $previousAverage) * 100, 2);
    }

    private function buildInsight(string $category, float $weeklyPercent, int $streak): string
    {
        $trend = $weeklyPercent >= 0
            ? 'naik '.number_format($weeklyPercent, 1).'% dari minggu sebelumnya'
            : 'turun '.number_format(abs($weeklyPercent), 1).'% dari minggu sebelumnya';

        return "Kategori {$category}. Konsistensi {$streak} hari, kualitas {$trend}.";
    }
}
