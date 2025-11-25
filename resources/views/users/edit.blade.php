<!-- resources/views/users/edit.blade.php -->
@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title">Edit User: {{ $user->name }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                            name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                            name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                            id="password" name="password" placeholder="Leave blank to keep current password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Leave password fields blank if you don't want to change it.</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="password_confirmation"
                            name="password_confirmation">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Assign Roles</label>
                <div class="row">
                    @foreach($roles as $role)
                        @php
                            $userHasRole = $userRoles->contains('id', $role->id);
                            $userRoleGroup = $userHasRole ? $user->roles->where('id', $role->id)->first()->pivot->group_id : null;
                        @endphp
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input role-checkbox" type="checkbox" name="roles[]"
                                    value="{{ $role->id }}" id="role_{{ $role->id }}" {{ $userHasRole ? 'checked' : '' }}>
                                <label class="form-check-label" for="role_{{ $role->id }}">
                                    <strong>{{ $role->name }}</strong>
                                    @if($role->group)
                                        <span class="text-muted">(Group: {{ $role->group->name }})</span>
                                    @else
                                        <span class="text-muted">(Global Role)</span>
                                    @endif
                                </label>
                            </div>

                            @if($role->group_id)
                                <div class="mt-2 group-select" style="display: none;">
                                    <label class="form-label small">Group for {{ $role->name }}:</label>
                                    <select class="form-select form-select-sm" name="group_{{ $role->id }}">
                                        <option value="">Select Group</option>
                                        @foreach($groups as $group)
                                            <option value="{{ $group->id }}" {{ $userRoleGroup == $group->id ? 'selected' : '' }}>
                                                {{ $group->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Current Roles Summary -->
            <div class="mb-4">
                <label class="form-label">Current Roles & Groups</label>
                <div class="border rounded p-3 bg-light">
                    @if($userRoles->count() > 0)
                        @foreach($userRoles as $role)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <span class="badge bg-primary me-2">{{ $role->name }}</span>
                                    @if($role->pivot->group_id)
                                        <span class="badge bg-success">Group: {{ $role->group->name }}</span>
                                    @else
                                        <span class="badge bg-secondary">Global</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted mb-0">No roles assigned yet.</p>
                    @endif
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
                <div>
                    <button type="submit" class="btn btn-primary">Update User</button>
                    @permission('users.delete')
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                        Delete User
                    </button>
                    @endpermission
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
@permission('users.delete')
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete user <strong>{{ $user->name }}</strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete User</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endpermission

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const roleCheckboxes = document.querySelectorAll('.role-checkbox');

            roleCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function () {
                    const roleId = this.value;
                    const groupSelect = this.closest('.col-md-6').querySelector('.group-select');

                    if (groupSelect) {
                        if (this.checked) {
                            groupSelect.style.display = 'block';
                        } else {
                            groupSelect.style.display = 'none';
                            // Reset the select value when unchecked
                            groupSelect.querySelector('select').value = '';
                        }
                    }
                });

                // Trigger change event on page load for pre-checked boxes
                if (checkbox.checked) {
                    checkbox.dispatchEvent(new Event('change'));
                }
            });

            // Form validation
            const form = document.querySelector('form');
            form.addEventListener('submit', function (e) {
                const password = document.getElementById('password').value;
                const passwordConfirmation = document.getElementById('password_confirmation').value;

                if (password && password !== passwordConfirmation) {
                    e.preventDefault();
                    alert('Password and confirmation do not match.');
                    return false;
                }
            });
        });
    </script>
@endpush
@endsection