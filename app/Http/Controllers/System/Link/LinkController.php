<?php

namespace App\Http\Controllers\System\Link;

use App\Http\Controllers\ResourceController;
use App\Services\System\Link\LinkService;

class LinkController extends ResourceController
{
    protected $service;

    public function __construct(LinkService $service)
    {
        $this->service = $service;
    }

    public function storeValidationRequest()
    {
        return 'App\Http\Requests\System\LinkRequest';
    }

    public function moduleName()
    {
        return 'links';
    }

    public function folderName()
    {
        return 'link';
    }
}
