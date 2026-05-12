<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);
        $this->call(FoodSeeder::class);

        User::query()
            ->whereIn('email', [
                'admin@test.com',
                'manager@test.com',
                'courier@test.com',
                'user@test.com',
            ])
            ->delete();

        $accounts = [
            ['name' => 'Restaurant Owner', 'email' => 'owner@foodexpress.local', 'role' => 'admin'],
            ['name' => 'Restaurant Manager', 'email' => 'manager@foodexpress.local', 'role' => 'manager'],
            ['name' => 'Delivery Courier', 'email' => 'courier@foodexpress.local', 'role' => 'courier'],
            ['name' => 'Restaurant Customer', 'email' => 'customer@foodexpress.local', 'role' => 'user'],
        ];

        foreach ($accounts as $account) {
            $user = User::query()->updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => bcrypt('1234'),
                ]
            );

            $user->syncRoles([$account['role']]);
        }
    }
}
