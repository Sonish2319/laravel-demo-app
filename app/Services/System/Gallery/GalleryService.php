<?php

namespace App\Services\System\Gallery;

use App\Models\System\Gallery;
use App\Services\Service;
use Illuminate\Support\Facades\DB;

class GalleryService extends Service
{
    public function __construct(Gallery $model)
    {
        parent::__construct($model);
    }

    public function getAllData($request)
    {
        $query = $this->query();

        if ($request->filled('keyword')) {
            $query->where('title', 'LIKE', '%' . $request->keyword . '%')->orWhere('href', 'LIKE', '%' . $request->keyword . '%');
        }

        return $query->orderBy('updated_at', 'DESC')->paginate(PAGINATE);
    }

    public function createPageData($request)
    {

        return [
            'status' => $this->status(),
            'uploadTypes' => [
                ['value' => 1, 'label' => 'Multiple'],
                ['value' => 0, 'label' => 'Single'],
            ],
            'dataTypes' => [
                'photos' => ['value' => 1, 'label' => 'Photos'],
                'audio' => ['value' => 2, 'label' => 'Audio'],
                'video' => ['value' => 3, 'label' => 'Video'],
            ],

        ];
    }

    public function editPageData($id)
    {
        return [
            'item' => $this->getItemById($id),
            'status' => $this->status(),
            'uploadTypes' => [
                ['value' => 1, 'label' => 'Multiple'],
                ['value' => 0, 'label' => 'Single'],
            ],
            'dataTypes' => [
                'photos' => ['value' => 1, 'label' => 'Photos'],
                'audio' => ['value' => 2, 'label' => 'Audio'],
                'video' => ['value' => 3, 'label' => 'Video'],
            ],
        ];
    }


    public function store($request)
    {
        return DB::transaction(function () use ($request) {
            $data = $request->except('_token');

            if (isset($request->gallery_id)) {
                $model = $this->getItemById($request->gallery_id);
            } else {
                $data['created_by'] = authUser()->id;
                $data['data_type'] = $request->data_type;
                // dd($data);
                $model = $this->model->create($data);
            }

            //Uploading Image Function
            if ($request->data_type == 1) {
                if ($request->upload_type == 1) {
                    $this->storeMultipleImages($request->image, 'uploads/' . $request->folder, $model);
                } else {
                    foreach ($request->pictures as $picture) {
                        $fileData = [
                            'file' => $picture,
                            'path' => 'uploads/galleries',
                            'model' => $model,
                        ];
                        $this->storeBase64Image($fileData);
                    }
                }
            }
            return $model->id;
        });
    }
}
