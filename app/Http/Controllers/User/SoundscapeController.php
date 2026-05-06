<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\SoundPresetStoreRequest;
use App\Models\GlobalSound;
use App\Models\PresetDetail;
use App\Models\UserSoundPreset;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SoundscapeController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $category = $request->string('category')->toString();

        $sounds = GlobalSound::query()
            ->where('is_active', true)
            ->when($category, fn (Builder $query) => $query->where('category', $category))
            ->withCount([
                'usersWhoFavorite as is_favorited' => fn (Builder $query) => $query->where('users.id', $user->id),
            ])
            ->orderByDesc('is_featured')
            ->orderBy('title')
            ->paginate(12)
            ->withQueryString();

        $presets = UserSoundPreset::query()
            ->where('user_id', $user->id)
            ->with(['details.sound'])
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get();

        $analytics = DB::table('sleep_sessions')
            ->join('sleep_scores', 'sleep_scores.sleep_session_id', '=', 'sleep_sessions.id')
            ->selectRaw('sleep_sessions.sound_preset_id, ROUND(AVG(sleep_scores.score), 1) as avg_score, COUNT(*) as sample_count')
            ->where('sleep_sessions.user_id', $user->id)
            ->whereNotNull('sleep_sessions.sound_preset_id')
            ->groupBy('sleep_sessions.sound_preset_id')
            ->get()
            ->keyBy('sound_preset_id');

        return view('user.soundscape.index', [
            'sounds' => $sounds,
            'presets' => $presets,
            'analytics' => $analytics,
            'category' => $category,
            'categories' => ['Nature', 'Urban', 'White Noise', 'Fantasy', 'Focus'],
        ]);
    }

    public function toggleFavorite(GlobalSound $sound): RedirectResponse
    {
        $user = request()->user();
        $user->favoriteSounds()->toggle($sound->id);

        return back()->with('status', 'Favorit diperbarui.');
    }

    public function storePreset(SoundPresetStoreRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $isDefault = (bool) ($data['is_default'] ?? false);

        DB::transaction(function () use ($user, $data, $isDefault): void {
            if ($isDefault) {
                UserSoundPreset::query()
                    ->where('user_id', $user->id)
                    ->update(['is_default' => false]);
            }

            $preset = UserSoundPreset::create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'is_default' => $isDefault,
            ]);

            foreach ($data['layers'] as $index => $layer) {
                PresetDetail::create([
                    'user_sound_preset_id' => $preset->id,
                    'global_sound_id' => $layer['global_sound_id'],
                    'layer_order' => $index + 1,
                    'volume' => $layer['volume'],
                    'fade_in_seconds' => $layer['fade_in_seconds'] ?? 3,
                    'fade_out_seconds' => $layer['fade_out_seconds'] ?? 3,
                ]);
            }

            if ($isDefault) {
                $user->update(['default_sound_preset_id' => $preset->id]);
            }
        });

        return back()->with('status', 'Preset personal berhasil dibuat.');
    }

    public function updatePreset(SoundPresetStoreRequest $request, UserSoundPreset $preset): RedirectResponse
    {
        $user = $request->user();
        abort_if($preset->user_id !== $user->id, 403);

        $data = $request->validated();
        $isDefault = (bool) ($data['is_default'] ?? false);

        DB::transaction(function () use ($user, $preset, $data, $isDefault): void {
            if ($isDefault) {
                UserSoundPreset::query()
                    ->where('user_id', $user->id)
                    ->update(['is_default' => false]);
            }

            $preset->update([
                'name' => $data['name'],
                'is_default' => $isDefault,
            ]);

            $preset->details()->delete();

            foreach ($data['layers'] as $index => $layer) {
                PresetDetail::create([
                    'user_sound_preset_id' => $preset->id,
                    'global_sound_id' => $layer['global_sound_id'],
                    'layer_order' => $index + 1,
                    'volume' => $layer['volume'],
                    'fade_in_seconds' => $layer['fade_in_seconds'] ?? 3,
                    'fade_out_seconds' => $layer['fade_out_seconds'] ?? 3,
                ]);
            }

            if ($isDefault) {
                $user->update(['default_sound_preset_id' => $preset->id]);
            } elseif ($user->default_sound_preset_id === $preset->id) {
                $user->update(['default_sound_preset_id' => null]);
            }
        });

        return back()->with('status', 'Preset personal berhasil diperbarui.');
    }

    public function deletePreset(UserSoundPreset $preset): RedirectResponse
    {
        $user = request()->user();
        abort_if($preset->user_id !== $user->id, 403);

        DB::transaction(function () use ($user, $preset): void {
            $wasDefault = $user->default_sound_preset_id === $preset->id;
            $preset->delete();

            if ($wasDefault) {
                $user->update(['default_sound_preset_id' => null]);
            }
        });

        return back()->with('status', 'Preset dihapus.');
    }

    public function setDefaultPreset(UserSoundPreset $preset): RedirectResponse
    {
        $user = request()->user();
        abort_if($preset->user_id !== $user->id, 403);

        DB::transaction(function () use ($user, $preset): void {
            UserSoundPreset::query()
                ->where('user_id', $user->id)
                ->update(['is_default' => false]);

            $preset->update(['is_default' => true]);
            $user->update(['default_sound_preset_id' => $preset->id]);
        });

        return back()->with('status', 'Preset default diperbarui.');
    }

    public function stream(GlobalSound $sound)
    {
        if (! $sound->is_active) {
            abort(404);
        }

        $path = $sound->preview_path ?: $sound->file_path;
        if (! Storage::disk('public')->exists($path)) {
            abort(404);
        }

        $sound->increment('play_count');

        $response = Storage::disk('public')->response($path, Str::slug($sound->title).'.mp3');
        $response->headers->set('Cache-Control', 'public, max-age=86400');

        return $response;
    }
}
