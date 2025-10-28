<?php

namespace App\Services\System\Link;

use App\Models\System\Link;
use App\Models\System\Menu;
use App\Services\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;


class LinkService extends Service
{

    public function __construct(Link $model)
    {
        parent::__construct($model);
    }

    public function indexPageData(Request $request)
    {
        $menu = Menu::where('status', true)->get();

        return  [
            'items' => $this->getAllData($request),
            'menu' => $menu->pluck('title', 'id'),
        ];
    }

    public function createPageData($request)
    {
        $menu = Menu::where('status', true)->get();
        return  [
            'items' => $this->getAllData($request),
            'menu' => $menu->pluck('title', 'id'),
            'status' => $this->status(),
        ];
    }


    public function editPageData($id)
    {
        $menu = Menu::where('status', true)->get();

        return [
            'item' => $this->getItemById($id),
            'menu' => $menu->pluck('title', 'id'),
            'status' => $this->status()
        ];
    }


    public function getAllData($request)
    {
        $query = $this->query();

        if ($request->filled('keyword')) {
            $query->where('name.eng', 'LIKE', '%' . $request->keyword . '%')->orWhere('position', 'LIKE', '%' . $request->keyword . '%');
        }

        if (authUser()->role->slug == 'super_admin') {
            return $query->orderBy('updated_at', 'DESC')->paginate(PAGINATE);
        }

        return $query->orderBy('updated_at', 'DESC')->paginate(PAGINATE);
    }

    public function store($request)
    {

        DB::transaction(function () use ($request) {
            $data = $request->except('_token');
            // dd($data);
            // if (isset($data['title']) && is_array($data['title'])) {
            //     $data['title'] = json_encode($data['title']);
            // }
            if (isset($data['menu_id'])) {
                $menu = Menu::where('id', $data['menu_id'])->value('url');
                $data['url'] = $menu;
            }


            $model = $this->model->create($data);
        });
    }
}
