<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserInfoController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'sub' => (string) $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'updated_at' => $user->updated_at->toIso8601String(),
        ]);
    }
}
