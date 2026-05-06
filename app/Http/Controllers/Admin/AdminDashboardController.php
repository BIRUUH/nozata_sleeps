<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GlobalSound;
use App\Models\SleepScore;
use App\Models\SleepSession;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalUsers = User::query()->count();
        $dailyActiveUsers = SleepSession::query()
            ->whereDate('created_at', now()->toDateString())
            ->distinct('user_id')
            ->count('user_id');

        $avgGlobalDuration = (int) round((float) SleepSession::query()
            ->whereNotNull('duration_minutes')
            ->avg('duration_minutes'));

        $avgGlobalScore = (int) round((float) SleepScore::query()->avg('score'));

        $popularSounds = GlobalSound::query()
            ->orderByDesc('play_count')
            ->limit(5)
            ->get(['id', 'title', 'category', 'play_count']);

        $growthTrend = User::query()
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->whereBetween('created_at', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('day')
            ->get();

        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'dailyActiveUsers' => $dailyActiveUsers,
            'avgGlobalDuration' => $avgGlobalDuration,
            'avgGlobalScore' => $avgGlobalScore,
            'popularSounds' => $popularSounds,
            'growthTrend' => $growthTrend,
        ]);
    }
}
