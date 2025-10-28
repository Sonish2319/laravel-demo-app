<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\System\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    protected $model;

    public function __construct(Role $model)
    {
        $this->model = $model;
    }

    public function run()
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'admin@gmail.com',
                'username' => 'admin',
                'role_id' => $this->model->where('slug', 'super_admin')->value('id'),
                'password' => Hash::make('123admin@'),
            ],
            [
                'name' => 'Admin',
                'email' => 'admin1@gmail.com',
                'username' => 'admin1',
                'role_id' => $this->model->where('slug', 'admin')->value('id'),
                'password' => Hash::make('123admin@'),
            ],
            [
                'name' => 'User',
                'email' => 'user@gmail.com',
                'username' => 'user',
                'role_id' => $this->model->where('slug', 'entry_user')->value('id'),
                'password' => Hash::make('123admin@'),
            ],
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
