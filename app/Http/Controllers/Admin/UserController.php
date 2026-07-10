<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\StrongPassword;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', 'string', 'min:8', new StrongPassword],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        app(AuditService::class)->userCreated($user);

        return redirect()->route('admin.users.show', $user)
            ->with('success', '用户创建成功，请分配角色');
    }

    public function show(User $user)
    {
        $roles = Role::orderBy('name')->get();
        $userRoles = $user->roles->pluck('id')->toArray();

        return view('admin.users.show', compact('user', 'roles', 'userRoles'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
        ]);

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        app(AuditService::class)->userUpdated($user);

        return redirect()->route('admin.users.show', $user)
            ->with('success', '用户信息已更新');
    }

    public function updatePassword(Request $request, User $user)
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed', new StrongPassword],
        ]);

        $user->update(['password' => Hash::make($data['password'])]);

        app(AuditService::class)->passwordReset($user);

        return redirect()->route('admin.users.show', $user)
            ->with('success', '密码已重置');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['name' => '不能删除自己的账号']);
        }

        $name = $user->name;
        $email = $user->email;
        $user->delete();

        app(AuditService::class)->userDeleted($name, $email);

        return redirect()->route('admin.users.index')
            ->with('success', '用户已删除');
    }

    public function assignRoles(Request $request, User $user)
    {
        $data = $request->validate([
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,id',
        ]);

        $oldRoles = $user->roles->pluck('name')->toArray();
        $roles = Role::whereIn('id', $data['roles'] ?? [])->get();
        $user->syncRoles($roles);

        app(AuditService::class)->roleChange($user->id, $oldRoles, $roles->pluck('name')->toArray());

        return redirect()->route('admin.users.show', $user)->with('success', '角色分配成功');
    }

    public function batchDestroy(Request $request)
    {
        $data = $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        $currentUserId = auth()->id();
        $deletedCount = 0;

        foreach ($data['user_ids'] as $userId) {
            if ($userId == $currentUserId) {
                continue; // 不能删除自己
            }

            $user = User::find($userId);
            if ($user) {
                app(AuditService::class)->userDeleted($user->name, $user->email);
                $user->delete();
                $deletedCount++;
            }
        }

        return back()->with('success', "已删除 {$deletedCount} 个用户");
    }

    public function export()
    {
        $users = User::with('roles')->orderBy('created_at', 'desc')->get();

        $csv = "ID,姓名,邮箱,角色,最后登录,注册时间\n";
        foreach ($users as $user) {
            $csv .= sprintf(
                "%d,%s,%s,%s,%s,%s\n",
                $user->id,
                $this->sanitizeCsvField($user->name),
                $this->sanitizeCsvField($user->email),
                '"'.$this->sanitizeCsvField($user->roles->pluck('name')->implode(', ')).'"',
                $user->last_login_at?->format('Y-m-d H:i') ?? '从未登录',
                $user->created_at->format('Y-m-d H:i')
            );
        }

        return response($csv)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="users_'.now()->format('Ymd_His').'.csv"');
    }

    private function sanitizeCsvField(string $value): string
    {
        // 防止 CSV 注入：对以特殊字符开头的值添加制表符前缀
        if (preg_match('/^[=+\-@\t\r]/', $value)) {
            $value = "\t".$value;
        }

        return str_replace('"', '""', $value);
    }
}
