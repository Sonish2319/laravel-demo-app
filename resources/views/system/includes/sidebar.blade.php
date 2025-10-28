{{-- Dashboard --}}
<x-system.sidebar-list :input="[
    'title' => 'Dashboard',
    'route' => 'home',
    'icon' => 'fas fa-home',
    'permission' => checkPermission('home', 'GET'),
]" />


{{-- User Management --}}
<x-system.sidebar-list :input="[
    'title' => 'Users Management',
    'route' => 'users',
    'icon' => 'fa fa-users',
    'permission' => checkPermission('users', 'GET'),
]" />


{{-- Menu Management --}}
<x-system.sidebar-list :input="[
    'title' => 'Menu Management',
    'route' => 'menus',
    'icon' => 'fas fa-list',
    'permission' => checkPermission('menus', 'GET'),
]" />

{{-- Content Management --}}
<x-system.sidebar-list :input="[
    'title' => 'Content Management',
    'route' => 'contents',
    'icon' => 'fas fa-file-alt',
    'permission' => checkPermission('contents', 'GET'),
]" />


{{-- Gallery Management --}}
<x-system.sidebar-list :input="[
    'title' => 'Gallery Management',
    'route' => 'galleries',
    'icon' => 'fas fa-images',
    'permission' => checkPermission('galleries', 'GET'),
]" />

{{-- Project Management --}}
<x-system.sidebar-list :input="[
    'title' => 'Project Management',
    'route' => 'projects',
    'icon' => 'fas fa-tasks',
    'permission' => checkPermission('projects', 'GET'),
]" />


{{-- Bulletin Management --}}
{{-- <x-system.sidebar-list :input="[
    'title' => 'Bulletin Management',
    'route' => 'bulletins',
    'icon' => 'fas fa-bullhorn',
    'permission' => checkPermission('bulletins', 'GET'),
]" /> --}}


{{-- Document  Management --}}
{{-- <x-system.sidebar-list :input="[
    'title' => 'Document Management',
    'route' => 'documents',
    'icon' => 'fas fa-file-alt',
    'permission' => checkPermission('documents', 'GET'),
]" /> --}}


{{-- Document  Management --}}
<x-system.sidebar-list :input="[
    'title' => 'Doc Management',
    'icon' => 'far fa-file-pdf',
    'hasSubmenu' => true,
    'subMenus' => [
        [
            'title' => 'Document',
            'route' => 'documents',
            'icon' => 'fas fa-file-alt',
            'permission' => checkPermission('documents', 'GET'),
        ],
        [
            'title' => 'Document Types',
            'route' => 'document_types',
            'icon' => 'fas fa-th-list',
            'permission' => checkPermission('document_types', 'GET'),
        ],
    ],
]" />


{{-- Bulletin Management --}}
<x-system.sidebar-list :input="[
    'title' => 'Bulletin Management',
    'icon' => 'fas fa-bullhorn',
    'hasSubmenu' => true,
    'subMenus' => [
        [
            'title' => 'Bulletin',
            'route' => 'bulletins',
            'icon' => 'fas fa-bullhorn',
            'permission' => checkPermission('bulletins', 'GET'),
        ],
        [
            'title' => 'Bulletin Types',
            'route' => 'bulletin_types',
            'icon' => 'fas fa-th-list',
            'permission' => checkPermission('bulletin_types', 'GET'),
        ],
    ],
]" />


{{-- Staff  Management --}}
<x-system.sidebar-list :input="[
    'title' => 'Employee Management',
    'icon' => 'fa fa-users',
    'hasSubmenu' => true,
    'subMenus' => [
        [
            'title' => 'Team',
            'route' => 'teams',
            'icon' => 'fas fa-handshake',
            'permission' => checkPermission('teams', 'GET'),
        ],
        [
            'title' => 'Staff',
            'route' => 'staffs',
            'icon' => 'fas fa-users',
            'permission' => checkPermission('staffs', 'GET'),
        ],
        [
            'title' => 'Previous Chiefs',
            'route' => 'previousEds',
            'icon' => 'fas fa-user-clock',
            'permission' => checkPermission('previousEds', 'GET'),
        ],
        [
            'title' => 'Position',
            'route' => 'positions',
            'icon' => 'fas fa-user-tie',
            'permission' => checkPermission('positions', 'GET'),
        ],
        [
            'title' => 'Designation',
            'route' => 'designations',
            'icon' => 'fas fa-id-badge',
            'permission' => checkPermission('designations', 'GET'),
        ],
    ],
]" />


{{-- Faq Management --}}
<x-system.sidebar-list :input="[
    'title' => 'FAQ Management',
    'route' => 'faqs',
    'icon' => 'fas fa-question-circle',
    'permission' => checkPermission('faqs', 'GET'),
]" />


{{-- System Config --}}
{{-- <x-system.sidebar-list :input="[
    'title' => 'System Config',
    'route' => 'configs',
    'icon' => 'fas fa-wrench',
    'permission' => checkPermission('configs', 'GET'),
]" /> --}}


{{-- System Management --}}
<x-system.sidebar-list :input="[
    'title' => 'System Management',
    'icon' => 'fas fa-wrench',
    'hasSubmenu' => true,
    'subMenus' => [
        [
            'title' => 'Config',
            'route' => 'configs',
            'icon' => 'fas fa-tools',
            'permission' => checkPermission('configs', 'GET'),
        ],
        [
            'title' => 'Links',
            'route' => 'links',
            'icon' => 'fas fa-link',
            'permission' => checkPermission('links', 'GET'),
        ],
    ],
]" />



{{-- User Management --}}
<x-system.sidebar-list :input="[
    'title' => 'Roles and Permissions',
    'icon' => 'fas fa-user-clock',
    'hasSubmenu' => true,
    'subMenus' => [
        [
            'title' => 'Roles',
            'route' => 'roles',
            'icon' => 'fas fa-user-tie',
            'permission' => checkPermission('roles', 'GET'),
        ],
        // [
        //     'title' => 'Modules',
        //     'route' => 'modules',
        //     'icon' => 'fas fa-list-ol',
        //     'permission' => checkPermission('modules', 'GET'),
        // ],
    ],
]" />


{{-- Log Management --}}
{{-- <x-system.sidebar-list :input="[
    'title' => 'Logs Management',
    'icon' => 'fas fa-history',
    'hasSubmenu' => true,
    'subMenus' => [
        [
            'title' => 'Activity Log',
            'route' => 'activity-logs',
            'icon' => 'fas fa-chart-line',
            'permission' => checkPermission('activity-logs', 'GET'),
        ],
        [
            'title' => 'Login Logs',
            'route' => 'login-logs',
            'icon' => 'fas fa-clipboard-list',
            'permission' => checkPermission('login-logs', 'GET'),
        ],
    ],
]" /> --}}

{{-- Feedback Management --}}
<x-system.sidebar-list :input="[
    'title' => 'Feedback',
    'route' => 'feedbacks',
    'icon' => 'fas fa-comment',
    'permission' => checkPermission('projects', 'GET'),
]" />
