<?php

namespace App\Services\System\BulletinType;

use App\Models\System\DocumentType;
use App\Models\System\Menu;
use App\Models\User;
use App\Services\Service;
use Illuminate\Support\Facades\DB;

class BulletinTypeService extends Service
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
        // if (isset($request->parent_id)) {
        //     $query->where('parent_id', $request->parent_id);
        // } else {
        //     $query->whereNull('parent_id');
        // }
        $query->where('slug', '!=', 'bulletin')->where('is_bulletin', true);

        return $query->orderBy('updated_at', 'DESC')->paginate(PAGINATE);
    }


    public function createPageData($request)
    {
        $assignedUserIds = DocumentType::whereNotNull('user_id')->pluck('user_id')->toArray();

        $users = User::where('status', true)
            ->where('id', '!=', '1')
            ->whereNotIn('id', $assignedUserIds)
            ->get();
        return [
            'status' => $this->status(),
            'users' => $users->pluck('name', 'id'),
        ];
    }


    // public function store($request)
    // {
    //     DB::transaction(function () use ($request) {
    //         $data = $request->except('_token');
    //         $data['created_by'] = authUser()->id;
    //         $data['slug'] = generateSlug($data['title']['eng']);
    //         $data['user_id'] = $request->user_id;
    //         if (isset($data['title']) && is_array($data['title'])) {
    //             $data['title'] = json_encode($data['title']);
    //         }
    //         $data['is_bulletin'] = true;
    //         $model = $this->model->create($data);
    //     });
    // }

    public function store($request)
    {
        DB::transaction(function () use ($request) {
            $data = $request->except('_token');
            $data['created_by'] = authUser()->id;
            $data['slug'] = generateSlug($data['title']['eng']);
            $data['user_id'] = $request->user_id;

            if (isset($data['title']) && is_array($data['title'])) {
                $data['title'] = json_encode($data['title']);
            }
            $data['is_bulletin'] = true;
            $model = $this->model->create($data);

            $parentMenu = Menu::where('slug', 'agro-met-bulletin')->first();
            if ($parentMenu) {
                Menu::create([
                    'title' => $model->title,
                    'slug' => $model->slug,
                    'url' => '/bulletin' . '/' . $model->slug,
                    'parent_id' => $parentMenu->id,
                    'created_by' => authUser()->id,
                    'is_active' => true,
                ]);
            }
        });
    }


    // public function editPageData($id)
    // {
    //     $assignedUserIds = DocumentType::whereNotNull('user_id')->pluck('user_id')->toArray();

    //     $users = User::where('status', true)
    //         ->where('id', '!=', '1')
    //         ->whereNotIn('id', $assignedUserIds)
    //         ->get();
    //     return [
    //         'item' => $this->getItemById($id),
    //         'status' => $this->status(),
    //         'users' => $users->pluck('name', 'id'),
    //     ];
    // }

    // public function update($request, $id)
    // {
    //     DB::transaction(function () use ($request, $id) {
    //         $data = $request->except('_token');
    //         // $data['parent_id'] =  DocumentType::where('slug', 'bulletin')->first()->id;
    //         $data['updated_by'] = authUser()->id;
    //         $data['user_id'] = $request->user_id;
    //         $data['slug'] = generateSlug($data['title']['eng']);
    //         $data['is_bulletin'] = true;
    //         $update = $this->getItemById($id);
    //         $update->update($data);
    //     });
    // }


    public function editPageData($id)
    {
        $assignedUserIds = DocumentType::whereNotNull('user_id')->pluck('user_id')->toArray();

        $users = User::where('status', true)
            ->where('id', '!=', 1)
            ->whereNotIn('id', $assignedUserIds)
            ->pluck('name', 'id');

        return [
            'item' => $this->getItemById($id),
            'status' => $this->status(),
            'users' => $users,
        ];
    }

    public function update($request, $id)
    {
        DB::transaction(function () use ($request, $id) {
            $data = $request->except('_token');
            $data['updated_by'] = authUser()->id;
            $data['user_id'] = $request->user_id;
            $data['slug'] = generateSlug($data['title']['eng']);
            $data['is_bulletin'] = true;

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
                    'url' => '/bulletin/' . $data['slug'], // Updated URL with the new slug
                    'updated_by' => authUser()->id,
                ]);
            } else {
                // If the menu does not exist, create a new one under 'agro-met-bulletin'
                $parentMenu = Menu::where('slug', 'agro-met-bulletin')->first();
                if ($parentMenu) {
                    Menu::create([
                        'title' => $update->title,
                        'slug' => $data['slug'],  // Use the updated slug here
                        'url' => '/bulletin/' . $data['slug'], // URL with the new slug
                        'parent_id' => $parentMenu->id,
                        'created_by' => authUser()->id,
                        'is_active' => true,
                    ]);
                }
            }
        });
    }


    public function delete($request, $id)
    {
        $hasBulletin = DB::table('bulletins')->where('document_type_id', $id)->exists();
        if ($hasBulletin) {
            // throw new \Exception("Cannot delete. Related records exist in bulletin_type or bulletin.");
            return back()->with('danger', 'Cannot delete. Related records exist in bulletin.');
        }
        DB::transaction(function () use ($id) {
            $bulletinSlug = DB::table('document_types')->where('id', $id)->pluck('slug')->first();
            // dd($bulletinSlug);

            $menuId = DB::table('menus')->where('slug', $bulletinSlug)->pluck('id')->first();
            $menuData = Menu::where('id',  $menuId)->first();
            // dd($menuData);
            $menuData->delete();

            $data = $this->getItemById($id);
            $data->delete();
        });

        // return back();
    }
}
