<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Routing\Controller;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:users.view')->only('index', 'show');
        $this->middleware('permission:users.create')->only('create', 'store');
        $this->middleware('permission:users.edit')->only('edit', 'update');
        $this->middleware('permission:users.delete')->only('destroy');
    }

    public function index()
    {
        $users = User::with(['roles', 'groups'])->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::with('group')->get();
        $groups = Group::all();
        return view('users.create', compact('roles', 'groups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'roles' => 'array',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        if ($request->has('roles')) {
            foreach ($request->roles as $roleId) {
                $role = Role::find($roleId);
                $groupId = $request->input("group_{$roleId}");
                $user->assignRole($role, $groupId);
            }
        }

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $roles = Role::with('group')->get();
        $groups = Group::all();
        $userRoles = $user->roles->load('group');

        return view('users.edit', compact('user', 'roles', 'groups', 'userRoles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        // Sync roles
        $user->roles()->detach();
        if ($request->has('roles')) {
            foreach ($request->roles as $roleId) {
                $role = Role::find($roleId);
                $groupId = $request->input("group_{$roleId}");
                $user->assignRole($role, $groupId);
            }
        }

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
