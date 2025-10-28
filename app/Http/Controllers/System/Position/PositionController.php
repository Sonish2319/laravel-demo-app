<?php

namespace App\Http\Controllers\System\Position;

use App\Http\Controllers\ResourceController;
use App\Services\System\Position\PositionService;

class PositionController extends ResourceController
{
    protected $service;

    public function __construct(PositionService $service)
    {
        $this->service = $service;
    }

    public function storeValidationRequest()
    {
        return 'App\Http\Requests\System\PositionRequest';
    }

    public function moduleName()
    {
        return 'positions';
    }

    public function folderName()
    {
        return 'position';
    }
}
