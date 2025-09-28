<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserTableSeeder extends Seeder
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
                'password' => Hash::make('root@123'),
                'is_approved' => true,
                'is_default' => true,
            ]
        );
        $rootUser->assignRole($rootRole);
        UserDetail::firstOrCreate([
            'user_id' => $rootUser->id,
            'joining_date' => now()->format('Y-m-d')
        ]);

        // Ensure Super Admin User
        $superAdminUser = User::firstOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'name' => 'System Super Admin',
                'password' => Hash::make('super@123'),
                'is_approved' => true,
                'is_default' => true,
            ]
        );
        $superAdminUser->assignRole($superAdminRole);
        UserDetail::firstOrCreate([
            'user_id' => $superAdminUser->id,
            'joining_date' => now()->format('Y-m-d')
        ]);

        // Ensure Admin User
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('admin@123'),
                'is_approved' => true,
                'is_default' => true,
            ]
        );
        $adminUser->assignRole($adminRole);
        UserDetail::firstOrCreate([
            'user_id' => $adminUser->id,
            'joining_date' => now()->format('Y-m-d')
        ]);
    }
}
