<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;

class DefaultUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Ensure Roles exist
        $rootRole = Role::firstOrCreate(['name' => 'Root', 'guard_name' => 'web']);
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $adminRole = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);

        // Ensure Root User
        $rootUser = User::firstOrCreate(
            ['email' => 'root@gmail.com'],
            [
                'name' => 'System Root',
                'uuid' => Str::uuid(),
                'username' => 'root',
                'password' => Hash::make('root@123'),
                'is_approved' => true,
                'is_default' => true,
            ]
        );
        $rootUser->assignRole($rootRole);
        
        // Ensure Super Admin User
        $superAdminUser = User::firstOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'name' => 'System Super Admin',
                'uuid' => Str::uuid(),
                'username' => 'super_admin',
                'password' => Hash::make('super@123'),
                'is_approved' => true,
                'is_default' => true,
            ]
        );
        $superAdminUser->assignRole($superAdminRole);

        // Ensure Admin User
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'System Admin',
                'uuid' => Str::uuid(),
                'username' => 'admin',
                'password' => Hash::make('admin@123'),
                'is_approved' => true,
                'is_default' => true,
            ]
        );
        $adminUser->assignRole($adminRole);

    }
}
