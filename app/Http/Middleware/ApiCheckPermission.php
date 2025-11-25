<?php
// app/Http/Middleware/ApiCheckPermission.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiCheckPermission
{
    public function handle(Request $request, Closure $next, $permission, $groupParam = null)
    {
        $user = $request->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }

        $groupId = null;
        if ($groupParam && $request->route($groupParam)) {
            $groupId = $request->route($groupParam);
        }

        if ($user->hasPermissionTo($permission, $groupId)) {
            return $next($request);
        }

        return response()->json([
            'success' => false,
            'message' => 'Unauthorized access'
        ], 403);
    }
}