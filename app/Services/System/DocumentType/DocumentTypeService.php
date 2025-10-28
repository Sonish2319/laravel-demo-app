<?php

namespace App\Services\System\DocumentType;

use App\Models\System\DocumentType;
use App\Models\System\Menu;
use App\Models\User;
use App\Services\Service;
use Illuminate\Support\Facades\DB;

class DocumentTypeService extends Service
{
    public function __construct(DocumentType $model)
    {
        parent::__construct($model);
    }

    public function getAllData($request)
    {
        $query = $this->query();

        if ($request->filled('keyword')) {
            $query->where('title', 'LIKE', '%' . $request->keyword . '%')->orWhere('href', 'LIKE', '%' . $request->keyword . '%');
        }
        if (isset($request->parent_id)) {
            $query->where('parent_id', $request->parent_id);
        } else {
            $query->whereNull('parent_id');
        }
        $query->where('slug', '!=', 'bulletin')->where('is_bulletin', false);

        return $query->orderBy('updated_at', 'DESC')->paginate(PAGINATE);
    }

    public function createPageData($request)
    {

        $parentDocumentType = DocumentType::whereNull('parent_id')
            ->where('slug', '!=', 'bulletin')
            ->get();

        return [
            'status' => $this->status(),
            'parentDocumentType' => $parentDocumentType->pluck('title', 'id'),
        ];
    }

    // public function editPageData($id)
    // {
    //     $parentDocumentType = DocumentType::whereNull('parent_id')
    //         ->where('slug', '!=', 'bulletin')
    //         ->get();
    //     return [
    //         'item' => $this->getItemById($id),
    //         'status' => $this->status(),
    //         'parentDocumentType' => $parentDocumentType->pluck('title', 'id'),
    //     ];
    // }


    // public function store($request)
    // {
    //     DB::transaction(function () use ($request) {
    //         $data = $request->except('_token');
    //         if (isset($data['title']) && is_array($data['title'])) {
    //             $data['title'] = json_encode($data['title']);
    //         }
    //         $data['slug'] = generateSlug($data['title']);
    //         $model = $this->model->create($data);
    //     });
    // }


    // public function update($request, $id)
    // {
    //     DB::transaction(function () use ($request, $id) {
    //         $data = $request->except('_token');
    //         $data['updated_by'] = authUser()->id;
    //         $data['slug'] = generateSlug($data['title']);
    //         $update = $this->getItemById($id);
    //         if ($request->cropped_photo) {
    //             $fileData = [
    //                 'file' => $request->cropped_photo,
    //                 'model' => $update,
    //                 'path' => 'uploads/' . $request->folder,
    //             ];
    //             $this->updateBase64Image($fileData);
    //         }
    //         $update->update($data);
    //     });
    // }


    public function getSubDocumentType($request)
    {
        return $this->model->where('parent_id', $request->parentId)->get();
    }

    // Store a new DocumentType
    public function store($request)
    {
        DB::transaction(function () use ($request) {
            $data = $request->except('_token');

            // Generate a slug from the title
            $data['slug'] = generateSlug($data['title']['eng']);

            // Handle title as JSON if it's an array

            if (isset($data['title']) && is_array($data['title'])) {
                $data['title'] = json_encode($data['title']);
            }


            // Create the document type record
            $model = $this->model->create($data);

            $parentMenu = Menu::where('slug', 'publication')->first();
            if ($parentMenu) {
                Menu::create([
                    'title' => $model->title,
                    'slug' => $model->slug,
                    'url' => '/publication' . '/' . $model->slug,
                    'parent_id' => $parentMenu->id,
                    'created_by' => authUser()->id,
                    'is_active' => true,
                ]);
            }
        });
    }

    // Edit the page data for a specific DocumentType
    public function editPageData($id)
    {
        // Fetch the document type data
        $documentType = $this->getItemById($id);

        // Fetch users who are not assigned
        $assignedUserIds = DocumentType::whereNotNull('user_id')->pluck('user_id')->toArray();
        $users = User::where('status', true)
            ->where('id', '!=', 1)
            ->whereNotIn('id', $assignedUserIds)
            ->get();

        return [
            'item' => $documentType,
            'status' => $this->status(),
            'users' => $users->pluck('name', 'id'),
        ];
    }

    // Update an existing DocumentType
    public function update($request, $id)
    {
        DB::transaction(function () use ($request, $id) {
            $data = $request->except('_token');
            $data['updated_by'] = authUser()->id;
            $data['user_id'] = $request->user_id;
            $data['slug'] = generateSlug($data['title']['eng']);
            $data['is_bulletin'] = false;

            $existingSlug = Menu::where('slug', $data['slug'])->exists();
            if ($existingSlug) {
                $data['slug'] = $data['slug'] . '-' . time();
            }

            if (isset($data['title']) && is_array($data['title'])) {
                $data['title'] = json_encode($data['title']);
            }

            $update = $this->getItemById($id);
            if (!$update) {
                throw new \Exception("Record not found.");
            }

            // Store the old slug before updating
            $oldSlug = $update->slug;

            // Update the document type
            $update->update($data);

            // Check if a menu exists with the old slug
            $menu = Menu::where('slug', $oldSlug)->first();
            if ($menu) {
                $menu->update([
                    'title' => $update->title,
                    'slug' => $data['slug'],  // Updated slug here
                    'url' => '/publication/' . $data['slug'], // Updated URL with the new slug
                    'updated_by' => authUser()->id,
                ]);
            } else {
                // If the menu does not exist, create a new one under 'publication'
                $parentMenu = Menu::where('slug', 'publication')->first();
                if ($parentMenu) {
                    Menu::create([
                        'title' => $update->title,
                        'slug' => $data['slug'],  // Use the updated slug here
                        'url' => '/publication/' . $data['slug'], // URL with the new slug
                        'parent_id' => $parentMenu->id,
                        'created_by' => authUser()->id,
                        'is_active' => true,
                    ]);
                }
            }
        });
    }

    // Delete a DocumentType
    public function delete($request, $id)
    {
        // Check if this document type is associated with any records before deleting
        $hasRelatedRecords = DB::table('bulletins')->where('document_type_id', $id)->exists();
        if ($hasRelatedRecords) {
            return back()->with('danger', 'Cannot delete. Related records exist in bulletin.');
        }

        DB::transaction(function () use ($id) {
            // Fetch the document type and its associated menu
            $documentType = $this->getItemById($id);
            $menuSlug = $documentType->slug;
            $menuId = DB::table('menus')->where('slug', $menuSlug)->pluck('id')->first();

            // Delete the associated menu if it exists
            if ($menuId) {
                $menuData = Menu::find($menuId);
                $menuData->delete();
            }

            // Delete the document type record
            $documentType->delete();
        });

        return back()->with('success', 'DocumentType deleted successfully.');
    }
}
