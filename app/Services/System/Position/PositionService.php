<?php

namespace App\Services\System\Position;

use App\Models\System\Position;
use App\Services\Service;
use Illuminate\Support\Facades\DB;



class PositionService extends Service
{
    public function __construct(Position $model)
    {
        parent::__construct($model);
    }

    public function store($request)
    {
        DB::transaction(function () use ($request) {
            $data = $request->except('_token');
            $data['slug'] = generateSlug($request->title['eng']);
            $this->model->create($data);
        });
    }
}
