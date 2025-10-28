<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\System\Bulletin;
use Illuminate\Http\Request;
use App\Models\System\DocumentType;

class AgrometBulletinController extends Controller
{
    protected $bulletin;
    protected $documentType;

    public function __construct(Bulletin $bulletin, DocumentType $documentType)
    {
        $this->bulletin = $bulletin;
        $this->documentType = $documentType;
    }

    public function bulletin(Request $request)
    {
        $subDocumentType = $this->documentType->where('status', true)->where('slug', 'bulletin')->first();
    
        $documents = $this->bulletin
            ->where('document_type_id', $subDocumentType->id)
            ->where('status', true)
            ->orderby('created_at', 'DESC')
            ->with('files')
            ->get();
    
        $totalDocuments = $this->bulletin
            ->where('document_type_id', $subDocumentType->id)
            ->where('status', true)
            ->count();
    
        return response()->json([
            'error' => false,
            'data' => [
                'documents' => $documents,
                'totalDocuments' => $totalDocuments,
            ],
            'message' => 'Documents retrieved successfully',
        ], 200);
    }
}
