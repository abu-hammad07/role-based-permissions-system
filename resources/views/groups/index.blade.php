<!-- resources/views/groups/index.blade.php -->
@extends('layouts.app')

@section('title', 'Groups Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Groups Management</h4>
    @permission('groups.create')
    <a href="{{ route('groups.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Create Group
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
                        <th>Name</th>
                        <th>Description</th>
                        <th>Roles Count</th>
                        <th>Users Count</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($groups as $group)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <strong>{{ $group->name }}</strong>
                        </td>
                        <td>{{ $group->description ?? 'N/A' }}</td>
                        <td>
                            <span class="badge bg-info">{{ $group->roles_count }}</span>
                        </td>
                        <td>
                            <span class="badge bg-success">{{ $group->users_count }}</span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                @permission('groups.edit')
                                <a href="{{ route('groups.edit', $group) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endpermission
                                
                                @permission('groups.delete')
                                <form action="{{ route('groups.destroy', $group) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this group?')">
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