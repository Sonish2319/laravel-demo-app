<?php

namespace App\Http\Controllers\System\Document;

use App\Http\Controllers\ResourceController;
use App\Models\System\File;
use App\Services\System\Document\DocumentService;
use Illuminate\Http\Request;

class DocumentController extends ResourceController
{
    protected $service;

    public function __construct(DocumentService $service)
    {
        $this->service = $service;
    }

    public function storeValidationRequest()
    {
        return 'App\Http\Requests\System\DocumentRequest';
    }

    public function moduleName()
    {
        return 'documents';
    }

    public function folderName()
    {
        return 'document';
    }

    public function toggleMarqueeStatus(Request $request)
    {

        $this->service->toggleMarqueeStatus($request);
        flash()->options([
            'timeout' => 2000
        ])->addSuccess('Status changed successfully.');
        return redirect()->back();
    }

    public function toggleNoticeStatus(Request $request)
    {

        $this->service->toggleNoticeStatus($request);
        flash()->options([
            'timeout' => 2000
        ])->addSuccess('Status changed successfully.');
        return redirect()->back();
    }
}
