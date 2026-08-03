<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Project;
use App\Models\User;

class AuditLogService
{
    public function record(
        ?Project $project,
        ?User $user,
        string $event,
        ?string $stage = null,
        ?string $remarks = null,
        ?string $ipAddress = null,
        array $payload = []
    ): AuditLog {
        return AuditLog::create([
            'project_id' => $project?->id,
            'user_id' => $user?->id,
            'event' => $event,
            'stage' => $stage,
            'remarks' => $remarks,
            'ip_address' => $ipAddress,
            'payload' => $payload ?: null,
        ]);
    }
}
