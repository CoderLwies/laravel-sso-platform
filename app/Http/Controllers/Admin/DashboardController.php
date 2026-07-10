<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Laravel\Passport\Client;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'clients' => Client::count(),
            'users' => User::count(),
            'today_logins' => User::whereDate('last_login_at', today())->count(),
            'active_sessions' => DB::table('sessions')->whereNotNull('user_id')->count(),
        ];

        $recentLogs = AuditLog::with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentLogs'));
    }
}
