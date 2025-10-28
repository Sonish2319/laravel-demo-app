<?php

namespace App\Http\Controllers\System\Gallery;

use App\Http\Controllers\ResourceController;
use App\Services\System\Gallery\GalleryService;

class GalleryController extends ResourceController
{
    protected $service;

    public function __construct(GalleryService $service)
    {
        $this->service = $service;
    }

    public function storeValidationRequest()
    {
        return 'App\Http\Requests\System\GalleryRequest';
    }

    public function moduleName()
    {
        return 'galleries';
    }

    public function folderName()
    {
        return 'gallery';
    }

    public function store()
    {
        if (!empty($this->storeValidationRequest())) {
            $request = $this->storeValidationRequest();
        } else {
            $request = $this->defaultRequest();
        }
        $request = app()->make($request);
        $galleryId = $this->service->store($request);
        $this->toastMessage('create');
        return redirect()->route($this->moduleName() . '.index');
    }
}
