<?php

namespace App\Http\Controllers\System\Content;

use App\Http\Controllers\ResourceController;
use App\Services\System\Content\ContentService;

class ContentController extends ResourceController
{
    protected $service;

    public function __construct(ContentService $service)
    {
        $this->service = $service;
    }

    public function storeValidationRequest()
    {
        return 'App\Http\Requests\System\ContentRequest';
    }

    public function moduleName()
    {
        return 'contents';
    }

    public function folderName()
    {
        return 'content';
    }
}
