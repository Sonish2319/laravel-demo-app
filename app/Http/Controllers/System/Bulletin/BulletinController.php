<?php

namespace App\Http\Controllers\System\Bulletin;

use App\Http\Controllers\ResourceController;
use App\Services\System\Bulletin\BulletinService;

class BulletinController extends ResourceController
{
    protected $service;

    public function __construct(BulletinService $service)
    {
        $this->service = $service;
    }

    public function storeValidationRequest()
    {
        return 'App\Http\Requests\System\BulletinRequest';
    }

    public function moduleName()
    {
        return 'bulletins';
    }

    public function folderName()
    {
        return 'bulletin';
    }
}
