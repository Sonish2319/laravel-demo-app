<?php

namespace App\Http\Controllers\System\DocumentType;

use App\Http\Controllers\ResourceController;
use App\Models\System\DocumentType;
use App\Services\System\DocumentType\DocumentTypeService;
use Illuminate\Http\Request;

class DocumentTypeController extends ResourceController
{
    protected $service;

    public function __construct(DocumentTypeService $service)
    {
        $this->service = $service;
    }

    public function storeValidationRequest()
    {
        return 'App\Http\Requests\System\DocumentTypeRequest';
    }

    public function moduleName()
    {
        return 'document_types';
    }

    public function folderName()
    {
        return 'document-type';
    }

    public function getSubDocumentType(Request $request)
    {
        return $this->service->getSubDocumentType($request);
    }
}
