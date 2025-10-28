<?php

namespace App\Services\System\Project;

use App\Models\System\Project;
use App\Services\Service;
use Illuminate\Support\Facades\DB;

class ProjectService extends Service
{

    public function __construct(Project $model)
    {
        parent::__construct($model);
    }


    public function createPageData($request)
    {
        return [
            'status' => $this->status(),
            'projectTypes' => [
                ['value' => 1, 'label' => 'Regular Project'],
                ['value' => 0, 'label' => 'Special Project'],
            ],
            'projectStatus' => [
                ['value' => 1, 'label' => 'Ongoing Project'],
                ['value' => 0, 'label' => 'Completed Project'],
            ]
        ];
    }

    public function store($request)
    {

        DB::transaction(function () use ($request) {
            $data = $request->except('_token');

            $data['start_date'] = dates($data['start_date']);
            if (isset($data['finish_date'])) {
                $data['finish_date'] = dates($data['finish_date']);
            }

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

    public function update($request, $id)
    {
        DB::transaction(function () use ($request, $id) {
            $data = $request->except('_token');
            $data['updated_by'] = authUser()->id;
            $update = $this->getItemById($id);

            $data['start_date'] = dates($data['start_date']);

            if ($request->input('sync_nepali_description') === 'yes') {
                $data['description_np'] = $request->input('description_eng');
            }

            if (isset($data['finish_date'])) {
                $data['finish_date'] = dates($data['finish_date']);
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

    public function editPageData($id)
    {
        return [
            'item' => $this->getItemById($id),
            'status' => $this->status(),

            'projectTypes' => [
                ['value' => 1, 'label' => 'Regular Project'],
                ['value' => 0, 'label' => 'Special Project'],
            ],
            'projectStatus' => [
                ['value' => 1, 'label' => 'Ongoing Project'],
                ['value' => 0, 'label' => 'Completed Project'],
            ]
        ];
    }
}
