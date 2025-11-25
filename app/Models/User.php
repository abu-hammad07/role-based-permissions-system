<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationships
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user')
                    ->withPivot('group_id')
                    ->withTimestamps();
    }

    public function groups()
    {
        return $this->belongsToMany(Group::class, 'role_user', 'user_id', 'group_id')
                    ->withTimestamps();
    }

    // Helper Methods
    public function getAllPermissions($groupId = null)
    {
        $roles = $this->roles()
            ->when($groupId, function ($query) use ($groupId) {
                return $query->wherePivot('group_id', $groupId);
            })
            ->with('permissions')
            ->get();

        return $roles->flatMap(function ($role) {
            return $role->permissions;
        })->pluck('name')->unique();
    }

    public function hasPermissionTo($permissionName, $groupId = null)
    {
        return $this->getAllPermissions($groupId)->contains($permissionName);
    }

    public function hasRole($roleName, $groupId = null)
    {
        return $this->roles()
            ->when($groupId, function ($query) use ($groupId) {
                return $query->wherePivot('group_id', $groupId);
            })
            ->where('name', $roleName)
            ->exists();
    }

    public function assignRole($role, $groupId = null)
    {
        if (is_string($role)) {
            $role = Role::where('name', $role)
                ->when($groupId, function ($query) use ($groupId) {
                    return $query->where('group_id', $groupId);
                })
                ->firstOrFail();
        }

        $this->roles()->syncWithoutDetaching([
            $role->id => ['group_id' => $groupId]
        ]);
    }

    public function removeRole($role, $groupId = null)
    {
        if (is_string($role)) {
            $role = Role::where('name', $role)
                ->when($groupId, function ($query) use ($groupId) {
                    return $query->where('group_id', $groupId);
                })
                ->firstOrFail();
        }

        $this->roles()->wherePivot('group_id', $groupId)->detach($role->id);
    }
}
