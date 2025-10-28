<?php

namespace App\Http\View\Composers;

use App\Models\System\Link;
use App\Models\System\Visitor;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB as FacadesDB;
use MilanTarami\NepaliCalendar\Facades\NepaliCalendar;
use Carbon\Carbon;

class FooterViewComposer
{
    protected $link;

    public function __construct(Link $link)
    {
        $this->link = $link;
    }

    public function compose(View $view)
    {
        $data = [
            'important_link' => $this->link->where('status', true)->where('link_type', 'important_links')->get(),
            'other_link' => $this->link->where('status', true)->where('link_type', 'other_links')->get(),
            'social_link' => $this->link->where('status', true)->where('link_type', 'social_links')->get(),
            'lastUpdatedAt' => $this->getLatestUpdateTime(),
            'count' => Visitor::count(),
        ];
        $view->with($data);
    }

    public function getLatestUpdateTime()
    {
        try {
            $latestUpdate = FacadesDB::table('configs', 'contents', 'documents', 'galleries', 'projects', 'staffs', 'teams',)
                ->max('updated_at');
            $date = $latestUpdate ? Carbon::parse($latestUpdate)->format('Y-m-d') : null;
            if (app()->getLocale() === 'np') {
                return translate(NepaliCalendar::AD2BS($date));
            } else {
                return $date;
            }
        } catch (\Exception $e) {
            return null;
        }
    }
}
