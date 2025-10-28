<?php

namespace App\Services\System\Bulletin;

use App\Models\System\Bulletin;
use App\Models\System\DocumentType;
use App\Models\System\Role;
use App\Models\User;
use App\Services\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Services\PDFService;
use Illuminate\Support\Facades\Log;

class BulletinService extends Service
{
    protected $model, $service;
    public function __construct(Bulletin $model, PDFService $service)
    {
        parent::__construct($model);
        $this->service = $service;
        $this->model = $model;
    }

    public function getAllData($request)
    {
        $user = authUser();
        $userId = $user->id;

        $superAdminRole = Role::where('slug', 'super_admin')->first();

        $query = $this->query();

        if ($superAdminRole && $user->role_id == $superAdminRole->id) {
        } else {
            $documentTypeIds = DocumentType::where('user_id', $userId)->pluck('id');

            $query = Bulletin::whereIn('document_type_id', $documentTypeIds);
        }

        if ($request->filled('keyword')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'LIKE', '%' . $request->keyword . '%');
            });
        }

        // Filter by Bulletin Type
        if ($request->filled('bulletin_type')) {
            $query->where('document_type_id', $request->bulletin_type);
        }

        // Filter by Created By (User)
        if ($request->filled('created_by')) {
            $query->where('created_by', $request->created_by);
        }

        return $query->orderBy('created_at', 'DESC')->paginate(PAGINATE);
    }

    public function indexPageData(Request $request)
    {
        return [
            'items' => $this->getAllData($request),
            'bulletinTypes' => DocumentType::where('is_bulletin', true)->orWhere('slug', 'bulletin')->pluck('title', 'id'),
            // 'bulletinTypes' => DocumentType::where('slug', 'bulletin')->pluck('title', 'id'),
            'users' => User::pluck('name', 'id'),
        ];
    }


    private function getUserSpecificData($userId, Request $request)
    {
        return DocumentType::where('user_id', $userId)->orderBy('created_at', 'DESC')->get();
    }

    public function createPageData($request)
    {
        $userId = authUser();
        $id =  authUser()->id;
        $superAdminRole = Role::where('slug', 'super_admin')->first();
        $userRole = $superAdminRole->id;
        $isSuperAdmin = $userId->role_id;

        if ($userId->role_id == $userRole) {
            $bulletinType = DocumentType::where('is_bulletin', 1)->get();
        } else {
            $bulletinType = DocumentType::where('is_bulletin', 1)
                ->where('user_id', $id)
                ->get();
        }
        return [
            'status' => $this->status(),
            'bulletinType' => $bulletinType->pluck('title', 'id'),
            'isSuperAdmin' => $isSuperAdmin,
            'superAdminRole' => $superAdminRole,
            'userRole' => $userRole,
            'id' => $id
        ];
    }

    public function store($request)
    {
        $validatedData = $request->validate([
            'title' => 'required|array',
            'title.eng' => 'required|string|max:255',
            'title.np' => 'nullable|string|max:255',
            'rank' => 'nullable|integer',
            'document_type_id' => 'nullable',
            'description' => 'nullable|string',
            'status' => 'nullable|boolean',
            'published_date' => 'nullable',
            'is_special' => 'nullable|boolean',
        ]);

        $model = null;
        DB::transaction(function () use ($validatedData, &$model) {
            $data = $validatedData;
            $user = authUser();
            $userId = $user->id;

            Log::info('Authenticated User: ', ['user_id' => $userId]);

            $superAdminRole = Role::where('slug', 'super_admin')->first();

            if ($superAdminRole && $user->role_id == $superAdminRole->id) {
                $data['document_type_id'] = DocumentType::where('slug', 'bulletin')->pluck('id')->first();
            } else {
                $data['document_type_id'] = DocumentType::where('user_id', $userId)->pluck('id')->first();
            }

            $data['created_by'] = $userId;

            $model = $this->model->create($data);

            // if (!empty($data['description'])) {
            //     $this->generateAndUploadPdf($data['description'], 'uploads/' . 'Bulletins', $model);
            // }
        });
        if ($request->document) {
            $this->uploadPdf($request->document, 'uploads/' . $request->folder, $model);
        }
    }

    public function bulletinTemplate()
    {
        return view('frontend.agro-bulletin.bulletinTemplate');
    }


    public function generateAndUploadPdf($description, $folder, $model)
    {
        try {
            $this->service->generatePDFFromView('pdf.template', ['description' => $description], $model);
        } catch (\Exception $e) {
            Log::error('PDF generation error: ' . $e->getMessage());
        }
        // try {
        //     $this->service->generatePdf('pdf.template', ['description' => $description], $model);
        // } catch (\Exception $e) {
        //     Log::error('PDF generation error: ' . $e->getMessage());
        // }
    }


    public function getItemById($id)
    {
        return Bulletin::where('id', $id)->first();
    }


    public function editPageData($id)
    {
        $userId = authUser();
        $Uid =  authUser()->id;
        $superAdminRole = Role::where('slug', 'super_admin')->first();
        $userRole = $superAdminRole->id;
        $isSuperAdmin = $userId->role_id == $userRole;
        $user = authUser();
        $userId = $user->id;

        $data = $this->getItemById($id);
        // dd($data['document_type_id']);
        if ($userId == $userRole) {
            $bulletinType = DocumentType::where('is_bulletin', 1)->get();
        } else {
            $bulletinType = DocumentType::where('is_bulletin', 1)
                ->where('user_id', $userId)
                ->get();
        }

        return [
            'item' => $this->getItemById($id),
            'status' => $this->status(),
            'bulletinType' => $bulletinType->pluck('title', 'id'),
            'isSuperAdmin' => $isSuperAdmin,
            'superAdminRole' => $superAdminRole,
            'userRole' => $userRole,
            'id' => $Uid
        ];
    }
}
