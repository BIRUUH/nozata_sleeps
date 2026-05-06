<?php

namespace App\Providers;

use App\Models\Alarm;
use App\Models\GlobalSound;
use App\Models\SleepSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale('id');

        View::composer('layouts.app', function ($view): void {
            $user = Auth::user();

            if (! $user || $user->isAdmin()) {
                $view->with('clientAlarms', []);
                $view->with('persistentSleepSound', null);
                return;
            }

            $fallbackSoundId = GlobalSound::query()
                ->where('is_active', true)
                ->orderByDesc('is_featured')
                ->value('id');

            $fallbackSoundUrl = $fallbackSoundId
                ? route('soundscape.stream', $fallbackSoundId)
                : null;

            $alarms = Alarm::query()
                ->where('user_id', $user->id)
                ->where('is_active', true)
                ->orderBy('wake_time')
                ->get(['id', 'label', 'wake_time', 'smart_window_start', 'smart_window_end', 'max_snooze', 'alarm_sound', 'days', 'is_active'])
                ->map(function (Alarm $alarm) use ($fallbackSoundUrl): array {
                    $sound = trim((string) ($alarm->alarm_sound ?? ''));

                    return [
                        'id' => $alarm->id,
                        'label' => $alarm->label,
                        'wake_time' => substr((string) $alarm->wake_time, 0, 5),
                        'smart_window_start' => $alarm->smart_window_start ? substr((string) $alarm->smart_window_start, 0, 5) : null,
                        'smart_window_end' => $alarm->smart_window_end ? substr((string) $alarm->smart_window_end, 0, 5) : null,
                        'max_snooze' => (int) $alarm->max_snooze,
                        'days' => $alarm->days ?? [],
                        'is_active' => (bool) $alarm->is_active,
                        'sound_url' => $sound !== '' ? $sound : $fallbackSoundUrl,
                    ];
                })
                ->values()
                ->all();

            $view->with('clientAlarms', $alarms);

            $activeSession = SleepSession::query()
                ->where('user_id', $user->id)
                ->whereNull('ended_at')
                ->where('status', 'active')
                ->with('soundPreset.details.sound')
                ->latest('started_at')
                ->first();

            $layer = $activeSession?->soundPreset?->details?->sortBy('layer_order')->first();
            $sound = $layer?->sound;

            $view->with('persistentSleepSound', $sound ? [
                'src' => route('soundscape.stream', $sound),
                'volume' => max(0.0, min(1.0, ((int) ($layer->volume ?? 70)) / 100)),
                'fade_seconds' => max(1, min(8, (int) ($layer->fade_in_seconds ?? 3))),
            ] : null);
        });
    }
}
