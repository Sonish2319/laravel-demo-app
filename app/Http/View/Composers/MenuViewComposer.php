<?php

namespace App\Http\View\Composers;

use App\Models\System\Menu;
use App\Services\System\Menu\MenuService;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB as FacadesDB;
use MilanTarami\NepaliCalendar\Facades\NepaliCalendar;

class MenuViewComposer
{
    protected $menuService;

    public function __construct(MenuService $menuService)
    {
        $this->menuService = $menuService;
    }

    public function compose(View $view)
    {
        $data = [
            'menus' => Menu::whereNull('parent_id')
                ->where('status', true)
                ->orderBy('rank', 'DESC')
                ->with(['children' => function ($query) {
                    $query->where('status', true);
                }])
                ->get(),
            'time' => $this->getDateTime()
        ];

        $view->with($data);
    }

    public function getDateTime()
    {
        $now = now();
        $nepaliMonths = [
            'बैशाख',
            'जेष्ठ',
            'आषाढ',
            'श्रावण',
            'भाद्र',
            'आश्विन',
            'कार्तिक',
            'मंसिर',
            'पौष',
            'माघ',
            'फाल्गुण',
            'चैत्र'
        ];

        if (app()->getLocale() === 'np') {
            $nepaliDate = NepaliCalendar::AD2BS($now->toDateString());
            [$year, $month, $day] = explode('-', $nepaliDate);
            $nepaliMonthName = $nepaliMonths[(int)$month - 1];
            return translate($year) . ' ' . $nepaliMonthName . ' ' . translate($day);
        }
    }
}
