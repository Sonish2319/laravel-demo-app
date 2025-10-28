<?php

namespace Database\Seeders;

use App\Models\System\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserForClientSeeder extends Seeder
{
    protected $model;

    public function __construct(Role $model)
    {
        $this->model = $model;
    }

    public function run()
    {
        $latestId = User::max('id');
        \Log::info("The latest id is" . $latestId);
        $users = [
            [
                'id' => $latestId+1,
                'name' => 'Narc Admin',
                'email' => 'narc_admin@gmail.com',
                'username' => 'narc_admin',
                'role_id' => $this->model->where('slug', 'super_admin')->value('id'),
                'password' => Hash::make('N@rC@dm!n2025'),
            ]
        ];

        foreach ($users as $user) {
            User::updateOrInsert(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role_id' => $user['role_id'],
                    'is_password_set' => true,
                    'username' => $user['username'],
                    'password' => $user['password'],
                    'status' => true
                ]
            );
        }
    }
}
