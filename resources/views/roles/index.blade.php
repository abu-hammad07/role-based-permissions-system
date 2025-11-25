<!-- resources/views/roles/index.blade.php -->
@extends('layouts.app')

@section('title', 'Roles Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Roles Management</h4>
    @permission('roles.create')
    <a href="{{ route('roles.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Create Role
    </a>
    @endpermission
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Role Name</th>
                        <th>Group</th>
                        <th>Permissions Count</th>
                        <th>Users Count</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $role)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <strong>{{ $role->name }}</strong>
                        </td>
                        <td>
                            @if($role->group)
                                <span class="badge bg-success">{{ $role->group->name }}</span>
                            @else
                                <span class="badge bg-secondary">Global</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $role->permissions_count }}</span>
                        </td>
                        <td>
                            <span class="badge bg-warning">{{ $role->users_count }}</span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                @permission('roles.edit')
                                <a href="{{ route('roles.edit', $role) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endpermission
                                
                                @permission('roles.delete')
                                <form action="{{ route('roles.destroy', $role) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this role?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endpermission
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection