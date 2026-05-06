<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SleepScore;
use App\Models\SleepSession;
use App\Models\UserBadge;
use App\Services\SleepScoreService;
use Illuminate\View\View;

class HabitCoachController extends Controller
{
    public function __construct(
        private readonly SleepScoreService $sleepScoreService,
    ) {
    }

    public function __invoke(): View
    {
        $user = request()->user();

        $weeklyDuration = (int) round((float) SleepSession::query()
            ->where('user_id', $user->id)
            ->whereBetween('ended_at', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->avg('duration_minutes'));

        $weeklyScore = (int) round((float) SleepScore::query()
            ->where('user_id', $user->id)
            ->whereBetween('created_at', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->avg('score'));

        $streak = $this->sleepScoreService->consistencyStreak($user);
        $badges = UserBadge::query()
            ->where('user_id', $user->id)
            ->latest('earned_at')
            ->get();

        return view('user.coach.index', [
            'weeklyDuration' => $weeklyDuration,
            'weeklyScore' => $weeklyScore,
            'streak' => $streak,
            'badges' => $badges,
        ]);
    }
}
