<!-- resources/views/dashboard.blade.php -->
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Users Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Users
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalUsers }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Groups Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Groups
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalGroups }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-layer-group fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Roles Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Total Roles
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalRoles }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-tag fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Permissions Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Total Permissions
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPermissions }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-key fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-rocket me-2"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @permission('users.create')
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('users.create') }}" class="btn btn-primary w-100">
                            <i class="fas fa-user-plus me-2"></i>Add User
                        </a>
                    </div>
                    @endpermission

                    @permission('groups.create')
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('groups.create') }}" class="btn btn-success w-100">
                            <i class="fas fa-plus-circle me-2"></i>Create Group
                        </a>
                    </div>
                    @endpermission

                    @permission('roles.create')
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('roles.create') }}" class="btn btn-info w-100">
                            <i class="fas fa-user-tag me-2"></i>Create Role
                        </a>
                    </div>
                    @endpermission

                    @permission('permissions.create')
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('permissions.create') }}" class="btn btn-warning w-100">
                            <i class="fas fa-key me-2"></i>Add Permission
                        </a>
                    </div>
                    @endpermission
                </div>
            </div>
        </div>
    </div>
</div>
@endsection