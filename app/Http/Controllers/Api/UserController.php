<?php
// app/Http/Controllers/Api/UserController.php
namespace App\Http\Controllers\Api;

use Illuminate\Routing\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:users.view')->only('index', 'show');
        $this->middleware('permission:users.create')->only('store');
        $this->middleware('permission:users.edit')->only('update');
        $this->middleware('permission:users.delete')->only('destroy');
    }

    public function index(Request $request)
    {
        $users = User::with(['roles', 'groups'])->get();

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'roles' => 'array',
            'roles.*' => 'exists:roles,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        if ($request->has('roles')) {
            foreach ($request->roles as $roleData) {
                $role = Role::find($roleData['role_id']);
                $groupId = $roleData['group_id'] ?? null;
                $user->assignRole($role, $groupId);
            }
        }

        $user->load(['roles', 'groups']);

        return response()->json([
            'success' => true,
            'message' => 'User created successfully',
            'data' => $user
        ], 201);
    }

    public function show(User $user)
    {
        $user->load(['roles', 'groups', 'roles.permissions']);

        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'roles' => 'array',
            'roles.*' => 'exists:roles,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Sync roles
        $user->roles()->detach();
        if ($request->has('roles')) {
            foreach ($request->roles as $roleData) {
                $role = Role::find($roleData['role_id']);
                $groupId = $roleData['group_id'] ?? null;
                $user->assignRole($role, $groupId);
            }
        }

        $user->load(['roles', 'groups']);

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully',
            'data' => $user
        ]);
    }

    public function destroy(User $user)
    {
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);
    }

    public function assignRole(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'role_id' => 'required|exists:roles,id',
            'group_id' => 'nullable|exists:groups,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $role = Role::find($request->role_id);
        $user->assignRole($role, $request->group_id);

        $user->load(['roles', 'groups']);

        return response()->json([
            'success' => true,
            'message' => 'Role assigned successfully',
            'data' => $user
        ]);
    }

    public function removeRole(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'role_id' => 'required|exists:roles,id',
            'group_id' => 'nullable|exists:groups,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $role = Role::find($request->role_id);
        $user->removeRole($role, $request->group_id);

        $user->load(['roles', 'groups']);

        return response()->json([
            'success' => true,
            'message' => 'Role removed successfully',
            'data' => $user
        ]);
    }

    public function getUserPermissions(User $user, Request $request)
    {
        $groupId = $request->query('group_id');
        $permissions = $user->getAllPermissions($groupId);

        return response()->json([
            'success' => true,
            'data' => [
                'permissions' => $permissions,
                'group_id' => $groupId
            ]
        ]);
    }
}