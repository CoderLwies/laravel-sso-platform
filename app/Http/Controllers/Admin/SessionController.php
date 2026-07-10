<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SessionController extends Controller
{
    public function index()
    {
        $sessions = DB::table('sessions')
            ->whereNotNull('user_id')
            ->orderBy('last_activity', 'desc')
            ->get()
            ->map(function ($session) {
                $session->user = User::find($session->user_id);
                $session->last_activity_at = Carbon::createFromTimestamp($session->last_activity);

                return $session;
            });

        return view('admin.sessions.index', compact('sessions'));
    }

    public function destroy(string $id)
    {
        $session = DB::table('sessions')->where('id', $id)->first();
        $targetUser = $session ? User::find($session->user_id) : null;

        DB::table('sessions')->where('id', $id)->delete();

        app(AuditService::class)->sessionTerminated($targetUser?->name ?? '未知用户');

        return redirect()->route('admin.sessions.index')->with('success', '会话已强制下线');
    }
}
