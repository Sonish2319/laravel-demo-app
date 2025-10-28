<?php

namespace App\Services\System\Dashboard;

use App\Models\System\Category;
use App\Services\Service;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\System\Team;
use App\Models\System\Staff;
use App\Models\System\Project;
use App\Models\System\Document;

class DashboardService extends Service
{
    protected $applicant, $vacancy, $enquiry, $visitor, $users, $teams, $staffs, $projects, $documents;
    public function __construct(
        Category $model,
        User $users,
        Team $teams,
        Staff $staffs,
        Project $projects,
        Document $documents,
    ) {
        parent::__construct($model);
        $this->users = $users;
        $this->teams = $teams;
        $this->staffs = $staffs;
        $this->projects = $projects;
        $this->documents = $documents;
    }

    public function indexPageData(Request $request)
    {
        return  [
            'users' => $this->users->count(),
            'teams' => $this->teams->count(),
            'staffs' => $this->staffs->count(),
            'projects' => $this->projects->count(),
            'documents' => $this->documents->get()
        ];
    }
}
