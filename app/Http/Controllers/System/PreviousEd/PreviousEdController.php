<?php

namespace App\Http\Controllers\System\PreviousEd;

use App\Http\Controllers\ResourceController;
use App\Services\System\PreviousEd\PreviousEdService;

class PreviousEdController extends ResourceController
{
    protected $service;

    public function __construct(PreviousEdService $service)
    {
        $this->service = $service;
    }

    public function storeValidationRequest()
    {
        return 'App\Http\Requests\System\PreviousEdRequest';
    }
    public function moduleName()
    {
        return 'previousEds';
    }

    public function folderName()
    {
        return 'previousEd';
    }
}
