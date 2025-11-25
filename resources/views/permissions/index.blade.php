<!-- resources/views/permissions/index.blade.php -->
@extends('layouts.app')

@section('title', 'Permissions Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Permissions Management</h4>
    @permission('permissions.create')
    <a href="{{ route('permissions.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Create Permission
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
                        <th>Permission Name</th>
                        <th>Roles Count</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($permissions as $permission)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <code>{{ $permission->name }}</code>
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $permission->roles_count }}</span>
                        </td>
                        <td>{{ $permission->created_at->format('M d, Y') }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                @permission('permissions.edit')
                                <a href="{{ route('permissions.edit', $permission) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endpermission
                                
                                @permission('permissions.delete')
                                <form action="{{ route('permissions.destroy', $permission) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this permission?')">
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