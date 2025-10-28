<?php

namespace App\Http\Controllers\System\Project;

use App\Http\Controllers\ResourceController;
use App\Services\System\Project\ProjectService;

class ProjectController extends ResourceController
{
    protected $service;

    public function __construct(ProjectService $service)
    {
        $this->service = $service;
    }

    public function storeValidationRequest()
    {
        return 'App\Http\Requests\System\ProjectRequest';
    }

    public function moduleName()
    {
        return 'projects';
    }

    public function folderName()
    {
        return 'project';
    }
}
