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
        // Reset cache Spatie (penting saat re-seed)
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ============ PERMISSIONS ============
        // Format: <modul>.<aksi> — aksi: view | manage
        $permissions = [
            // Dashboard
            'dashboard.view',

            // Master Barang
            'master-barang.view',
            'master-barang.manage',

            // Barang Masuk
            'barang-masuk.view',
            'barang-masuk.manage',

            // Barang Keluar
            'barang-keluar.view',
            'barang-keluar.manage',

            // Stok Barang
            'stok-barang.view',
            'stok-barang.manage',    // ← untuk update alert threshold (admin only)

            // Buku Tagihan
            'buku-tagihan.view',
            'buku-tagihan.manage',

            // Kas Masuk
            'kas-masuk.view',
            'kas-masuk.manage',

            // Kas Keluar
            'kas-keluar.view',
            'kas-keluar.manage',

            // User Access
            'user-access.view',
            'user-access.manage',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate([
                'name'       => $perm,
                'guard_name' => 'web',
            ]);
        }

        // ============ ROLES + PERMISSION ASSIGNMENT ============

        // --- Admin: full access ---
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions(Permission::all());

        // --- Operator: hanya operasional gudang (tanpa dashboard, keuangan, user-access) ---
        $operator = Role::firstOrCreate(['name' => 'operator', 'guard_name' => 'web']);
        $operator->syncPermissions([
            'master-barang.view',
            'master-barang.manage',
            'barang-masuk.view',
            'barang-masuk.manage',
            'barang-keluar.view',
            'barang-keluar.manage',
            'stok-barang.view',
            // ❌ TIDAK punya: dashboard.view, stok-barang.manage,
            //               buku-tagihan.*, kas-masuk.*, kas-keluar.*, user-access.*
        ]);

        // ============ DEFAULT USERS ============
        // Set explicit `role` column + syncRoles (yang auto-update column juga)

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@grosirbox.com'],
            [
                'name'     => 'Admin Pusat',
                'password' => bcrypt('password'),
                'role'     => 'admin',
            ]
        );
        // Pastikan role column sinkron (kalau user sudah ada sebelumnya)
        if ($adminUser->role !== 'admin') {
            $adminUser->update(['role' => 'admin']);
        }
        $adminUser->syncRoles(['admin']);

        $opUser = User::firstOrCreate(
            ['email' => 'operator@grosirbox.com'],
            [
                'name'     => 'Operator Gudang',
                'password' => bcrypt('password'),
                'role'     => 'operator',
            ]
        );
        if ($opUser->role !== 'operator') {
            $opUser->update(['role' => 'operator']);
        }
        $opUser->syncRoles(['operator']);

        // ============ BACKFILL: sinkronkan column `role` untuk user lain ============
        // Kalau ada user yang dibuat sebelum migration add_role_to_users_table
        User::whereNull('role')
            ->orWhere('role', '')
            ->get()
            ->each(function ($u) {
                $firstRole = $u->getRoleNames()->first();
                $u->update(['role' => $firstRole ?? 'operator']);
            });

        // ============ SUMMARY ============
        $this->command->newLine();
        $this->command->info('✅ Role & Permission berhasil di-seed:');
        $this->command->line('   ├─ Total permission     : ' . Permission::count());
        $this->command->line('   ├─ Total role           : ' . Role::count());
        $this->command->line('   ├─ Admin permission     : ' . $admin->permissions()->count());
        $this->command->line('   ├─ Operator permission  : ' . $operator->permissions()->count());
        $this->command->line('   └─ Total user           : ' . User::count());
        $this->command->newLine();
        $this->command->info('🔑 Akun default:');
        $this->command->line('   Admin    → admin@grosirbox.com / password');
        $this->command->line('   Operator → operator@grosirbox.com / password');
        $this->command->newLine();
    }
}