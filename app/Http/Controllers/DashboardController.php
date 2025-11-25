<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'totalUsers' => User::count(),
            'totalGroups' => Group::count(),
            'totalRoles' => Role::count(),
            'totalPermissions' => Permission::count(),
        ];

        return view('dashboard', $stats);
    }
}
