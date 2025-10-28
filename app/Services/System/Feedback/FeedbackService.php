<?php

namespace App\Services\System\feedback;

use App\Models\System\Feedback;
use App\Services\Service;

class FeedbackService extends Service
{
    public function __construct(Feedback $feedback)
    {
        parent::__construct($feedback);
    }

    public function getAllData($request)
    {
        $query = $this->query();
        if (isset($request->keyword)) {
            $query->where('email', 'LIKE',  '%' . $request->keyword . '%')
            ->where('subject', 'LIKE',  '%' . $request->keyword . '%');
        }
        return $query->orderBy('updated_at', 'DESC')->paginate(paginate());
    }
}
