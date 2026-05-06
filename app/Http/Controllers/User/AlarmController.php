<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\AlarmRequest;
use App\Models\Alarm;
use App\Models\GlobalSound;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AlarmController extends Controller
{
    public function index(): View
    {
        $user = request()->user();

        $alarms = Alarm::query()
            ->where('user_id', $user->id)
            ->orderBy('wake_time')
            ->get();

        $availableSounds = GlobalSound::query()
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderBy('title')
            ->get(['id', 'title', 'category'])
            ->map(fn (GlobalSound $sound): array => [
                'id' => $sound->id,
                'title' => $sound->title,
                'category' => $sound->category,
                'stream_url' => route('soundscape.stream', $sound),
            ]);

        return view('user.alarms.index', [
            'alarms' => $alarms,
            'availableSounds' => $availableSounds,
        ]);
    }

    public function store(AlarmRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['is_active'] = (bool) ($data['is_active'] ?? true);

        Alarm::create($data);

        return back()->with('status', 'Alarm berhasil ditambahkan.');
    }

    public function update(AlarmRequest $request, Alarm $alarm): RedirectResponse
    {
        abort_if($alarm->user_id !== $request->user()->id, 403);

        $data = $request->validated();
        $data['is_active'] = (bool) ($data['is_active'] ?? false);
        $alarm->update($data);

        return back()->with('status', 'Alarm berhasil diperbarui.');
    }

    public function destroy(Alarm $alarm): RedirectResponse
    {
        abort_if($alarm->user_id !== request()->user()->id, 403);
        $alarm->delete();

        return back()->with('status', 'Alarm dihapus.');
    }
}
