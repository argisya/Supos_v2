@extends('layouts.app')

@section('title', 'User Access')

@php
    $roleBadge = [
        'admin'    => 'bg-primary/15 text-primary border border-primary/20',
        'operator' => 'bg-tertiary/15 text-tertiary border border-tertiary/20',
    ];
@endphp

@section('content')
<div class="flex flex-col w-full pb-space-xl gap-space-lg" x-data="{ tab: 'users' }">

    {{-- ============ HEADER ============ --}}
    <div class="flex flex-col gap-space-sm">
        <div class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
            <span>Sistem Grosir</span>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span>Administrasi</span>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-primary font-semibold">User Access & Permission</span>
        </div>

        <div class="flex items-center justify-between flex-wrap gap-space-md">
            <div>
                <h1 class="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-primary text-[28px]">manage_accounts</span>
                    User Access & Permission Manager
                </h1>
                <p class="font-body-md text-on-surface-variant mt-1">Kelola user, role, dan permission akses sistem.</p>
            </div>
            <button type="button" onclick="openUserModal(null)"
                    class="h-10 px-space-lg rounded-xl bg-primary-container hover:bg-primary text-on-primary-container font-headline-sm font-bold flex items-center gap-space-xs shadow-[0_4px_20px_rgba(16,185,129,0.35)]">
                <span class="material-symbols-outlined text-[20px]">person_add</span>
                <span>+ Tambah User Baru</span>
            </button>
        </div>
    </div>

    {{-- Flash & Errors --}}
    @if (session('success'))
        <div class="p-space-sm rounded-xl bg-primary/10 border border-primary/30 text-primary font-body-sm flex items-start gap-2">
            <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5">check_circle</span>
            <div>{{ session('success') }}</div>
        </div>
    @endif
    @if ($errors->any())
        <div class="p-space-sm rounded-xl bg-error/10 border border-error/30 text-error font-body-sm flex items-start gap-2">
            <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5">error</span>
            <div>
                @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
            </div>
        </div>
    @endif

    {{-- ============ TABS ============ --}}
    <div class="flex items-center gap-1 p-1 rounded-xl bg-surface-container-low w-fit">
        <button type="button" @click="tab='users'"
                :class="tab==='users' ? 'bg-primary-container text-on-primary-container font-bold shadow-sm' : 'text-on-surface-variant hover:text-on-surface'"
                class="px-space-md py-1.5 rounded-lg text-body-sm font-headline-sm flex items-center gap-1.5 transition-all">
            <span class="material-symbols-outlined text-[18px]">group</span>
            <span>Users ({{ $users->count() }})</span>
        </button>
        <button type="button" @click="tab='roles'"
                :class="tab==='roles' ? 'bg-primary-container text-on-primary-container font-bold shadow-sm' : 'text-on-surface-variant hover:text-on-surface'"
                class="px-space-md py-1.5 rounded-lg text-body-sm font-headline-sm flex items-center gap-1.5 transition-all">
            <span class="material-symbols-outlined text-[18px]">shield_person</span>
            <span>Roles & Permission ({{ $roles->count() }})</span>
        </button>
    </div>

    {{-- ============ TAB 1: USERS ============ --}}
    <div x-show="tab === 'users'" x-transition class="rounded-2xl bg-surface-container-low shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container font-label-md text-on-surface-variant uppercase tracking-wider">
                        <th class="py-3 px-space-md font-semibold">Nama</th>
                        <th class="py-3 px-space-md font-semibold">Email</th>
                        <th class="py-3 px-space-md font-semibold">Role</th>
                        <th class="py-3 px-space-md font-semibold">Dibuat</th>
                        <th class="py-3 px-space-md font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-container-highest/30 text-body-sm">
                    @forelse($users as $u)
                        @php
                            $role = $u->getRoleNames()->first() ?? '—';
                            $badge = $roleBadge[$role] ?? 'bg-surface-container-highest text-on-surface-variant';
                        @endphp
                        <tr class="hover:bg-surface-container/60 transition-colors">
                            <td class="py-3.5 px-space-md">
                                <div class="flex items-center gap-space-sm">
                                    <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-on-primary font-headline-sm">
                                        {{ strtoupper(substr($u->name, 0, 1)) }}
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-headline-sm text-body-md text-on-surface font-semibold">{{ $u->name }}</span>
                                        @if($u->id === auth()->id())
                                            <span class="font-label-sm text-primary">(Anda)</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-space-md font-label-md text-on-surface-variant">{{ $u->email }}</td>
                            <td class="py-3.5 px-space-md">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full {{ $badge }} font-label-sm uppercase font-bold">
                                    <span class="material-symbols-outlined text-[12px]">{{ $role === 'admin' ? 'verified_user' : 'person' }}</span>
                                    {{ $role }}
                                </span>
                            </td>
                            <td class="py-3.5 px-space-md font-label-sm text-on-surface-variant">{{ $u->created_at->format('d M Y') }}</td>
                            <td class="py-3.5 px-space-md text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button type="button" onclick="openUserModal({{ $u->id }}, '{{ addslashes($u->name) }}', '{{ $u->email }}', '{{ $role }}')"
                                            class="p-1.5 rounded-lg hover:bg-surface-container-high text-on-surface-variant hover:text-primary transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                    </button>
                                    @if($u->id !== auth()->id())
                                        <form method="POST" action="{{ route('user-access.users.destroy', $u) }}" class="inline"
                                              onsubmit="return confirm('Hapus user {{ $u->name }}? Tindakan ini tidak bisa dibatalkan.')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg hover:bg-error/20 text-on-surface-variant hover:text-error transition-colors" title="Hapus">
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-space-xl text-center text-on-surface-variant">Belum ada user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ============ TAB 2: ROLES ============ --}}
    <div x-show="tab === 'roles'" x-transition x-cloak class="flex flex-col gap-space-md">

        {{-- Tombol buat role baru --}}
        <div class="flex items-center justify-between">
            <p class="font-body-sm text-on-surface-variant">Role default (admin, operator) terkunci. Buat role custom untuk permission berbeda.</p>
            <button type="button" onclick="openRoleModal(null)"
                    class="h-9 px-space-md rounded-lg bg-surface-container-high hover:bg-surface-bright text-on-surface font-headline-sm text-body-sm flex items-center gap-space-xs">
                <span class="material-symbols-outlined text-[18px] text-primary">add</span>
                <span>+ Role Baru</span>
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-space-md">
            @foreach($roles as $role)
                @php
                    $isDefault = in_array($role->name, ['admin', 'operator'], true);
                    $badge = $roleBadge[$role->name] ?? 'bg-surface-container-highest text-on-surface-variant border border-outline-variant/30';
                    $rolePerms = $role->permissions->pluck('name')->toArray();
                @endphp
                <div class="rounded-2xl bg-surface-container-low shadow-md overflow-hidden flex flex-col">
                    <div class="p-space-md bg-surface-container flex items-center justify-between">
                        <div class="flex items-center gap-space-sm">
                            <div class="w-10 h-10 rounded-xl {{ $isDefault ? 'bg-primary/20 text-primary' : 'bg-tertiary/20 text-tertiary' }} flex items-center justify-center">
                                <span class="material-symbols-outlined text-[22px]">{{ $isDefault ? 'verified_user' : 'shield_person' }}</span>
                            </div>
                            <div class="flex flex-col">
                                <div class="flex items-center gap-2">
                                    <span class="font-headline-sm text-body-md font-bold text-on-surface capitalize">{{ $role->name }}</span>
                                    @if($isDefault)
                                        <span class="px-1.5 py-0.5 rounded bg-surface-container-high text-on-surface-variant font-label-sm uppercase text-[9px] font-bold">Default</span>
                                    @endif
                                </div>
                                <span class="font-label-sm text-label-sm text-on-surface-variant">
                                    {{ $role->permissions->count() }} permission • {{ $role->users_count }} user
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-1">
                            @unless($isDefault)
                                <button type="button" onclick='openRoleModal({{ $role->id }}, @json($role->name), @json($rolePerms))'
                                        class="p-1.5 rounded-lg hover:bg-surface-container-high text-on-surface-variant hover:text-primary transition-colors" title="Edit Permission">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </button>
                                <form method="POST" action="{{ route('user-access.roles.destroy', $role) }}" class="inline"
                                      onsubmit="return confirm('Hapus role {{ $role->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg hover:bg-error/20 text-on-surface-variant hover:text-error transition-colors" title="Hapus Role">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </form>
                            @endunless
                        </div>
                    </div>
                    <div class="p-space-md flex-1">
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($permissionGroups as $moduleKey => $permissions)
                                @php
                                    $hasAny = $permissions->pluck('name')->intersect($rolePerms)->isNotEmpty();
                                @endphp
                                <span class="px-2 py-0.5 rounded-md font-label-sm text-[10px] font-bold {{ $hasAny ? 'bg-primary/15 text-primary' : 'bg-surface-container-highest text-on-surface-variant/50 line-through' }}">
                                    {{ $moduleLabels[$moduleKey] ?? $moduleKey }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ============ MODAL USER ============ --}}
    <div id="userModal" class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm hidden items-center justify-center p-space-md">
        <div class="w-full max-w-lg rounded-2xl bg-surface-container-low shadow-2xl overflow-hidden">
            <div class="p-space-md bg-surface-container flex items-center justify-between">
                <div class="flex items-center gap-space-sm">
                    <div class="w-8 h-8 rounded-lg bg-primary/20 text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">person_add</span>
                    </div>
                    <span id="userModalTitle" class="font-headline-sm text-on-surface font-bold">Tambah User Baru</span>
                </div>
                <button type="button" onclick="closeModal('userModal')" class="w-8 h-8 rounded-lg hover:bg-surface-container-high text-on-surface-variant flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
            <form id="userForm" method="POST" class="p-space-lg flex flex-col gap-space-md">
                @csrf
                <div id="userFormMethod"></div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                    <div class="flex flex-col gap-1">
                        <label class="font-label-sm text-on-surface-variant uppercase font-bold">Nama Lengkap</label>
                        <input name="name" id="userName" type="text" required maxlength="100"
                               class="h-10 px-space-md rounded-xl bg-surface-container text-on-surface text-body-sm focus:outline-none focus:ring-1 focus:ring-primary" />
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="font-label-sm text-on-surface-variant uppercase font-bold">Role</label>
                        <select name="role" id="userRole" required
                                class="h-10 px-space-md rounded-xl bg-surface-container text-on-surface text-body-sm focus:outline-none focus:ring-1 focus:ring-primary">
                            @foreach($roles as $r)
                                <option value="{{ $r->name }}">{{ ucfirst($r->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex flex-col gap-1">
                    <label class="font-label-sm text-on-surface-variant uppercase font-bold">Email</label>
                    <input name="email" id="userEmail" type="email" required maxlength="150"
                           class="h-10 px-space-md rounded-xl bg-surface-container text-on-surface text-body-sm focus:outline-none focus:ring-1 focus:ring-primary" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                    <div class="flex flex-col gap-1">
                        <label class="font-label-sm text-on-surface-variant uppercase font-bold">
                            Password <span id="passwordRequiredMark" class="text-error">*</span>
                        </label>
                        <input name="password" type="password" minlength="6"
                               class="h-10 px-space-md rounded-xl bg-surface-container text-on-surface text-body-sm focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Minimal 6 karakter" />
                        <span id="passwordHelper" class="text-[10px] text-on-surface-variant hidden">Kosongkan jika tidak ingin mengubah.</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="font-label-sm text-on-surface-variant uppercase font-bold">Konfirmasi Password</label>
                        <input name="password_confirmation" type="password" minlength="6"
                               class="h-10 px-space-md rounded-xl bg-surface-container text-on-surface text-body-sm focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Ulangi password" />
                    </div>
                </div>

                <div class="pt-space-sm flex items-center justify-end gap-space-sm border-t border-surface-container-highest">
                    <button type="button" onclick="closeModal('userModal')" class="h-10 px-space-md rounded-xl bg-surface-container-high hover:bg-surface-bright text-on-surface font-headline-sm text-body-sm">Batal</button>
                    <button type="submit" class="h-10 px-space-lg rounded-xl bg-primary-container hover:bg-primary text-on-primary-container font-headline-sm text-body-sm font-bold flex items-center gap-space-xs">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        <span>Simpan User</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ============ MODAL ROLE ============ --}}
    <div id="roleModal" class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm hidden items-center justify-center p-space-md">
        <div class="w-full max-w-2xl rounded-2xl bg-surface-container-low shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
            <div class="p-space-md bg-surface-container flex items-center justify-between shrink-0">
                <div class="flex items-center gap-space-sm">
                    <div class="w-8 h-8 rounded-lg bg-tertiary/20 text-tertiary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">shield_person</span>
                    </div>
                    <span id="roleModalTitle" class="font-headline-sm text-on-surface font-bold">Buat Role Baru</span>
                </div>
                <button type="button" onclick="closeModal('roleModal')" class="w-8 h-8 rounded-lg hover:bg-surface-container-high text-on-surface-variant flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>

            <form id="roleForm" method="POST" class="p-space-lg flex flex-col gap-space-md overflow-y-auto">
                @csrf
                <div id="roleFormMethod"></div>

                <div class="flex flex-col gap-1" id="roleNameWrapper">
                    <label class="font-label-sm text-on-surface-variant uppercase font-bold">Nama Role</label>
                    <input name="name" id="roleName" type="text" maxlength="50"
                           pattern="[a-z0-9\-_]+" required
                           placeholder="contoh: supervisor, kasir, gudang-2"
                           class="h-10 px-space-md rounded-xl bg-surface-container text-on-surface font-label-md focus:outline-none focus:ring-1 focus:ring-primary" />
                    <span class="text-[10px] text-on-surface-variant">Hanya huruf kecil, angka, dash, underscore.</span>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="font-label-sm text-on-surface-variant uppercase font-bold">Permission Akses</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-space-sm">
                        @foreach($permissionGroups as $moduleKey => $permissions)
                            <div class="p-space-sm rounded-xl bg-surface-container border border-outline-variant/20">
                                <div class="flex items-center gap-1.5 mb-2">
                                    <input type="checkbox" class="module-toggle accent-primary w-3.5 h-3.5"
                                           data-module="{{ $moduleKey }}"
                                           onchange="toggleModule('{{ $moduleKey }}', this.checked)">
                                    <span class="font-label-md text-on-surface uppercase tracking-wider font-bold">{{ $moduleLabels[$moduleKey] ?? $moduleKey }}</span>
                                </div>
                                <div class="flex flex-col gap-1 pl-1">
                                    @foreach($permissions as $perm)
                                        @php $action = explode('.', $perm->name)[1] ?? 'access'; @endphp
                                        <label class="flex items-center gap-1.5 cursor-pointer text-body-sm text-on-surface-variant hover:text-on-surface">
                                            <input type="checkbox" name="permissions[]" value="{{ $perm->name }}"
                                                   class="perm-checkbox perm-module-{{ $moduleKey }} accent-primary w-3.5 h-3.5">
                                            <span class="capitalize">{{ $action }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="pt-space-sm flex items-center justify-end gap-space-sm border-t border-surface-container-highest shrink-0">
                    <button type="button" onclick="closeModal('roleModal')" class="h-10 px-space-md rounded-xl bg-surface-container-high hover:bg-surface-bright text-on-surface font-headline-sm text-body-sm">Batal</button>
                    <button type="submit" class="h-10 px-space-lg rounded-xl bg-tertiary hover:brightness-110 text-white font-headline-sm text-body-sm font-bold flex items-center gap-space-xs">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        <span>Simpan Role</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
window.openModal = function (id) {
    const m = document.getElementById(id);
    if (m) { m.classList.remove('hidden'); m.classList.add('flex'); }
};
window.closeModal = function (id) {
    const m = document.getElementById(id);
    if (m) { m.classList.add('hidden'); m.classList.remove('flex'); }
};

// ============ USER MODAL ============
window.openUserModal = function (id, name, email, role) {
    const form = document.getElementById('userForm');
    const method = document.getElementById('userFormMethod');
    const title = document.getElementById('userModalTitle');
    const passMark = document.getElementById('passwordRequiredMark');
    const helper = document.getElementById('passwordHelper');

    if (id) {
        // Edit mode
        form.action = '/user-access/users/' + id;
        method.innerHTML = '<input type="hidden" name="_method" value="PATCH">';
        title.textContent = 'Edit User';
        document.getElementById('userName').value = name || '';
        document.getElementById('userEmail').value = email || '';
        document.getElementById('userRole').value = role || 'operator';
        passMark.classList.add('hidden');
        helper.classList.remove('hidden');
        form.querySelector('[name=password]').required = false;
        form.querySelector('[name=password_confirmation]').required = false;
        form.querySelector('[name=password]').value = '';
        form.querySelector('[name=password_confirmation]').value = '';
    } else {
        // Create mode
        form.action = '{{ route('user-access.users.store') }}';
        method.innerHTML = '';
        title.textContent = 'Tambah User Baru';
        form.reset();
        passMark.classList.remove('hidden');
        helper.classList.add('hidden');
        form.querySelector('[name=password]').required = true;
        form.querySelector('[name=password_confirmation]').required = true;
    }
    openModal('userModal');
    setTimeout(() => document.getElementById('userName')?.focus(), 100);
};

// ============ ROLE MODAL ============
window.openRoleModal = function (id, name, perms) {
    const form = document.getElementById('roleForm');
    const method = document.getElementById('roleFormMethod');
    const title = document.getElementById('roleModalTitle');
    const nameInput = document.getElementById('roleName');
    const nameWrapper = document.getElementById('roleNameWrapper');

    // Reset all checkboxes
    form.querySelectorAll('input[name="permissions[]"]').forEach(cb => cb.checked = false);
    form.querySelectorAll('.module-toggle').forEach(cb => cb.checked = false);

    if (id) {
        // Edit mode
        form.action = '/user-access/roles/' + id;
        method.innerHTML = '<input type="hidden" name="_method" value="PATCH">';
        title.textContent = 'Edit Permission Role: ' + (name || '');
        nameInput.value = name || '';
        nameInput.disabled = true;
        nameWrapper.classList.add('opacity-60');

        if (Array.isArray(perms)) {
            perms.forEach(p => {
                const cb = form.querySelector(`input[name="permissions[]"][value="${p}"]`);
                if (cb) cb.checked = true;
            });
        }
        // Sync module toggles
        form.querySelectorAll('.module-toggle').forEach(mt => {
            const mod = mt.dataset.module;
            const total = form.querySelectorAll(`.perm-module-${mod}`).length;
            const checked = form.querySelectorAll(`.perm-module-${mod}:checked`).length;
            mt.checked = checked === total && total > 0;
        });
    } else {
        // Create mode
        form.action = '{{ route('user-access.roles.store') }}';
        method.innerHTML = '';
        title.textContent = 'Buat Role Baru';
        nameInput.value = '';
        nameInput.disabled = false;
        nameWrapper.classList.remove('opacity-60');
    }
    openModal('roleModal');
};

window.toggleModule = function (module, checked) {
    document.querySelectorAll('.perm-module-' + module).forEach(cb => cb.checked = checked);
};

// Backdrop & ESC
['userModal', 'roleModal'].forEach(id => {
    const m = document.getElementById(id);
    if (m) m.addEventListener('click', e => { if (e.target === m) closeModal(id); });
});
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') { closeModal('userModal'); closeModal('roleModal'); }
});
</script>
@endpush