<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditService
{
    public static function log($staffId, $action, $entityType, $entityId, $metadata = [])
    {
        return AuditLog::create([
            'staff_id' => $staffId ?? Auth::id(),
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'metadata' => $metadata,
            'ip_address' => request()->ip(),
        ]);
    }
}
