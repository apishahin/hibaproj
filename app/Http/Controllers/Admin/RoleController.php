<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * ভূমিকা ও অনুমতি — কোড না ছুঁয়ে অ্যাডমিন ঠিক করেন কে কী করতে পারবে।
 */
class RoleController extends Controller
{
    public const PERMISSION_GROUPS = [
        'উপহার' => ['listings.approve', 'listings.reject', 'listings.feature', 'listings.edit'],
        'হস্তান্তর' => ['handovers.mediate', 'handovers.verify'],
        'কনটেন্ট' => ['wishes.moderate', 'wishes.edit', 'stories.moderate', 'cms.manage'],
        'তহবিল' => ['donations.view', 'donations.refund'],
        'ব্যবহারকারী' => ['volunteers.approve', 'users.suspend', 'users.manage', 'roles.manage'],
        'সিস্টেম' => ['settings.manage', 'audit.view', 'reports.handle'],
    ];

    public function index()
    {
        return view('admin.roles', [
            'title' => __t('ভূমিকা ও অনুমতি — হীবা'),
            'activeNav' => 'admin.roles',
            'roles' => Role::with('permissions')->withCount('users')->orderBy('name')->get(),
            'groups' => self::PERMISSION_GROUPS,
            'allPermissions' => Permission::orderBy('name')->pluck('name'),
        ]);
    }

    public function update(Request $request, string $role)
    {
        $role = Role::findByName($role, 'web');

        abort_if($role->name === 'super-admin', 403, __t('সুপার-অ্যাডমিনের অনুমতি বদলানো যাবে না।'));

        $data = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $role->syncPermissions($data['permissions'] ?? []);

        AuditLog::record('roles.updated', $request->user()->id, Role::class, $role->id, [
            'role' => $role->name, 'permissions' => $data['permissions'] ?? [],
        ]);

        \Spatie\Permission\PermissionRegistrar::class; // ক্যাশ রিফ্রেশ
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        return back()->with('status', __t('ভূমিকা “').$role->name.__t('” এর অনুমতি সংরক্ষিত হয়েছে।'));
    }

    /** একজন ব্যবহারকারীর ভূমিকা বদল/যোগ/বিয়োগ */
    public function assign(Request $request, User $user)
    {
        $data = $request->validate([
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', 'exists:roles,name'],
            'status' => ['nullable', 'in:active,suspended,pending'],
        ]);

        $user->syncRoles($data['roles'] ?? []);
        if (! empty($data['status'])) {
            $user->update(['status' => $data['status']]);
        }

        AuditLog::record('users.roles.updated', $request->user()->id, User::class, $user->id, [
            'roles' => $data['roles'] ?? [], 'status' => $data['status'] ?? $user->status,
        ]);

        return back()->with('status', $user->name.__t(' এর ভূমিকা হালনাগাদ হয়েছে।'));
    }
}
