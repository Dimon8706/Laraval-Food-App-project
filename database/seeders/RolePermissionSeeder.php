<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'view menu',
            'create order',
            'view orders',
            'update order status',
            'manage menu',
            'manage users'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $manager = Role::firstOrCreate(['name' => 'manager']);
        $courier = Role::firstOrCreate(['name' => 'courier']);
        $user = Role::firstOrCreate(['name' => 'user']);

        $admin->syncPermissions(Permission::all());

        $manager->syncPermissions([
            'view menu',
            'manage menu',
            'view orders'
        ]);

        $courier->syncPermissions([
            'view orders',
            'update order status'
        ]);

        $user->syncPermissions([
            'view menu',
            'create order'
        ]);
    }
}