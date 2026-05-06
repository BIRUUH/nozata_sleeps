<?php

namespace App\Services;

use App\Models\AdminLog;
use App\Models\User;
use Illuminate\Http\Request;

class AdminAuditService
{
    public function log(User $admin, string $action, ?string $targetType = null, ?int $targetId = null, ?array $payload = null): void
    {
        /** @var Request|null $request */
        $request = request();

        AdminLog::create([
            'admin_id' => $admin->id,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'payload' => $payload,
        ]);
    }
}
