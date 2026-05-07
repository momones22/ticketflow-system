<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'tickets.create',
            'tickets.view',
            'tickets.update',
            'tickets.delete',
            'tickets.assign',
            'tickets.reply',
            'tickets.close',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $agentRole = Role::firstOrCreate(['name' => 'agent']);
        $customerRole = Role::firstOrCreate(['name' => 'customer']);

        $adminRole->syncPermissions($permissions);
        $agentRole->syncPermissions([
            'tickets.view',
            'tickets.update',
            'tickets.reply',
            'tickets.assign',
            'tickets.close',
        ]);
        $customerRole->syncPermissions([
            'tickets.create',
            'tickets.view',
            'tickets.reply',
        ]);

        $admin = User::firstOrCreate(
            ['email' => 'admin@ticketflow.test'],
            ['name' => 'Admin User', 'password' => Hash::make('password')]
        );
        $admin->syncRoles([$adminRole]);

        $agent = User::firstOrCreate(
            ['email' => 'agent@ticketflow.test'],
            ['name' => 'Agent User', 'password' => Hash::make('password')]
        );
        $agent->syncRoles([$agentRole]);

        $customer = User::firstOrCreate(
            ['email' => 'customer@ticketflow.test'],
            ['name' => 'Customer User', 'password' => Hash::make('password')]
        );
        $customer->syncRoles([$customerRole]);
    }
}
