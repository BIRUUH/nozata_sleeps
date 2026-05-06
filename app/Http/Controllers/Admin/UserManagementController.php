<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SleepScore;
use App\Models\SleepSession;
use App\Models\User;
use App\Services\AdminAuditService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function __construct(
        private readonly AdminAuditService $auditService,
    ) {
    }

    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();
        $role = $request->string('role')->toString();

        $users = User::query()
            ->when($search, function (Builder $query) use ($search): void {
                $query->where(function (Builder $subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', fn (Builder $query) => $query->where('is_active', $status === 'active'))
            ->when($role, fn (Builder $query) => $query->where('role', $role))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
            'status' => $status,
            'role' => $role,
        ]);
    }

    public function show(User $user): View
    {
        $sessionCount = SleepSession::query()->where('user_id', $user->id)->count();
        $avgDuration = (int) round((float) SleepSession::query()
            ->where('user_id', $user->id)
            ->whereNotNull('duration_minutes')
            ->avg('duration_minutes'));
        $avgScore = (int) round((float) SleepScore::query()
            ->where('user_id', $user->id)
            ->avg('score'));

        return view('admin.users.show', [
            'managedUser' => $user,
            'sessionCount' => $sessionCount,
            'avgDuration' => $avgDuration,
            'avgScore' => $avgScore,
        ]);
    }

    public function toggleActive(User $user): RedirectResponse
    {
        if ($user->id === request()->user()->id) {
            return back()->withErrors(['status' => 'Admin tidak bisa menonaktifkan dirinya sendiri.']);
        }

        $user->update(['is_active' => ! $user->is_active]);

        $this->auditService->log(
            request()->user(),
            'toggle_user_active',
            User::class,
            $user->id,
            ['is_active' => $user->is_active]
        );

        return back()->with('status', 'Status akun berhasil diperbarui.');
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'role' => ['required', 'in:user,admin'],
        ]);

        if ($user->id === request()->user()->id && $request->string('role')->toString() !== 'admin') {
            return back()->withErrors(['role' => 'Admin tidak bisa menurunkan role akun sendiri.']);
        }

        $user->update([
            'role' => $request->string('role')->toString(),
        ]);

        $this->auditService->log(
            request()->user(),
            'change_user_role',
            User::class,
            $user->id,
            ['role' => $user->role]
        );

        return back()->with('status', 'Role berhasil diperbarui.');
    }

    public function resetPassword(User $user): RedirectResponse
    {
        $temporaryPassword = 'Nz-'.Str::random(10).'!9';
        $user->update(['password' => $temporaryPassword]);

        $this->auditService->log(
            request()->user(),
            'reset_user_password',
            User::class,
            $user->id
        );

        return back()->with('status', "Password sementara: {$temporaryPassword}");
    }
}
