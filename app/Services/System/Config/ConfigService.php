<?php

namespace App\Services\System\Config;

use App\Http\Traits\FileTrait;
use App\Models\System\Config;
use App\Services\Service;
use Illuminate\Support\Facades\DB;

class ConfigService extends Service
{
    use FileTrait;
    public function __construct(Config $model)
    {
        parent::__construct($model);
    }

    public function getAllData($request)
    {
        $query = $this->query();

        if (isset($request->keyword)) {
            $query->where('label', 'ILIKE',  '%' . $request->keyword . '%');
        }
        return $query->orderBy('updated_at', 'DESC')->paginate(PAGINATE);
    }

    public function store($request)
    {
        DB::transaction(function () use ($request) {
            $data = $request->except('_token');
            if ($request->type === 'file') {
                $model = $this->model->create($data);
                if ($request->cropped_photo) {
                    $fileData = [
                        'file' => $request->cropped_photo,
                        'model' => $model,
                        'path' => 'uploads/' . $request->folder,
                    ];

                    $this->storeBase64Image($fileData);
                }
            } else {
                $this->model->create($data);
            }
        });
    }

    public function update($request, $id)
    {
        DB::transaction(function () use ($request, $id) {
            $data = $request->except('_token');
            $update = $this->getItemById($id);

            if ($request->cropped_photo) {
                $fileData = [
                    'file' => $request->cropped_photo,
                    'model' => $update,
                    'path' => 'uploads/' . $request->folder,
                ];
                $data['value'] = null;
                $this->updateBase64Image($fileData);
            }

            $data['updated_by'] = authUser()->id;
            $update->update($data);
        });
    }
}
