<?php

namespace App\Http\Controllers\System\Designation;

use App\Http\Controllers\ResourceController;
use App\Services\System\Designation\DesignationService;

class DesignationController extends ResourceController
{
    protected $service;

    public function __construct(DesignationService $service)
    {
        $this->service = $service;
    }

    public function storeValidationRequest()
    {
        return 'App\Http\Requests\System\DesignationRequest';
    }

    public function moduleName()
    {
        return 'designations';
    }

    public function folderName()
    {
        return 'designation';
    }
}
