<?php
// app/Http/Controllers/Api/GroupController.php
namespace App\Http\Controllers\Api;

use Illuminate\Routing\Controller;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class GroupController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:groups.view')->only('index', 'show');
        $this->middleware('permission:groups.create')->only('store');
        $this->middleware('permission:groups.edit')->only('update');
        $this->middleware('permission:groups.delete')->only('destroy');
    }

    public function index()
    {
        $groups = Group::withCount(['roles', 'users'])->get();

        return response()->json([
            'success' => true,
            'data' => $groups
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:groups',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $group = Group::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Group created successfully',
            'data' => $group
        ], 201);
    }

    public function show(Group $group)
    {
        $group->load(['roles', 'users', 'roles.permissions']);

        return response()->json([
            'success' => true,
            'data' => $group
        ]);
    }

    public function update(Request $request, Group $group)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:groups,name,' . $group->id,
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $group->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Group updated successfully',
            'data' => $group
        ]);
    }

    public function destroy(Group $group)
    {
        $group->delete();

        return response()->json([
            'success' => true,
            'message' => 'Group deleted successfully'
        ]);
    }
}