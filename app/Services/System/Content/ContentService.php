<?php

namespace App\Services\System\Content;

use App\Models\System\Content;
use App\Models\System\Menu;
use App\Services\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContentService extends Service
{
    public function __construct(Content $model)
    {
        parent::__construct($model);
    }


    public function getAllData($request)
    {

        $query = $this->query();


        if ($request->filled('keyword')) {
            $keyword = strtolower($request->keyword);

            $query->where(function ($query) use ($keyword) {
                $query->whereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(title, "$.eng"))) LIKE ?', ["%{$keyword}%"])
                    ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(title, "$.np"))) LIKE ?', ["%{$keyword}%"]);
            });
        }

        if (authUser()->role->slug == 'super_admin') {
            return $query->orderBy('updated_at', 'DESC')->paginate(PAGINATE);
        }

        return $query->orderBy('updated_at', 'DESC')->paginate(PAGINATE);
    }

    public function indexPageData(Request $request)
    {
        $menu = Menu::whereIn('slug', ['introduction', 'mandates', 'citizen-charter', 'climate-atlas'])->get();

        return  [
            'items' => $this->getAllData($request),
            'menu' => $menu->pluck('title', 'id'),
        ];
    }

    // public function createPageData($request)
    // {
    //     $menu = Menu::whereIn('slug', ['introduction', 'mandates', 'citizen-charter', 'atlas'])->get();
    //     return  [
    //         'items' => $this->getAllData($request),
    //         'menu' => $menu->pluck('title', 'id'),
    //         'status' => $this->status(),
    //     ];
    // }

    public function createPageData($request)
    {
        $createdMenuIds = DB::table('contents')->pluck('menu_id')->toArray();
        $menu = Menu::whereIn('slug', ['introduction', 'mandates', 'citizen-charter', 'climate-atlas'])
            ->whereNotIn('id', $createdMenuIds)
            ->get();

        return [
            'items' => $this->getAllData($request),
            'menu' => $menu->pluck('title', 'id'),
            'status' => $this->status(),
        ];
    }


    public function editPageData($id)
    {
        $menu = Menu::whereIn('slug', ['introduction', 'mandates', 'citizens-charter', 'climate-atlas'])->get();
        return  [
            'item' => $this->getItemById($id),
            'menu' => $menu->pluck('title', 'id'),
            'status' => $this->status(),
        ];
    }
}
