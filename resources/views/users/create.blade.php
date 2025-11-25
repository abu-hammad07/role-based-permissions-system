<!-- resources/views/users/create.blade.php -->
@extends('layouts.app')

@section('title', 'Create User')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title">Create New User</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" required>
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
                               id="password" name="password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" 
                               id="password_confirmation" name="password_confirmation" required>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Assign Roles</label>
                <div class="row">
                    @foreach($roles as $role)
                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input role-checkbox" type="checkbox" 
                                   name="roles[]" value="{{ $role->id }}" id="role_{{ $role->id }}">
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
                                    <option value="{{ $group->id }}" 
                                        {{ $group->id == $role->group_id ? 'selected' : '' }}>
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

            <div class="d-flex justify-content-between">
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Create User</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleCheckboxes = document.querySelectorAll('.role-checkbox');
    
    roleCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const roleId = this.value;
            const groupSelect = this.closest('.col-md-6').querySelector('.group-select');
            
            if (groupSelect) {
                if (this.checked) {
                    groupSelect.style.display = 'block';
                } else {
                    groupSelect.style.display = 'none';
                }
            }
        });
        
        // Trigger change event on page load for pre-checked boxes
        if (checkbox.checked) {
            checkbox.dispatchEvent(new Event('change'));
        }
    });
});
</script>
@endpush
@endsection