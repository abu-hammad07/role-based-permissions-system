<?php
// app/Http/Controllers/Api/PermissionController.php
namespace App\Http\Controllers\Api;

use Illuminate\Routing\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:permissions.view')->only('index', 'show');
        $this->middleware('permission:permissions.create')->only('store');
        $this->middleware('permission:permissions.edit')->only('update');
        $this->middleware('permission:permissions.delete')->only('destroy');
    }

    public function index()
    {
        $permissions = Permission::withCount('roles')->get();

        return response()->json([
            'success' => true,
            'data' => $permissions
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:permissions',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $permission = Permission::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Permission created successfully',
            'data' => $permission
        ], 201);
    }

    public function show(Permission $permission)
    {
        $permission->load('roles');

        return response()->json([
            'success' => true,
            'data' => $permission
        ]);
    }

    public function update(Request $request, Permission $permission)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:permissions,name,' . $permission->id,
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $permission->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Permission updated successfully',
            'data' => $permission
        ]);
    }

    public function destroy(Permission $permission)
    {
        $permission->delete();

        return response()->json([
            'success' => true,
            'message' => 'Permission deleted successfully'
        ]);
    }
}