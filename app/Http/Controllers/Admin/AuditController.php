<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->buildQuery($request);

        $logs = $query->orderBy('created_at', 'desc')->paginate(30)->appends($request->query());

        $actions = AuditLog::distinct()->pluck('action')->sort()->values();
        $users = User::orderBy('name')->get(['id', 'name']);

        return view('admin.audit.index', compact('logs', 'actions', 'users'));
    }

    public function export(Request $request)
    {
        $logs = $this->buildQuery($request)
            ->orderBy('created_at', 'desc')
            ->get();

        $csv = "时间,用户,操作,描述,IP,User Agent\n";
        foreach ($logs as $log) {
            $csv .= sprintf(
                "%s,%s,%s,%s,%s,%s\n",
                $log->created_at->format('Y-m-d H:i:s'),
                $this->sanitizeCsvField($log->user?->name ?? '系统'),
                $log->action,
                '"'.$this->sanitizeCsvField($log->description).'"',
                $log->ip_address,
                '"'.$this->sanitizeCsvField($log->user_agent).'"'
            );
        }

        return response($csv)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="audit_log_'.now()->format('Ymd_His').'.csv"');
    }

    private function buildQuery(Request $request): Builder
    {
        $query = AuditLog::with('user');

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    private function sanitizeCsvField(string $value): string
    {
        if (preg_match('/^[=+\-@\t\r]/', $value)) {
            $value = "\t".$value;
        }

        return str_replace('"', '""', $value);
    }
}
