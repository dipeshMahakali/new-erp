<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $root = Role::firstOrCreate(['name' => 'Root', 'guard_name' => 'web']);
        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);


        $allPermissions = Permission::all();

        $root->syncPermissions($allPermissions);

        $adminPermissions = Permission::whereIn('name', [
            'users.viewAny',
            'users.view',
            'users.create',
            'roles.viewAny',
            'roles.view',
            'invoices.viewAny',
            'invoices.view',
            'invoices.create',
        ])->get();

        $admin->syncPermissions($adminPermissions);
    }
}
