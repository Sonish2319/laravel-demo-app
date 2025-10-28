<?php

namespace App\Services\System\Staff;

use App\Models\System\Designation;
use App\Models\System\Position;
use App\Models\System\Staff;
use App\Services\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StaffService extends Service
{

    public function __construct(Staff $model)
    {
        parent::__construct($model);
    }


    public function getAllData($request)
    {
        $query = $this->query();

        if ($request->filled('keyword')) {
            $keyword = strtolower($request->keyword);

            $query->where(function ($query) use ($keyword) {
                $query->whereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.eng"))) LIKE ?', ["%{$keyword}%"])
                    ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.np"))) LIKE ?', ["%{$keyword}%"]);
            });
        }

        if (authUser()->role->slug == 'super_admin') {
            return $query->where('is_an_ed', 0)->orderBy('rank', 'ASC')->paginate(PAGINATE);
        }

        return $query->orderBy('rank', 'ASC')->paginate(PAGINATE);
    }

    public function indexPageData(Request $request)
    {
        $position = Position::get();
        $designation = Designation::get();

        return  [
            'items' => $this->getAllData($request),
            'position' => $position->pluck('title', 'id'),
            'designation' => $designation->pluck('title', 'id')
        ];
    }

    public function createPageData($request)
    {
        $position = Position::get()->pluck('title', 'id');
        $designation = Designation::get()->pluck('title', 'id');

        return [
            'status' => $this->status(),
            'position' => $position,
            'designation' => $designation
        ];
    }

    public function editPageData($id)
    {
        $position = Position::get()->pluck('title', 'id');
        $designation = Designation::get()->pluck('title', 'id');
        return [
            'item' => $this->getItemById($id),
            'status' => $this->status(),
            'position' => $position,
            'designation' => $designation
        ];
    }

    public function store($request)
    {
        DB::transaction(function () use ($request) {
            $data = $request->except('_token');
            // $data['joined_date'] = dates($request->joined_date);
            // $data['exited_date'] = dates($request->exited_date);
            // Sync Nepali Description if "yes" is selected
            if ($request->input('sync_nepali_description') === 'yes') {
                $data['description_np'] = $request->input('description_eng');
            }
            $model = $this->model->create($data);
            if ($request->cropped_photo) {
                $fileData = [
                    'file' => $request->cropped_photo,
                    'model' => $model,
                    'path' => 'uploads/' . $request->folder,
                ];
                $this->storeBase64Image($fileData);
            }
        });
    }
}
