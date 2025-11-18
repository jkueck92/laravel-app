<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // create permissions
        Permission::create(['name' => 'dashboard.manage']);
        Permission::create(['name' => 'changes.manage']);
        Permission::create(['name' => 'vehicles.manage']);
        Permission::create(['name' => 'users.manage']);
        Permission::create(['name' => 'breathing-apparatuses.manage']);

        // update cache to know about the newly created permissions (required if using WithoutModelEvents in seeders)
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // or may be done by chaining
        $role = Role::create(['name' => 'user'])
            ->givePermissionTo(['changes.manage', 'dashboard.manage']);

        $role = Role::create(['name' => 'super-admin']);
        $role->givePermissionTo(Permission::all());

    }
}