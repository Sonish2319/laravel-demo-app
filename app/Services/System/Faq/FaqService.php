<?php

namespace App\Services\System\Faq;

use App\Models\System\Faq;
use Illuminate\Support\Facades\DB;
use App\Services\Service;


class FaqService extends Service
{

    public function __construct(Faq $model)
    {
        parent::__construct($model);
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
