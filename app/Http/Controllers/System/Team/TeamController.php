<?php

namespace App\Http\Controllers\System\Team;

use App\Http\Controllers\ResourceController;
use App\Services\System\Team\TeamService;

class TeamController extends ResourceController
{
    protected $service;

    public function __construct(TeamService $service)
    {
        $this->service = $service;
    }

    public function storeValidationRequest()
    {
        return 'App\Http\Requests\System\TeamRequest';
    }

    public function moduleName()
    {
        return 'teams';
    }

    public function folderName()
    {
        return 'team';
    }
}
