<?php

namespace App\Http\Controllers\manage;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::with('role')->latest('id')->paginate(15);

        return view('manage.admin-users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();

        return view('manage.admin-users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|string|min:6',
            'role_id' => 'required|integer|exists:tblrole,id',
            'state' => 'nullable|boolean',
        ]);

        $data['pass'] = Hash::make($data['password']);
        $data['state'] = $request->boolean('state');
        $data['createdate'] = now()->format('Y/m/d');

        unset($data['password']);

        User::create($data);

        return redirect()->route('admin-users.index')->with('success', 'کاربر با موفقیت ایجاد شد.');
    }

    public function edit(User $user)
    {
        $roles = Role::all();

        return view('manage.admin-users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'username' => 'required|string|max:50|unique:users,username,' . $user->id,
            'password' => 'nullable|string|min:6',
            'role_id' => 'required|integer|exists:tblrole,id',
            'state' => 'nullable|boolean',
        ]);

        if (! empty($data['password'])) {
            $data['pass'] = Hash::make($data['password']);
        }
        unset($data['password']);

        $data['state'] = $request->boolean('state');

        $user->update($data);

        return redirect()->route('admin-users.index')->with('success', 'کاربر با موفقیت ویرایش شد.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'نمی‌توانید حساب خودتان را حذف کنید.']);
        }

        $user->delete();

        return redirect()->route('admin-users.index')->with('success', 'کاربر حذف شد.');
    }
}
