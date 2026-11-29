<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cache
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ============ PERMISSIONS ============
        $permissions = [
            'dashboard.view',

            'master-barang.view',   'master-barang.manage',
            'barang-masuk.view',    'barang-masuk.manage',
            'barang-keluar.view',   'barang-keluar.manage',
            'stok-barang.view',     'stok-barang.manage',

            'buku-tagihan.view',    'buku-tagihan.manage',
            'kas-masuk.view',       'kas-masuk.manage',
            'kas-keluar.view',      'kas-keluar.manage',

            'user-access.view',     'user-access.manage',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // ============ ROLES ============
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions(Permission::all());

        $operator = Role::firstOrCreate(['name' => 'operator', 'guard_name' => 'web']);
        $operator->syncPermissions([
            'master-barang.view',   'master-barang.manage',
            'barang-masuk.view',    'barang-masuk.manage',
            'barang-keluar.view',   'barang-keluar.manage',
            'stok-barang.view',     'stok-barang.manage',
            // Operator TIDAK punya akses dashboard, buku-tagihan, kas, user-access
        ]);

        // ============ DEFAULT USERS ============
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@grosirbox.com'],
            ['name' => 'Admin Pusat', 'password' => bcrypt('password')]
        );
        $adminUser->syncRoles(['admin']);

        $opUser = User::firstOrCreate(
            ['email' => 'operator@grosirbox.com'],
            ['name' => 'Operator Gudang', 'password' => bcrypt('password')]
        );
        $opUser->syncRoles(['operator']);

        $this->command->info('✅ Role & Permission berhasil di-seed.');
        $this->command->info('   Admin    : admin@grosirbox.com / password');
        $this->command->info('   Operator : operator@grosirbox.com / password');
    }
}