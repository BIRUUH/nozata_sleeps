<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserReportStoreRequest;
use App\Models\User;
use App\Models\UserReport;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $user = request()->user();

        $reports = UserReport::query()
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('user.reports.index', [
            'reports' => $reports,
            'reportUser' => $user,
        ]);
    }

    public function store(UserReportStoreRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        UserReport::create([
            'user_id' => $user->id,
            'username' => $data['username'],
            'email' => $data['email'],
            'message' => $data['message'],
            'status' => 'pending',
            'source' => 'in_app',
        ]);

        return back()->with('status', 'Laporan berhasil dikirim ke admin.');
    }

    public function storeFromLogin(UserReportStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $matchedUser = User::query()
            ->where(function (Builder $query) use ($data): void {
                $query->where('username', $data['username'])
                    ->orWhere('email', $data['email']);
            })
            ->first();

        UserReport::create([
            'user_id' => $matchedUser?->id,
            'username' => $data['username'],
            'email' => $data['email'],
            'message' => $data['message'],
            'status' => 'pending',
            'source' => 'inactive_login',
        ]);

        return redirect()->route('login')
            ->with('status', 'Laporan terkirim. Admin akan meninjau akun Anda.');
    }
}
