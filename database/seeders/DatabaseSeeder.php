<?php

namespace Database\Seeders;

use App\Models\System\Designation;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call(RoleSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(TranslationSeeder::class);
        $this->call(ModuleSeeder::class);
        $this->call(PermissionSeeder::class);
        $this->call(PermissionRoleSeeder::class);
        $this->call(DocumentTypesTableSeeder::class);
        $this->call(MenuSeeder::class);
        $this->call(StaffSeeder::class);
        $this->call(TeamSeeder::class);
        $this->call(DesignationSeeder::class);
        $this->call(PositionSeeder::class);
        $this->call(UserForClientSeeder::class);
        $this->call(ConfigSeeder::class);
    }
}
