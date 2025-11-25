<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;


class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:roles.view')->only('index', 'show');
        $this->middleware('permission:roles.create')->only('create', 'store');
        $this->middleware('permission:roles.edit')->only('edit', 'update');
        $this->middleware('permission:roles.delete')->only('destroy');
    }

    public function index()
    {
        $roles = Role::with('group', 'permissions')->get();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $groups = Group::all();
        $permissions = Permission::all();
        return view('roles.create', compact('groups', 'permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'group_id' => 'nullable|exists:groups,id',
            'permissions' => 'array',
        ]);

        $role = Role::create([
            'name' => $request->name,
            'group_id' => $request->group_id,
        ]);

        if ($request->has('permissions')) {
            $role->permissions()->attach($request->permissions);
        }

        return redirect()->route('roles.index')->with('success', 'Role created successfully.');
    }

    public function edit(Role $role)
    {
        $groups = Group::all();
        $permissions = Permission::all();
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        
        return view('roles.edit', compact('role', 'groups', 'permissions', 'rolePermissions'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'group_id' => 'nullable|exists:groups,id',
            'permissions' => 'array',
        ]);

        $role->update([
            'name' => $request->name,
            'group_id' => $request->group_id,
        ]);

        $role->permissions()->sync($request->permissions ?? []);

        return redirect()->route('roles.index')->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role)
    {
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Role deleted successfully.');
    }
}
