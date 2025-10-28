<?php

namespace Database\Seeders;

use App\Models\System\Permission;
use App\Models\System\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */

    protected $role, $permission;

    public function __construct(Role $role, Permission $permission)
    {
        $this->role = $role;
        $this->permission = $permission;
    }


    public function getRoleIdBySlug($slug)
    {
        return $this->role->where('slug', $slug)->value('id');
    }

    public function getPermissionIdBySlug($slug)
    {
        return $this->permission->where('slug', $slug)->value('id');
    }
    public function run()
    {
        // Truncate the table (Delete all records & reset auto-increment)
        DB::table('permission_role')->truncate();

        $rolePermissions = [
            [
                'role_id' => $this->getRoleIdBySlug('admin'),
                'permission_id' => $this->getPermissionIdBySlug('view-dashboard')
            ],
            ['role_id' => $this->getRoleIdBySlug('admin'), 'permission_id' => $this->getPermissionIdBySlug('list-config')],
            ['role_id' => $this->getRoleIdBySlug('admin'), 'permission_id' => $this->getPermissionIdBySlug('create-config')],
            ['role_id' => $this->getRoleIdBySlug('admin'), 'permission_id' => $this->getPermissionIdBySlug('edit-config')],
            ['role_id' => $this->getRoleIdBySlug('admin'), 'permission_id' => $this->getPermissionIdBySlug('delete-config')],

            ['role_id' => $this->getRoleIdBySlug('admin'), 'permission_id' => $this->getPermissionIdBySlug('list-users')],
            ['role_id' => $this->getRoleIdBySlug('admin'), 'permission_id' => $this->getPermissionIdBySlug('edit-users')],

            ['role_id' => $this->getRoleIdBySlug('admin'), 'permission_id' => $this->getPermissionIdBySlug('list-menu')],
            ['role_id' => $this->getRoleIdBySlug('admin'), 'permission_id' => $this->getPermissionIdBySlug('create-menu')],
            ['role_id' => $this->getRoleIdBySlug('admin'), 'permission_id' => $this->getPermissionIdBySlug('edit-menu')],
            ['role_id' => $this->getRoleIdBySlug('admin'), 'permission_id' => $this->getPermissionIdBySlug('delete-menu')],
        ];

        // Insert or Update (Ignore duplicates)
        foreach ($rolePermissions as $rolePermission) {
            DB::table('permission_role')->updateOrInsert(
                ['role_id' => $rolePermission['role_id'], 'permission_id' => $rolePermission['permission_id']],
                $rolePermission
            );
        }
    }
}
