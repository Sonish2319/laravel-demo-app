<?php

namespace Database\Seeders;

use App\Models\System\Module;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            [
                'name' => 'Dashboard Management',
                'route' => 'home',
            ],
            [
                'name' => 'User Management',
                'route' => 'users'
            ],
            [
                'name' => 'Menu Management',
                'route' => 'menus'
            ],
            [
                'name' => 'Content Management',
                'route' => 'contents'
            ],
            [
                'name' => 'Gallery Management',
                'route' => 'galleries'
            ],
            [
                'name' => 'Project Management',
                'route' => 'projects'
            ],
            [
                'name' => 'Document Management',
                'route' => 'documents'
            ],
            [
                'name' => 'Document Type Management',
                'route' => 'document_types'
            ],
            [
                'name' => 'Bulletin Management',
                'route' => 'bulletins'
            ],
            [
                'name' => 'Bulletin Type Management',
                'route' => 'bulletin_types'
            ],
            [
                'name' => 'Team Management',
                'route' => 'teams'
            ],
            [
                'name' => 'Staff Management',
                'route' => 'staffs'
            ],
            [
                'name' => 'Previous Chiefs Management',
                'route' => 'previousEds'
            ],
            [
                'name' => 'Previous Position',
                'route' => 'positions'
            ],
            [
                'name' => 'Previous Designation',
                'route' => 'designations'
            ],
            [
                'name' => 'FAQ Management',
                'route' => 'faqs'
            ],
            [
                'name' => 'System Config Management',
                'route' => 'configs'
            ],
            [
                'name' => 'Link Management',
                'route' => 'links'
            ],
            [
                'name' => 'Role Management',
                'route' => 'roles'
            ],
            [
                'name' => 'Module Management',
                'route' => 'modules'
            ],
            [
                'name' => 'Feedback Management',
                'route' => 'feedbacks'
            ],



        ];

        Module::truncate();

        foreach ($roles as $role) {
            Module::updateOrInsert(
                ['route' => $role['route']],
                [
                    'name' => $role['name'],
                ]
            );
        }
    }
}
