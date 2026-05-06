<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserReportStatusRequest;
use App\Models\UserReport;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserReportController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $search = $request->string('search')->toString();

        $reports = UserReport::query()
            ->with('user:id,username,email,is_active')
            ->when($status, fn (Builder $query) => $query->where('status', $status))
            ->when($search, function (Builder $query) use ($search): void {
                $query->where(function (Builder $subQuery) use ($search): void {
                    $subQuery->where('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('message', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.messages.index', [
            'reports' => $reports,
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function updateStatus(UserReportStatusRequest $request, UserReport $report): RedirectResponse
    {
        $report->update([
            'status' => $request->validated('status'),
        ]);

        return back()->with('status', 'Status laporan berhasil diperbarui.');
    }

    public function show(UserReport $report): View
    {
        $report->load('user:id,username,email,role,is_active');

        return view('admin.messages.show', [
            'report' => $report,
        ]);
    }

    public function destroy(UserReport $report): RedirectResponse
    {
        $report->delete();

        return back()->with('status', 'Laporan dihapus.');
    }
}
