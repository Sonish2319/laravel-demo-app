<?php

namespace App\Http\Controllers\System\BulletinType;

use App\Http\Controllers\ResourceController;
use App\Services\System\BulletinType\BulletinTypeService;

class BulletinTypeController extends ResourceController
{
    protected $service;

    public function __construct(BulletinTypeService $service)
    {
        $this->service = $service;
    }

    public function storeValidationRequest()
    {
        return 'App\Http\Requests\System\BulletinTypeRequest';
    }

    public function moduleName()
    {
        return 'bulletin_types';
    }

    public function folderName()
    {
        return 'bulletin-type';
    }
}
