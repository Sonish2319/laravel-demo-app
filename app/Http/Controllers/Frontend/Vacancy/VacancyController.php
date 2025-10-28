<?php

namespace App\Http\Controllers\Frontend\Vacancy;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Frontend\Vacancy\VacancyService;
use App\Http\Requests\Frontend\ApplicationRequest;
use Exception;

class VacancyController extends Controller
{
    protected $service;

    public function __construct(VacancyService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $vacancies = $this->service->getVacancies($request);
        return view('frontend.vacancies.index', compact('vacancies'));
    }

    public function show($slug)
    {
        $vacancy = $this->service->getVacancyDetailBySlug($slug);
        $vacancy->remainingDays = $this->service->calculateRemainingDays($vacancy->due_date);
        return view('frontend.vacancies.show', compact('vacancy'));
    }

    public function applyVacancyForm($slug)
    {
        $vacancy = $this->service->getVacancyDetailBySlug($slug);
        $vacancy->remainingDays = $this->service->calculateRemainingDays($vacancy->due_date);
        return view('frontend.vacancies.apply', compact('vacancy'));
    }

    public function applyVacancy(ApplicationRequest $request)
    {

        $this->service->applyVacancy($request);
        flash()->options([
            'timeout' => 5000
        ])->addSuccess('Congratulations, You have successfully applied.');
        return redirect()->back();
    }

    public function showVacancy($id)
    {
        $vacancy = $this->service->getVacancyById($id);
        $vacancy->remainingDays = $this->service->calculateRemainingDays($vacancy->due_date);
        return view('frontend.vacancies.header', compact('vacancy'));
    }

    public function interestedApplicant($id)
    {
        return view('frontend.vacancies.apply');
    }
}
