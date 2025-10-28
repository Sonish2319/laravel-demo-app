<?php

namespace App\Services\System\Menu;


use App\Models\System\Menu;
use App\Services\Service;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuService extends Service
{

    public function __construct(
        Menu $model,
    ) {
        parent::__construct($model);
    }

    public function getAllData($request)
    {

        $query = $this->query();

        if ($request->filled('keyword')) {
            $query->where(function ($query) use ($request) {
                $query->whereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(title, "$.eng"))) LIKE ?', ['%' . strtolower($request->keyword) . '%'])
                    ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(title, "$.np"))) LIKE ?', ['%' . strtolower($request->keyword) . '%']);
            });
        }

        if (isset($request->parent_id)) {
            $query->where('parent_id', $request->parent_id);
        } else {
            $query->whereNull('parent_id');
        }

        return $query->orderBy('rank', 'ASC')->paginate(PAGINATE);
    }



    public function indexPageData(Request $request)
    {
        return  [
            'items' => $this->getAllData($request),
        ];
    }

    public function createPageData($request)
    {
        $parentMenus = Menu::whereNull('parent_id')
            ->get();

        $subtitle = null;

        $sub_parentId = request()->query('parent_id');
        if ($sub_parentId !== null) {
            $subId = Menu::where('id', $sub_parentId)
                ->whereNotNull('parent_id')
                ->value('parent_id');

            if ($subId) {
                // Fetch a list of parent_id values
                $subtitle = Menu::whereNotNull('parent_id')
                    ->where('parent_id', $subId)
                    ->pluck('title', 'id');
            }
        }

        return [
            'status' => $this->status(),
            'parentMenus' => $subtitle ? $subtitle : $parentMenus->pluck('title', 'id'),
        ];
    }

    public function editPageData($id)
    {

        $parentMenus = Menu::whereNull('parent_id')
            ->get();

        return [
            'item' => $this->getItemById($id),
            'status' => $this->status(),
            'parentMenus' => $parentMenus->pluck('title', 'id'),
        ];
    }

    public function store($request)
    {
        try {
            $validatedData = $request->validate([
                'title.eng' => [
                    'required',
                    'max:255',
                    'regex:/^[a-zA-Z\s\-]+$/',
                ],
                'title.np' => [
                    'required',
                    'max:255',
                    // 'regex:/^[\p{Devanagari}\s\-]+$/u',
                ],
                'parent_id' => 'nullable|exists:menus,id',
                'status' => 'required',
                'url' => 'nullable',
                'rank' => 'nullable',

            ], [
                'title.eng.required' => 'The English title is required.',
                'title.eng.max' => 'The English title may not be greater than 255 characters.',
                'title.eng.regex' => 'The English title may only contain letters, spaces, and hyphens (-).',

                'title.np.required' => 'The Nepali title is required.',
                'title.np.max' => 'The Nepali title may not be greater than 255 characters.',
                'title.np.regex' => 'The Nepali title may only contain Nepali characters, spaces, and hyphens (-).',
            ]);
            $data = [
                'created_by' => authUser()->id,
                'slug' => generateSlug($validatedData['title']['eng']),
                'title' => ($validatedData['title']),
                'status' => $validatedData['status'],
                'parent_id' => $request->parent_id,
                'rank' => $request->rank,
            ];

            if ($request->parent_id == NULL) {
                $data['url'] = '/' . $data['slug'];
            } else {
                $integerParentId = (int) $request->parent_id;
                $menu = $this->model->where('id', $integerParentId)->first();
                $titleArray = is_string($menu->title) ? json_decode($menu->title, true) : $menu->title;
                $data['url'] = '/' . generateSlug($titleArray['eng']) . '/' . $data['slug'];
            }
            $data['title'] = json_encode($data['title']);
            $this->model->create($data);
        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }



    public function checkIfChildExists($id)
    {
        return $this->model->where('parent_id', $id)->first();
    }

    public function update($request, $id)
    {
        $data = $request->except('_token');
        $data['slug'] = generateSlug($data['title']['eng']);
        $data['updated_by'] = authUser()->id;
        $update = $this->getItemById($id);
        $update->update($data);
    }

    public function delete($moduleName = null, $id)
    {
        $data = $this->getItemById($id);
        $hasChildren = Menu::where('parent_id', $id)->exists();

        if ($hasChildren) {

            return back()->withErrors('Cannot delete this menu because it has child menus.');
        }
        if (method_exists($data, 'files') && $data->files()->exists()) {
            $this->deleteFile('uploads/' . $moduleName, $data);
        }
        $data->delete();
    }
}
