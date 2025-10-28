<?php

namespace App\Http\Controllers\System\Staff;

use App\Http\Controllers\ResourceController;
use App\Services\System\Staff\StaffService;

class StaffController extends ResourceController
{
    protected $service;

    public function __construct(StaffService $service)
    {
        $this->service = $service;
    }

    public function storeValidationRequest()
    {
        return 'App\Http\Requests\System\StaffRequest';
    }

    public function moduleName()
    {
        return 'staffs';
    }

    public function folderName()
    {
        return 'staff';
    }
}
