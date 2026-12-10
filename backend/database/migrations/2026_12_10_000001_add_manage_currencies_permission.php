<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permission = Permission::firstOrCreate([
            'name' => 'manage_currencies',
            'guard_name' => 'api',
        ]);

        $superAdmin = Role::where('name', 'Super Admin')
            ->where('guard_name', 'api')
            ->first();

        if ($superAdmin && !$superAdmin->hasPermissionTo($permission)) {
            $superAdmin->givePermissionTo($permission);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    public function down(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        Permission::where('name', 'manage_currencies')
            ->where('guard_name', 'api')
            ->delete();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
};
