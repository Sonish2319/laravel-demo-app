<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\System\Permission;
use App\Models\System\Role;

class AddPermissionsToRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create the 'Edit Bulletins' permission if it doesn't already exist
        $permission = Permission::firstOrCreate(
            [
                'url' => 'bulletins/*/edit',
                'method' => 'POST',
            ],
            [
                'name' => 'Edit Bulletins',
                'slug' => 'edit-bulletins',
                'module_id' => 15, // Ensure this matches your module
            ]
        );

        // Attach the permission to the role with ID 2 (Admin role)
        $role = Role::find(2);
        if ($role) {
            $role->permissions()->attach($permission->id);
        }
    }
}
