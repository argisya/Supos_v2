<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserAccessController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->orderBy('name')->get();

        $roles = Role::with('permissions')->withCount('users')->orderBy('name')->get();

        // Group permissions by module prefix (dashboard, master-barang, dll)
        $permissionGroups = Permission::orderBy('name')->get()
            ->groupBy(fn ($p) => explode('.', $p->name)[0]);

        // Label human-readable
        $moduleLabels = [
            'dashboard'      => 'Dashboard',
            'master-barang'  => 'Master Barang',
            'barang-masuk'   => 'Barang Masuk',
            'barang-keluar'  => 'Barang Keluar',
            'stok-barang'    => 'Stok Barang',
            'buku-tagihan'   => 'Buku Tagihan',
            'kas-masuk'      => 'Kas Masuk',
            'kas-keluar'     => 'Kas Keluar',
            'user-access'    => 'User Access',
        ];

        return view('user-access.index', compact('users', 'roles', 'permissionGroups', 'moduleLabels'));
    }

    // ============ USER CRUD ============

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role'     => 'required|exists:roles,name',
        ], [
            'email.unique'      => 'Email sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min'      => 'Password minimal 6 karakter.',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => bcrypt($data['password']),
        ]);
        $user->syncRoles([$data['role']]);

        return back()->with('success', "User \"{$user->name}\" berhasil ditambahkan sebagai {$data['role']}.");
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:150|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'role'     => 'required|exists:roles,name',
        ]);

        $user->update([
            'name'  => $data['name'],
            'email' => $data['email'],
        ]);

        if (! empty($data['password'])) {
            $user->password = bcrypt($data['password']);
            $user->save();
        }

        $user->syncRoles([$data['role']]);

        return back()->with('success', "User \"{$user->name}\" berhasil diperbarui.");
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'Tidak bisa menghapus akun sendiri.']);
        }

        $name = $user->name;
        $user->delete();

        return back()->with('success', "User \"{$name}\" berhasil dihapus.");
    }

    // ============ ROLE CRUD ============

    public function storeRole(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:50|unique:roles,name|regex:/^[a-z0-9\-_]+$/',
            'permissions'   => 'array',
            'permissions.*' => 'exists:permissions,name',
        ], [
            'name.unique' => 'Nama role sudah digunakan.',
            'name.regex'  => 'Nama role hanya boleh huruf kecil, angka, dash, underscore.',
        ]);

        $role = Role::create(['name' => $data['name'], 'guard_name' => 'web']);
        $role->syncPermissions($data['permissions'] ?? []);

        return back()->with('success', "Role \"{$role->name}\" berhasil dibuat dengan " . count($data['permissions'] ?? []) . " permission.");
    }

    public function updateRole(Request $request, Role $role)
    {
        if (in_array($role->name, ['admin', 'operator'], true)) {
            return back()->withErrors(['error' => "Role default \"{$role->name}\" tidak bisa diubah. Buat role custom jika perlu permission berbeda."]);
        }

        $data = $request->validate([
            'permissions'   => 'array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role->syncPermissions($data['permissions'] ?? []);

        return back()->with('success', "Permission role \"{$role->name}\" berhasil diperbarui.");
    }

    public function deleteRole(Role $role)
    {
        if (in_array($role->name, ['admin', 'operator'], true)) {
            return back()->withErrors(['error' => "Role default \"{$role->name}\" tidak bisa dihapus."]);
        }

        if ($role->users()->count() > 0) {
            return back()->withErrors(['error' => "Role \"{$role->name}\" masih dipakai oleh {$role->users()->count()} user. Pindahkan user terlebih dahulu."]);
        }

        $name = $role->name;
        $role->delete();

        return back()->with('success', "Role \"{$name}\" berhasil dihapus.");
    }
}