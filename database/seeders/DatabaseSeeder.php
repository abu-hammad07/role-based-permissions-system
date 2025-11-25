<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Create Groups
        $company = Group::create([
            'name' => 'Main Company',
            'description' => 'Primary organization group'
        ]);

        $team = Group::create([
            'name' => 'Development Team',
            'description' => 'Software development team'
        ]);

        $hr = Group::create([
            'name' => 'HR Department',
            'description' => 'Human Resources department'
        ]);

        // Create Permissions
        $permissions = [
            // User permissions
            'users.view', 'users.create', 'users.edit', 'users.delete',
            // Group permissions
            'groups.view', 'groups.create', 'groups.edit', 'groups.delete',
            // Role permissions
            'roles.view', 'roles.create', 'roles.edit', 'roles.delete',
            // Permission permissions
            'permissions.view', 'permissions.create', 'permissions.edit', 'permissions.delete',
        ];

        foreach ($permissions as $perm) {
            Permission::create(['name' => $perm]);
        }

        // Create Roles
        $superAdmin = Role::create([
            'name' => 'super-admin',
            'group_id' => null, // Global role
        ]);

        $admin = Role::create([
            'name' => 'admin',
            'group_id' => $company->id,
        ]);

        $manager = Role::create([
            'name' => 'manager',
            'group_id' => $company->id,
        ]);

        $developer = Role::create([
            'name' => 'developer',
            'group_id' => $team->id,
        ]);

        $hrManager = Role::create([
            'name' => 'hr-manager',
            'group_id' => $hr->id,
        ]);

        // Assign permissions to roles
        $superAdmin->permissions()->attach(Permission::all());
        
        $adminPermissions = Permission::whereIn('name', [
            'users.view', 'users.create', 'users.edit',
            'groups.view', 'groups.create', 'groups.edit',
            'roles.view', 'roles.create', 'roles.edit',
            'permissions.view',
        ])->get();
        $admin->permissions()->attach($adminPermissions);

        $managerPermissions = Permission::whereIn('name', [
            'users.view', 'users.create',
            'groups.view',
        ])->get();
        $manager->permissions()->attach($managerPermissions);

        $developerPermissions = Permission::whereIn('name', [
            'users.view',
        ])->get();
        $developer->permissions()->attach($developerPermissions);

        // Create admin user
        $adminUser = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@rbac.com',
            'password' => Hash::make('password'),
        ]);

        $adminUser->assignRole($superAdmin);

        // Create company admin user
        $companyAdmin = User::create([
            'name' => 'Company Admin',
            'email' => 'company@rbac.com',
            'password' => Hash::make('password'),
        ]);

        $companyAdmin->assignRole($admin, $company->id);

        // Create developer user
        $devUser = User::create([
            'name' => 'Team Developer',
            'email' => 'dev@rbac.com',
            'password' => Hash::make('password'),
        ]);

        $devUser->assignRole($developer, $team->id);
    }
}
