<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GlobalSoundStoreRequest;
use App\Http\Requests\Admin\GlobalSoundUpdateRequest;
use App\Models\GlobalSound;
use App\Services\AdminAuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GlobalSoundController extends Controller
{
    public function __construct(
        private readonly AdminAuditService $auditService,
    ) {
    }

    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $sounds = GlobalSound::query()
            ->when($search, fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->orderByDesc('is_featured')
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.sounds.index', [
            'sounds' => $sounds,
            'search' => $search,
            'categories' => ['Nature', 'Urban', 'White Noise', 'Fantasy', 'Focus'],
        ]);
    }

    public function create(): View
    {
        return view('admin.sounds.create', [
            'categories' => ['Nature', 'Urban', 'White Noise', 'Fantasy', 'Focus'],
        ]);
    }

    public function store(GlobalSoundStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $audioPath = $request->file('audio')->store('sounds/global', 'public');
        $previewPath = $request->file('preview')?->store('sounds/previews', 'public');

        $sound = GlobalSound::create([
            'title' => $data['title'],
            'slug' => Str::slug($data['title']).'-'.Str::lower(Str::random(6)),
            'category' => $data['category'],
            'description' => $data['description'] ?? null,
            'file_path' => $audioPath,
            'preview_path' => $previewPath,
            'file_size_bytes' => $request->file('audio')->getSize(),
            'is_active' => (bool) ($data['is_active'] ?? true),
            'is_featured' => (bool) ($data['is_featured'] ?? false),
        ]);

        $this->auditService->log(
            request()->user(),
            'create_global_sound',
            GlobalSound::class,
            $sound->id
        );

        return redirect()->route('admin.sounds.index')->with('status', 'Sound global berhasil ditambahkan.');
    }

    public function edit(GlobalSound $sound): View
    {
        return view('admin.sounds.edit', [
            'sound' => $sound,
            'categories' => ['Nature', 'Urban', 'White Noise', 'Fantasy', 'Focus'],
        ]);
    }

    public function update(GlobalSoundUpdateRequest $request, GlobalSound $sound): RedirectResponse
    {
        $data = $request->validated();

        $updatePayload = [
            'title' => $data['title'],
            'category' => $data['category'],
            'description' => $data['description'] ?? null,
            'is_active' => (bool) $data['is_active'],
            'is_featured' => (bool) $data['is_featured'],
        ];

        if ($request->hasFile('audio')) {
            Storage::disk('public')->delete($sound->file_path);
            $updatePayload['file_path'] = $request->file('audio')->store('sounds/global', 'public');
            $updatePayload['file_size_bytes'] = $request->file('audio')->getSize();
        }

        if ($request->hasFile('preview')) {
            if ($sound->preview_path) {
                Storage::disk('public')->delete($sound->preview_path);
            }
            $updatePayload['preview_path'] = $request->file('preview')->store('sounds/previews', 'public');
        }

        $sound->update($updatePayload);

        $this->auditService->log(
            request()->user(),
            'update_global_sound',
            GlobalSound::class,
            $sound->id,
            $updatePayload
        );

        return redirect()->route('admin.sounds.index')->with('status', 'Sound global berhasil diperbarui.');
    }

    public function destroy(GlobalSound $sound): RedirectResponse
    {
        if ($sound->file_path) {
            Storage::disk('public')->delete($sound->file_path);
        }
        if ($sound->preview_path) {
            Storage::disk('public')->delete($sound->preview_path);
        }

        $soundId = $sound->id;
        $sound->delete();

        $this->auditService->log(
            request()->user(),
            'delete_global_sound',
            GlobalSound::class,
            $soundId
        );

        return back()->with('status', 'Sound global dihapus.');
    }

    public function stream(GlobalSound $sound)
    {
        $path = $sound->preview_path ?: $sound->file_path;
        if (! $path || ! Storage::disk('public')->exists($path)) {
            abort(404);
        }

        $sound->increment('play_count');

        $response = Storage::disk('public')->response($path, Str::slug($sound->title).'.mp3');
        $response->headers->set('Cache-Control', 'public, max-age=86400');

        return $response;
    }
}
