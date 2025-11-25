<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $permission, $groupParam = null)
    {
        $user = $request->user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        $groupId = null;
        if ($groupParam && $request->route($groupParam)) {
            $groupId = $request->route($groupParam);
        }

        if ($user->hasPermissionTo($permission, $groupId)) {
            return $next($request);
        }

        abort(403, 'Unauthorized action.');
    }
}
