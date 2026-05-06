<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminLog;
use App\Services\AdminAuditService;
use App\Services\BackupRestoreService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use RuntimeException;

class SystemController extends Controller
{
    public function __construct(
        private readonly BackupRestoreService $backupRestoreService,
        private readonly AdminAuditService $auditService,
    ) {
    }

    public function index(): View
    {
        $logs = AdminLog::query()
            ->with('admin:id,name,username')
            ->latest()
            ->paginate(20);

        $backupDir = storage_path('app/backups');
        $backups = File::exists($backupDir)
            ? collect(File::files($backupDir))
                ->sortByDesc(fn ($file) => $file->getMTime())
                ->map(fn ($file) => $file->getFilename())
                ->values()
            : collect();

        return view('admin.system.index', [
            'logs' => $logs,
            'backups' => $backups,
        ]);
    }

    public function backup(): RedirectResponse
    {
        try {
            $filename = $this->backupRestoreService->createDatabaseBackup();
        } catch (RuntimeException $exception) {
            return back()->withErrors(['backup' => $exception->getMessage()]);
        }

        $this->auditService->log(
            request()->user(),
            'create_backup',
            null,
            null,
            ['file' => $filename]
        );

        return back()->with('status', "Backup berhasil dibuat: {$filename}");
    }

    public function restore(Request $request): RedirectResponse
    {
        $request->validate([
            'filename' => ['required', 'string', 'max:255'],
        ]);

        $filename = $request->string('filename')->toString();

        try {
            $this->backupRestoreService->restoreDatabaseBackup($filename);
        } catch (RuntimeException $exception) {
            return back()->withErrors(['restore' => $exception->getMessage()]);
        }

        $this->auditService->log(
            request()->user(),
            'restore_backup',
            null,
            null,
            ['file' => $filename]
        );

        return back()->with('status', "Restore berhasil dari file: {$filename}");
    }
}
