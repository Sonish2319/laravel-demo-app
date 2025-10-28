<?php

use App\Models\System\Role;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

// function checkPermission($path, $method)
// {
//     // dd($method);
//     $permissionArray = [];

//     // $new = [
//     //     'url' => $path,
//     //     'method' => $method
//     // ];

//     $roleId = authUser()->role_id;

//     if ($roleId != 1) {
//         $role = Role::find($roleId);
//         foreach ($role->permissions as $permission) {
//             array_push($permissionArray, [
//                 'url' => $permission->url,
//                 'method' => $permission->method
//             ]);
//         }

//         // dd($new);
//         dd($permission->method);


//         if (in_array($new, $permissionArray)) {
//             return true;
//         } else {
//             return false;
//         }
//     }
//     return true;
// }

function permissions()
{
    return [
        'index' => 'List',
        'create' => 'Create',
        'show' => 'View',
        'edit' => 'Edit',
        'destroy' => 'Delete',
    ];
}

function checkPermission($path, $method)
{
    $roleId = authUser()->role_id;
    if ($roleId == 1) {
        return true;
    }
    $role = Role::find($roleId);
    foreach ($role->permissions as $permission) {

        $allowedMethod = ($permission->method === 'edit') ? 'POST' : $permission->method;

        // if ($permission->method === $method && Str::is($permission->url, $path)) {
        if ($allowedMethod === $method && Str::is($permission->url, $path)) {
            return true;
        }
    }
    return false;
}


// function matchPermissionUrl($permissionUrl, $requestedUrl)
// {
//     $pattern = '~^' . str_replace('*', '[^/]+', preg_quote($permissionUrl, '~')) . '$~';
//     return preg_match($pattern, $requestedUrl);
// }
