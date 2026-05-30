<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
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
                $session->user = \App\Models\User::find($session->user_id);
                $session->last_activity_at = \Carbon\Carbon::createFromTimestamp($session->last_activity);
                return $session;
            });

        return view('admin.sessions.index', compact('sessions'));
    }

    public function destroy(string $id)
    {
        DB::table('sessions')->where('id', $id)->delete();
        return redirect()->route('admin.sessions.index')->with('success', '会话已强制下线');
    }
}
