<?php

namespace App\Services\System\PreviousEd;

use App\Models\System\Designation;
use App\Models\System\Position;
use App\Models\System\Staff;
use App\Services\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PreviousEdService extends Service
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

        $query = $query->where('is_an_ed', true);

        return $query->orderBy('updated_at', 'DESC')->paginate(PAGINATE);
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

            if ($request->input('sync_nepali_description') === 'yes') {
                $data['description_np'] = $request->input('description_eng');
            }
            $data['joined_date'] = dates($request->joined_date);
            $data['exited_date'] = $request->exited_date ? dates($request->exited_date) : null;
            $data['is_an_ed'] = true;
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


    public function update($request, $id)
    {
        DB::transaction(function () use ($request, $id) {
            $data = $request->except('_token');
            $data['updated_by'] = authUser()->id;
            $data['joined_date'] = dates($request->joined_date);
            $data['exited_date'] = $request->exited_date ? dates($request->exited_date) : null;
            $data['is_an_ed'] = true;
            if ($request->input('sync_nepali_description') === 'yes') {
                $data['description_np'] = $request->input('description_eng');
            }
            $update = $this->getItemById($id);
            if ($request->cropped_photo) {
                $fileData = [
                    'file' => $request->cropped_photo,
                    'model' => $update,
                    'path' => 'uploads/' . $request->folder,
                ];
                $this->updateBase64Image($fileData);
            }
            $update->update($data);
        });
    }
}
