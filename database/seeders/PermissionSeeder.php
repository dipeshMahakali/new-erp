<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

// php artisan db:seed --class=PermissionSeeder
class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Root User Role
        $superAdminRole = Role::firstOrCreate(['name' => 'Root']);

        $modules = [
            'roles' => ['list', 'view', 'create', 'update', 'delete'],
            'users' => ['list', 'view', 'create', 'update', 'delete'],
            'tax_categories' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export','print'],
            'account_groups' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export','print'],
            'accounts' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export','print'],
        ];

        $allPermissions = [];

        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                $permission = Permission::updateOrCreate(
                    ['name' => "{$module}.{$action}"], 
                    ['module' => $module]              
                );
                $allPermissions[] = $permission->id;
            }
        }

        // Assign all permissions to Root role
        $superAdminRole->syncPermissions($allPermissions);
    }
}
