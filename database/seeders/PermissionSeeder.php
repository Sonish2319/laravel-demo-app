<?php

namespace Database\Seeders;

use App\Models\System\Permission;
use App\Models\System\Module;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    protected $module;
    public function __construct(Module $module)
    {
        $this->module = $module;
    }
    public function run()
    {

        function moduleId($moduleName)
        {
            return Module::where('route', $moduleName)->value('id') ?? null;
        }

        $menus = 'menus';
        $staffs = 'staffs';
        $translations = 'translations';
        $configs = 'configs';
        $roles = 'roles';
        $documents = 'documents';
        $document_types = 'document_types';
        $modules = 'modules';
        $users = 'users';
        $bulletins = 'bulletins';
        $contents = 'contents';
        $teams = 'teams';
        $staffs = 'staffs';
        $projects = 'projects';
        $galleries = 'galleries';
        $bulletin_types = 'bulletin_types';
        $previousEds = 'previousEds';
        $positions = 'positions';
        $designations = 'designations';
        $faqs = 'faqs';
        $links = 'links';
        $feedbacks = 'feedbacks';

        $permissions = [
            //Dashboard
            [
                'module_id' =>  moduleId('home'),
                'name' => 'View Dashboard',
                'url' => 'home',
                'method' => 'GET'
            ],

            //Menu Management
            [
                'module_id' =>  moduleId($menus),
                'name' => 'List Menu',
                'url' => $menus,
                'method' => 'GET'
            ],

            [
                'module_id' =>  moduleId($menus),
                'name' => 'Create Menu',
                'url' => $menus . '/create',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($menus),
                'name' => 'Edit Menu',
                'url' => $menus . '/*/edit',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($menus),
                'name' => 'Delete Menu',
                'url' => $menus . '/*',
                'method' => 'DELETE'
            ],
            [
                'module_id' =>  moduleId($menus),
                'name' => 'Change Status',
                'url' => $menus . '/change-status/*',
                'method' => 'GET'
            ],

            //Staff Management
            [
                'module_id' =>  moduleId($staffs),
                'name' => 'List Staff',
                'url' => $staffs,
                'method' => 'GET'
            ],

            [
                'module_id' =>  moduleId($staffs),
                'name' => 'Create Staff',
                'url' => $staffs . '/create',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($staffs),
                'name' => 'Edit Staff',
                'url' => $staffs . '/*/edit',
                'method' => 'GET'

            ],
            [
                'module_id' =>  moduleId($staffs),
                'name' => 'Delete Staff',
                'url' => $staffs . '/*',
                'method' => 'DELETE'
            ],
            [
                'module_id' =>  moduleId($staffs),
                'name' => 'Show Staff',
                'url' => $staffs . '/*/show',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($staffs),
                'name' => 'Change Status',
                'url' => $staffs . '/change-status/*',
                'method' => 'GET'
            ],


            //Content Management
            [
                'module_id' =>  moduleId($contents),
                'name' => 'List Content',
                'url' => $contents,
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($contents),
                'name' => 'Create Content',
                'url' => $contents . '/create',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($contents),
                'name' => 'Edit Content',
                'url' => $contents . '/*/edit',
                'method' => 'GET'

            ],
            [
                'module_id' =>  moduleId($contents),
                'name' => 'Delete Content',
                'url' => $contents . '/*',
                'method' => 'DELETE'
            ],
            [
                'module_id' =>  moduleId($contents),
                'name' => 'Change Status',
                'url' => $contents . '/change-status/*',
                'method' => 'GET'
            ],

            //Document Management
            [
                'module_id' =>  moduleId($documents),
                'name' => 'List Document',
                'url' => $documents,
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($documents),
                'name' => 'Create Document',
                'url' => $documents . '/create',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($documents),
                'name' => 'Edit Document',
                'url' => $documents . '/*/edit',
                'method' => 'GET'

            ],
            [
                'module_id' =>  moduleId($documents),
                'name' => 'Delete Document',
                'url' => $documents . '/*',
                'method' => 'DELETE'
            ],
            [
                'module_id' =>  moduleId($documents),
                'name' => 'Change Status',
                'url' => $documents . '/change-status/*',
                'method' => 'GET'
            ],



            //Document Types Management

            [
                'module_id' =>  moduleId($document_types),
                'name' => 'List Document-Type',
                'url' => $document_types,
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($document_types),
                'name' => 'Create Document-Type',
                'url' => $document_types . '/create',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($document_types),
                'name' => 'Edit Document-Type',
                'url' => $document_types . '/*/edit',
                'method' => 'GET'

            ],
            [
                'module_id' =>  moduleId($document_types),
                'name' => 'Delete Document-Type',
                'url' => $document_types . '/*',
                'method' => 'DELETE'
            ],
            [
                'module_id' =>  moduleId($document_types),
                'name' => 'Change Status',
                'url' => $document_types . '/change-status/*',
                'method' => 'GET'
            ],


            //System Config
            [
                'module_id' =>  moduleId($configs),
                'name' => 'List Config',
                'url' => $configs,
                'method' => 'GET'
            ],

            [
                'module_id' =>  moduleId($configs),
                'name' => 'Create Config',
                'url' => $configs . '/create',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($configs),
                'name' => 'Edit Config',
                'url' => $configs . '/*/edit',
                'method' => 'GET'

            ],
            [
                'module_id' =>  moduleId($configs),
                'name' => 'Delete Config',
                'url' => $configs . '/*',
                'method' => 'DELETE'
            ],
            [
                'module_id' =>  moduleId($configs),
                'name' => 'Change Status',
                'url' => $configs . '/change-status/*',
                'method' => 'GET'
            ],

            //Roles
            [
                'module_id' =>  moduleId($roles),
                'name' => 'List Roles',
                'url' => $roles,
                'method' => 'GET'
            ],

            [
                'module_id' =>  moduleId($roles),
                'name' => 'Create Roles',
                'url' => $roles . '/create',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($roles),
                'name' => 'Edit Roles',
                'url' => $roles . '/*/edit',
                'method' => 'GET'

            ],
            [
                'module_id' =>  moduleId($roles),
                'name' => 'Delete Roles',
                'url' => $roles . '/*',
                'method' => 'DELETE'
            ],
            [
                'module_id' =>  moduleId($roles),
                'name' => 'Change Status',
                'url' => $roles . '/change-status/*',
                'method' => 'GET'
            ],

            //Users
            [
                'module_id' =>  moduleId($users),
                'name' => 'List Users',
                'url' => $users,
                'method' => 'GET'
            ],

            [
                'module_id' =>  moduleId($users),
                'name' => 'Create Users',
                'url' => $users . '/create',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($users),
                'name' => 'Edit Users',
                'url' => $users . '/*/edit',
                'method' => 'GET'

            ],

            [
                'module_id' =>  moduleId($users),
                'name' => 'Resend Password',
                'url' => 'resend-password/*',
                'method' => 'GET'
            ],


            //Modules
            [
                'module_id' =>  moduleId($modules),
                'name' => 'List Module',
                'url' => $modules,
                'method' => 'GET'
            ],

            [
                'module_id' =>  moduleId($modules),
                'name' => 'Create Modules',
                'url' => $modules . '/create',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($modules),
                'name' => 'Edit Modules',
                'url' => $modules . '/*/edit',
                'method' => 'GET'

            ],
            [
                'module_id' =>  moduleId($modules),
                'name' => 'Delete Modules',
                'url' => $modules . '/*',
                'method' => 'DELETE'
            ],
            [
                'module_id' =>  moduleId($modules),
                'name' => 'View Permissions',
                'url' => 'permissions',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($modules),
                'name' => 'Change Status',
                'url' => $modules . '/change-status/*',
                'method' => 'GET'
            ],

            //Login Logs
            // [
            //     'module_id' =>  moduleId($loginLogs),
            //     'name' => 'List Login Logs',
            //     'url' => $loginLogs,
            //     'method' => 'GET'
            // ],

            //Activity Logs
            // [
            //     'module_id' =>  moduleId($activityLog),
            //     'name' => 'List Activity Log',
            //     'url' => $activityLog,
            //     'method' => 'GET'
            // ],


            //Bulletins
            [
                'module_id' =>  moduleId($bulletins),
                'name' => 'List Bulletins',
                'url' => $bulletins,
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($bulletins),
                'name' => 'Create Bulletins',
                'url' => $bulletins . '/create',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($bulletins),
                'name' => 'Edit Bulletins',
                'url' => $bulletins . '/*/edit',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($bulletins),
                'name' => 'Show Bulletins',
                'url' => $bulletins . '/*',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($bulletins),
                'name' => 'Delete Bulletins',
                'url' => $bulletins . '/*',
                'method' => 'DELETE'
            ],
            [
                'module_id' =>  moduleId($bulletins),
                'name' => 'Change Status',
                'url' => $bulletins . '/change-status/*',
                'method' => 'GET'
            ],

            //Projects
            [
                'module_id' =>  moduleId($projects),
                'name' => 'List Projects',
                'url' => $projects,
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($projects),
                'name' => 'Create Projects',
                'url' => $projects . '/create',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($projects),
                'name' => 'Edit Projects',
                'url' => $projects . '/*/edit',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($projects),
                'name' => 'Show Projects',
                'url' => $projects . '/*',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($projects),
                'name' => 'Delete Projects',
                'url' => $projects . '/*',
                'method' => 'DELETE'
            ],
            [
                'module_id' =>  moduleId($projects),
                'name' => 'Change Status',
                'url' => $projects . '/change-status/*',
                'method' => 'GET'
            ],


            //Gallery
            [
                'module_id' =>  moduleId($galleries),
                'name' => 'List Galleries',
                'url' => $galleries,
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($galleries),
                'name' => 'Create Galleries',
                'url' => $galleries . '/create',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($galleries),
                'name' => 'Edit Galleries',
                'url' => $galleries . '/*/edit',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($galleries),
                'name' => 'Show Galleries',
                'url' => $galleries . '/*',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($galleries),
                'name' => 'Delete Galleries',
                'url' => $galleries . '/*',
                'method' => 'DELETE'
            ],
            [
                'module_id' =>  moduleId($galleries),
                'name' => 'Change Status',
                'url' => $galleries . '/change-status/*',
                'method' => 'GET'
            ],

            //Bulletin Type
            [
                'module_id' =>  moduleId($bulletin_types),
                'name' => 'List Bulletin Type',
                'url' => $bulletin_types,
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($bulletin_types),
                'name' => 'Create Bulletin Type',
                'url' => $bulletin_types . '/create',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($bulletin_types),
                'name' => 'Edit Bulletin Type',
                'url' => $bulletin_types . '/*/edit',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($bulletin_types),
                'name' => 'Show Bulletin Type',
                'url' => $bulletin_types . '/*',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($bulletin_types),
                'name' => 'Delete Bulletin Type',
                'url' => $bulletin_types . '/*',
                'method' => 'DELETE'
            ],
            [
                'module_id' =>  moduleId($bulletin_types),
                'name' => 'Change Status',
                'url' => $bulletin_types . '/change-status/*',
                'method' => 'GET'
            ],


            //Team
            [
                'module_id' =>  moduleId($teams),
                'name' => 'List Team',
                'url' => $teams,
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($teams),
                'name' => 'Create Team',
                'url' => $teams . '/create',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($teams),
                'name' => 'Edit Team',
                'url' => $teams . '/*/edit',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($teams),
                'name' => 'Show Team',
                'url' => $teams . '/*',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($teams),
                'name' => 'Delete Team',
                'url' => $teams . '/*',
                'method' => 'DELETE'
            ],
            [
                'module_id' =>  moduleId($teams),
                'name' => 'Change Status',
                'url' => $teams . '/change-status/*',
                'method' => 'GET'
            ],


            //Previous chiefs
            [
                'module_id' =>  moduleId($previousEds),
                'name' => 'List Previous Chiefs',
                'url' => $previousEds,
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($previousEds),
                'name' => 'Create Previous Chiefs',
                'url' => $previousEds . '/create',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($previousEds),
                'name' => 'Edit Previous Chiefs',
                'url' => $previousEds . '/*/edit',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($previousEds),
                'name' => 'Show Previous Chiefs',
                'url' => $previousEds . '/*',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($previousEds),
                'name' => 'Delete Previous Chiefs',
                'url' => $previousEds . '/*',
                'method' => 'DELETE'
            ],
            [
                'module_id' =>  moduleId($previousEds),
                'name' => 'Change Status',
                'url' => $previousEds . '/change-status/*',
                'method' => 'GET'
            ],

            //Position
            [
                'module_id' =>  moduleId($positions),
                'name' => 'List Position',
                'url' => $positions,
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($positions),
                'name' => 'Create Position',
                'url' => $positions . '/create',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($positions),
                'name' => 'Edit Position',
                'url' => $positions . '/*/edit',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($positions),
                'name' => 'Show Position',
                'url' => $positions . '/*',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($positions),
                'name' => 'Delete Position',
                'url' => $positions . '/*',
                'method' => 'DELETE'
            ],
            [
                'module_id' =>  moduleId($positions),
                'name' => 'Change Status',
                'url' => $positions . '/change-status/*',
                'method' => 'GET'
            ],


            //Designations
            [
                'module_id' =>  moduleId($designations),
                'name' => 'List Designation',
                'url' => $designations,
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($designations),
                'name' => 'Create Designation',
                'url' => $designations . '/create',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($designations),
                'name' => 'Edit Designation',
                'url' => $designations . '/*/edit',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($designations),
                'name' => 'Show Designation',
                'url' => $designations . '/*',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($designations),
                'name' => 'Delete Designation',
                'url' => $designations . '/*',
                'method' => 'DELETE'
            ],
            [
                'module_id' =>  moduleId($designations),
                'name' => 'Change Status',
                'url' => $designations . '/change-status/*',
                'method' => 'GET'
            ],

            //FAQS
            [
                'module_id' =>  moduleId($faqs),
                'name' => 'List FAQ',
                'url' => $faqs,
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($faqs),
                'name' => 'Create FAQ',
                'url' => $faqs . '/create',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($faqs),
                'name' => 'Edit FAQ',
                'url' => $faqs . '/*/edit',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($faqs),
                'name' => 'Show FAQ',
                'url' => $faqs . '/*',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($faqs),
                'name' => 'Delete FAQ',
                'url' => $faqs . '/*',
                'method' => 'DELETE'
            ],
            [
                'module_id' =>  moduleId($faqs),
                'name' => 'Change Status',
                'url' => $faqs . '/change-status/*',
                'method' => 'GET'
            ],

            //Links
            [
                'module_id' =>  moduleId($links),
                'name' => 'List Link',
                'url' => $links,
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($links),
                'name' => 'Create Link',
                'url' => $links . '/create',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($links),
                'name' => 'Edit Link',
                'url' => $links . '/*/edit',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($links),
                'name' => 'Show Link',
                'url' => $links . '/*',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($links),
                'name' => 'Delete Link',
                'url' => $links . '/*',
                'method' => 'DELETE'
            ],
            [
                'module_id' =>  moduleId($links),
                'name' => 'Change Status',
                'url' => $links . '/change-status/*',
                'method' => 'GET'
            ],

            //Feedbacks
            [
                'module_id' =>  moduleId($feedbacks),
                'name' => 'List FAQ',
                'url' => $feedbacks,
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($feedbacks),
                'name' => 'Create Feedback',
                'url' => $feedbacks . '/create',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($feedbacks),
                'name' => 'Edit Feedback',
                'url' => $feedbacks . '/*/edit',
                'method' => 'GET'
            ],
            [
                'module_id' => moduleId($feedbacks),
                'name' => 'Show Feedback',
                'url' => $feedbacks . '/*',
                'method' => 'GET'
            ],
            [
                'module_id' =>  moduleId($feedbacks),
                'name' => 'Delete Feedback',
                'url' => $feedbacks . '/*',
                'method' => 'DELETE'
            ],
            [
                'module_id' =>  moduleId($feedbacks),
                'name' => 'Change Status',
                'url' => $feedbacks . '/change-status/*',
                'method' => 'GET'
            ],
        ];

        Permission::truncate();

        foreach ($permissions as $permission) {
            Permission::updateOrInsert(
                [
                    'module_id' => $permission['module_id'],
                    'name' => $permission['name'],
                    'method' => $permission['method'],
                ],
                [
                    'module_id' => $permission['module_id'],
                    'name' => $permission['name'],
                    'slug' => generateSlug($permission['name']),
                    'url' => $permission['url'],
                    'method' => $permission['method'],
                    'created_at' => Carbon::now()->toDateTime(),
                    'updated_at' => Carbon::now()->toDateTime()
                ]
            );
        }
    }
}
