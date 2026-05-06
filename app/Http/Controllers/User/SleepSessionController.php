<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\SleepSessionManualRequest;
use App\Http\Requests\SleepSessionStartRequest;
use App\Http\Requests\SleepSessionStopRequest;
use App\Models\AppNotification;
use App\Models\SleepSession;
use App\Models\UserSoundPreset;
use App\Services\BadgeService;
use App\Services\SleepDebtService;
use App\Services\SleepScoreService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SleepSessionController extends Controller
{
    public function __construct(
        private readonly SleepDebtService $sleepDebtService,
        private readonly SleepScoreService $sleepScoreService,
        private readonly BadgeService $badgeService,
    ) {
    }

    public function index(): View
    {
        $user = request()->user();

        $activeSession = SleepSession::query()
            ->where('user_id', $user->id)
            ->whereNull('ended_at')
            ->where('status', 'active')
            ->with('soundPreset.details.sound')
            ->latest('started_at')
            ->first();

        $sessions = SleepSession::query()
            ->where('user_id', $user->id)
            ->whereNotNull('ended_at')
            ->with('score')
            ->latest('ended_at')
            ->paginate(10);

        $presets = UserSoundPreset::query()
            ->where('user_id', $user->id)
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get();

        return view('user.sleep-sessions.index', [
            'activeSession' => $activeSession,
            'sessions' => $sessions,
            'presets' => $presets,
        ]);
    }

    public function start(SleepSessionStartRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $activeSessionExists = SleepSession::query()
            ->where('user_id', $user->id)
            ->whereNull('ended_at')
            ->where('status', 'active')
            ->exists();

        if ($activeSessionExists) {
            return back()->withErrors([
                'sleep' => 'Masih ada sesi tidur aktif.',
            ]);
        }

        $presetId = $data['sound_preset_id'] ?? ($user->auto_start_default_sound ? $user->default_sound_preset_id : null);
        if ($presetId) {
            $ownsPreset = UserSoundPreset::query()
                ->where('id', $presetId)
                ->where('user_id', $user->id)
                ->exists();

            if (! $ownsPreset) {
                return back()->withErrors(['sound_preset_id' => 'Preset tidak valid.']);
            }
        }

        SleepSession::create([
            'user_id' => $user->id,
            'started_at' => now(),
            'target_minutes' => $user->daily_sleep_target_minutes,
            'status' => 'active',
            'source' => 'manual',
            'mood_before' => $data['mood_before'] ?? null,
            'notes' => $data['notes'] ?? null,
            'sound_preset_id' => $presetId,
        ]);

        return redirect()->route('sleep-sessions.index')
            ->with('status', 'Sesi tidur dimulai. Selamat malam.')
            ->with('start_sleep_fx', true);
    }

    public function stopActive(SleepSessionStopRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $session = SleepSession::query()
            ->where('user_id', $user->id)
            ->whereNull('ended_at')
            ->where('status', 'active')
            ->latest('started_at')
            ->first();

        if (! $session) {
            return back()->withErrors(['sleep' => 'Tidak ada sesi aktif.']);
        }

        DB::transaction(function () use ($session, $user, $data): void {
            $endedAt = now();
            $duration = max(1, $session->started_at->diffInMinutes($endedAt));
            $target = $user->daily_sleep_target_minutes;
            $targetDelta = $duration - $target;

            $session->update([
                'ended_at' => $endedAt,
                'duration_minutes' => $duration,
                'target_minutes' => $target,
                'target_delta_minutes' => $targetDelta,
                'disturbance_count' => (int) ($data['disturbance_count'] ?? 0),
                'mood_after' => $data['mood_after'] ?? null,
                'subjective_rating' => $data['subjective_rating'] ?? null,
                'notes' => $data['notes'] ?? $session->notes,
                'status' => 'completed',
            ]);

            $debt = $this->sleepDebtService->calculateForUser($user);
            $session->update([
                'sleep_debt_minutes' => $debt,
            ]);

            $score = $this->sleepScoreService->calculateAndPersist($session->fresh());
            $streak = $this->sleepScoreService->consistencyStreak($user);
            $this->badgeService->syncStreakBadges($user, $streak);

            if ($user->notification_enabled) {
                AppNotification::create([
                    'user_id' => $user->id,
                    'type' => 'daily_insight',
                    'title' => 'Morning Insight',
                    'message' => $score->insight ?? 'Sesi tidur selesai, cek dashboard untuk detail.',
                    'scheduled_at' => now(),
                    'sent_at' => now(),
                ]);
            }
        });

        return redirect()->route('dashboard')
            ->with('status', 'Sesi tidur selesai. Insight terbaru sudah tersedia.');
    }

    public function storeManual(SleepSessionManualRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $presetId = $data['sound_preset_id'] ?? null;
        if ($presetId) {
            $ownsPreset = UserSoundPreset::query()
                ->where('id', $presetId)
                ->where('user_id', $user->id)
                ->exists();

            if (! $ownsPreset) {
                return back()->withErrors(['sound_preset_id' => 'Preset tidak valid.']);
            }
        }

        DB::transaction(function () use ($user, $data, $presetId): void {
            $startedAt = Carbon::parse($data['started_at']);
            $endedAt = Carbon::parse($data['ended_at']);
            $duration = max(1, $startedAt->diffInMinutes($endedAt));
            $target = $user->daily_sleep_target_minutes;

            $session = SleepSession::create([
                'user_id' => $user->id,
                'started_at' => $startedAt,
                'ended_at' => $endedAt,
                'duration_minutes' => $duration,
                'target_minutes' => $target,
                'target_delta_minutes' => $duration - $target,
                'disturbance_count' => (int) ($data['disturbance_count'] ?? 0),
                'mood_before' => $data['mood_before'] ?? null,
                'mood_after' => $data['mood_after'] ?? null,
                'subjective_rating' => $data['subjective_rating'] ?? null,
                'notes' => $data['notes'] ?? null,
                'source' => 'manual_input',
                'status' => 'completed',
                'sound_preset_id' => $presetId,
            ]);

            $session->update([
                'sleep_debt_minutes' => $this->sleepDebtService->calculateForUser($user),
            ]);

            $score = $this->sleepScoreService->calculateAndPersist($session->fresh());
            $streak = $this->sleepScoreService->consistencyStreak($user);
            $this->badgeService->syncStreakBadges($user, $streak);

            if ($user->notification_enabled) {
                AppNotification::create([
                    'user_id' => $user->id,
                    'type' => 'daily_insight',
                    'title' => 'Morning Insight',
                    'message' => $score->insight ?? 'Sesi tidur manual sudah dianalisis.',
                    'scheduled_at' => now(),
                    'sent_at' => now(),
                ]);
            }
        });

        return redirect()->route('sleep-sessions.index')
            ->with('status', 'Sesi tidur manual berhasil disimpan.');
    }
}
