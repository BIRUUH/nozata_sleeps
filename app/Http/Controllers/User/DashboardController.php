<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SleepScore;
use App\Models\SleepSession;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = request()->user();

        $latestSession = SleepSession::query()
            ->where('user_id', $user->id)
            ->whereNotNull('ended_at')
            ->with('score')
            ->latest('ended_at')
            ->first();

        $activeSession = SleepSession::query()
            ->where('user_id', $user->id)
            ->whereNull('ended_at')
            ->where('status', 'active')
            ->with('soundPreset.details.sound')
            ->latest('started_at')
            ->first();

        $scoresByDay = SleepScore::query()
            ->selectRaw('DATE(sleep_sessions.ended_at) as score_day, ROUND(AVG(sleep_scores.score), 0) as score_avg')
            ->join('sleep_sessions', 'sleep_sessions.id', '=', 'sleep_scores.sleep_session_id')
            ->where('sleep_scores.user_id', $user->id)
            ->whereBetween('sleep_sessions.ended_at', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->groupBy(DB::raw('DATE(sleep_sessions.ended_at)'))
            ->pluck('score_avg', 'score_day');

        $trend = collect(range(6, 0))->map(function (int $offset) use ($scoresByDay): array {
            $date = Carbon::today()->subDays($offset);
            $key = $date->toDateString();

            return [
                'date' => $key,
                'label' => $date->translatedFormat('D'),
                'score' => (int) ($scoresByDay[$key] ?? 0),
                'is_today' => $offset === 0,
            ];
        })->values();

        return view('user.dashboard', [
            'user' => $user,
            'activeSession' => $activeSession,
            'latestSession' => $latestSession,
            'latestScore' => $latestSession?->score?->score ?? 0,
            'latestCategory' => $latestSession?->score?->category ?? 'Critical',
            'dailyInsight' => $latestSession?->score?->insight ?? 'Mulai sesi tidur malam ini untuk mendapatkan insight personal.',
            'trend' => $trend,
        ]);
    }
}
