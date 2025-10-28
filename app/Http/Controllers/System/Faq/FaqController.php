<?php

namespace App\Http\Controllers\System\Faq;

use App\Http\Controllers\ResourceController;
use App\Services\System\Faq\FaqService;

class FaqController extends ResourceController
{
    protected $service;

    public function __construct(FaqService $service)
    {
        $this->service = $service;
    }

    public function storeValidationRequest()
    {
        return 'App\Http\Requests\System\FaqRequest';
    }

    public function moduleName()
    {
        return 'faqs';
    }

    public function folderName()
    {
        return 'faq';
    }
}
