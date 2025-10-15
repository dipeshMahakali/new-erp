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
            'role' => ['list', 'view', 'create', 'update', 'delete'],
            'user' => ['list', 'view', 'create', 'update'],
            'tax_category' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export', 'print'],
            'account_group' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export', 'print'],
            'account' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export', 'print'],
            'unit' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export', 'print'],
            'unit_conversion' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export', 'print'],
            'item' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export', 'print'],
            'bill_sundry' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export', 'print'],
            'sale_type' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export', 'print'],
            'purchase_type' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export', 'print'],
            'bank_configuration' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export','print'],
            'item_group' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export','print'],
            'company' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export','print'],

            'broker' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export','print'],

            
            'condition' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export','print'],
            
            'element' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export','print'],

            'dairy_parameter' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export','print'],

            'purchase_order' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export','print'],

            'destination' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export', 'print'],

            'godown' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export', 'print'],

            'payee_category' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export', 'print'],

            'tds_category' => ['list', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete', 'export', 'print'],
            


            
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
