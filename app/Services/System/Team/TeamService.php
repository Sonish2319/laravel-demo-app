<?php

namespace App\Services\System\Team;

use App\Models\System\Team;
use App\Services\Service;
use Illuminate\Support\Facades\DB;

class TeamService extends Service
{

    public function __construct(Team $model)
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
            $data = $query->orderBy('rank', 'ASC')->paginate(PAGINATE);
        } else {
            $data = $query->orderBy('rank', 'ASC')->paginate(PAGINATE);
        }
        return $data;
    }


    public function store($request)
    {

        DB::transaction(function () use ($request) {
            $data = $request->except('_token');

            if (isset($data['interest'])) {
                $interestArray = array_map('trim', explode(',', $data['interest']));
                $data['interest'] = json_encode($interestArray);
            }
            // dd($data['interest']);

            if (isset($data['title']) && is_array($data['title'])) {
                $data['title'] = json_encode($data['title']);
            }
            $data['created_by'] = authUser()->id;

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
            if ($request->image) {
                $this->storeImage($request->image, 'uploads/' . $request->folder, $model);
            }
        });
    }


    public function editPageData($id)
    {

        return [
            'item' => $this->getItemById($id),
            'status' => $this->status(),
        ];
    }
}
