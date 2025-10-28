<?php

namespace App\Services\System\Designation;

use App\Models\System\Designation;
use App\Services\Service;


class DesignationService extends Service
{
    public function __construct(Designation $model)
    {
        parent::__construct($model);
    }
}
