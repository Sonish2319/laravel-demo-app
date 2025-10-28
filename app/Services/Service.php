<?php

namespace App\Services;

use App\Http\Traits\FileTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class Service
{
    use FileTrait;

    protected $model;

    public function __construct($model)
    {
        $this->model = $model;
    }

    public function query()
    {
        return $this->model->query();
    }

    public function getAllData($request)
    {
        $hasRank = false;
        if (Schema::hasColumn($this->model->getTable(), 'rank')) {
            $query = $this->query();
            $hasRank = true;
        }
        $query = $this->query();

        if (isset($request->keyword)) {
            $query->where('title', 'LIKE',  '%' . $request->keyword . '%');
        }

        if ($hasRank) {
            return $query->orderBy('rank', 'ASC')->paginate(PAGINATE);
        } else {
            return $query->orderBy('updated_at', 'DESC')->paginate(PAGINATE);
        }
    }


    public function store($request)
    {
        DB::transaction(function () use ($request) {
            $data = $request->except('_token');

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


    public function update($request, $id)
    {
        DB::transaction(function () use ($request, $id) {
            $data = $request->except('_token');
            $data['updated_by'] = authUser()->id;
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

    public function getItemById($id)
    {
        return $this->model->where('id', $id)->first();
    }

    public function indexPageData(Request $request)
    {
        return  [
            'items' => $this->getAllData($request),
        ];
    }

    public function showPageData(Request $request, $id)
    {
        return  [
            'item' => $this->getItemById($id)
        ];
    }

    public function createPageData($request)
    {
        return [
            'status' => $this->status()
        ];
    }

    public function editPageData($id)
    {
        return [
            'item' => $this->getItemById($id),
            'status' => $this->status()
        ];
    }

    public function status()
    {
        return [
            ['value' => 1, 'label' => 'Active'],
            ['value' => 0, 'label' => 'Inactive'],
        ];
    }

    public function delete($request, $id)
    {
        DB::transaction(function () use ($request, $id) {
            $data = $this->getItemById($id);
            if (method_exists($data, 'files')) {
                foreach ($data->files()->get() as $file) {
                    if (File::exists($file->path . '/' . $file->title)) {
                        File::delete($file->path . '/' . $file->title);
                    }
                    $file->delete();
                }
            }
            $data->delete();
        });
    }
}
