<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Staff;
use Illuminate\Http\Request;

class AdminAuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('staff')->orderBy('created_at', 'desc');

        if ($request->filled('staff_id')) $query->where('staff_id', $request->staff_id);
        if ($request->filled('action')) $query->where('action', 'like', "%{$request->action}%");
        if ($request->filled('entity_type')) $query->where('entity_type', $request->entity_type);
        if ($request->filled('date_from')) $query->whereDate('created_at', '>=', $request->date_from);
        if ($request->filled('date_to')) $query->whereDate('created_at', '<=', $request->date_to);

        $logs = $query->paginate(50);
        $staffMembers = Staff::all();

        return view('admin.audit.index', compact('logs', 'staffMembers'));
    }

    public function exportCsv()
    {
        $logs = AuditLog::with('staff')->orderBy('created_at', 'desc')->get();

        $filename = "audit_logs_" . date('Y-m-d') . ".csv";
        $handle = fopen('php://output', 'w');

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        fputcsv($handle, ['ID', 'الوقت', 'الموظف', 'العملية', 'الكيان', 'المعرف', 'التفاصيل', 'IP']);

        foreach ($logs as $log) {
            fputcsv($handle, [
                $log->id,
                $log->created_at,
                $log->staff->name ?? 'System',
                $log->action,
                $log->entity_type,
                $log->entity_id,
                json_encode($log->metadata, JSON_UNESCAPED_UNICODE),
                $log->ip_address
            ]);
        }

        fclose($handle);
        exit;
    }
}
