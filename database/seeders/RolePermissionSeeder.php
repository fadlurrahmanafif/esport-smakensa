<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
// use Spatie\Permission\Models\Role;
// use Spatie\Permission\Models\Permission;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'view own profile',
            'view roster',
            'view events',
            'view announcements',
            'view achievements',

            'manage members',
            'manage events',
            'manage attendances',
            'manage galleries',
            'manage achievements',

            'view reports',
            'view statistics',
            'approve data',
            'view activity logs',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $anggota  = Role::firstOrCreate(['name' => 'anggota']);
        $pengurus = Role::firstOrCreate(['name' => 'pengurus']);
        $pembina  = Role::firstOrCreate(['name' => 'pembina']);

        $anggota->syncPermissions([
            'view own profile',
            'view roster',
            'view events',
            'view announcements',
            'view achievements',
        ]);

        $pengurus->syncPermissions([
            'view own profile',
            'view roster',
            'view events',
            'view announcements',
            'view achievements',
            'manage members',
            'manage events',
            'manage attendances',
            'manage galleries',
            'manage achievements',
        ]);

        $pembina->syncPermissions([
            'view own profile',
            'view roster',
            'view events',
            'view announcements',
            'view achievements',
            'view reports',
            'view statistics',
            'approve data',
            'view activity logs',
        ]);
    }
}
