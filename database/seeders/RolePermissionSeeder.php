<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'Super Admin',
            'Admin',
            'Branch Admin',
            'Counsellor',
            'Trainer',
            'Viewer',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // Example permission
        Permission::firstOrCreate(['name' => 'manage users']);
        Role::findByName('Super Admin')->givePermissionTo('manage users');
    }
}
