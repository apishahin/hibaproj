<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'listings.approve', 'listings.reject', 'listings.feature',
            'handovers.mediate', 'handovers.verify',
            'wishes.moderate', 'stories.moderate', 'reports.handle',
            'donations.view', 'donations.refund',
            'volunteers.approve', 'users.suspend', 'users.manage',
            'settings.manage', 'audit.view',
            'listings.edit', 'wishes.edit', 'cms.manage', 'roles.manage',
        ];

        foreach ($permissions as $p) {
            Permission::findOrCreate($p, 'web');
        }

        $roles = [
            'super-admin' => $permissions,
            'moderator' => [
                'listings.approve', 'listings.reject', 'listings.feature', 'listings.edit',
                'wishes.moderate', 'wishes.edit', 'stories.moderate', 'reports.handle', 'audit.view',
                'cms.manage',
            ],
            'mediator' => ['handovers.mediate', 'handovers.verify', 'reports.handle'],
            'member' => [],
        ];

        foreach ($roles as $role => $perms) {
            $r = Role::findOrCreate($role, 'web');
            $r->syncPermissions($perms);
        }
    }
}
