<?php

namespace App\Http\Controllers\System\Feedback;

use App\Http\Controllers\ResourceController;
use App\Services\System\Feedback\FeedbackService;
use Illuminate\Http\Request;

class FeedbackController extends ResourceController
{
    protected $service;

    public function __construct(FeedbackService $service)
    {
        $this->service = $service;
    }

    public function moduleName()
    {
        return 'feedbacks';
    }

    public function folderName()
    {
        return 'feedback';
    }
}
