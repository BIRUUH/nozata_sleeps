<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\UserSoundPreset;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $user = request()->user();

        $presets = UserSoundPreset::query()
            ->where('user_id', $user->id)
            ->orderBy('name')
            ->get();

        return view('profile.edit', [
            'user' => $user,
            'presets' => $presets,
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $defaultPresetId = $data['default_sound_preset_id'] ?? null;
        if ($defaultPresetId) {
            $isOwnedPreset = UserSoundPreset::query()
                ->where('id', $defaultPresetId)
                ->where('user_id', $user->id)
                ->exists();

            if (! $isOwnedPreset) {
                return back()->withErrors([
                    'default_sound_preset_id' => 'Preset default tidak valid.',
                ]);
            }
        }

        $user->update($data);

        return back()->with('status', 'Profil berhasil diperbarui.');
    }
}
