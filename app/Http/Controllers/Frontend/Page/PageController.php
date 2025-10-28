<?php

namespace App\Http\Controllers\Frontend\Page;

use App\Http\Controllers\Controller;
use App\Models\System\Bulletin;
use App\Models\System\Content;
use App\Models\System\Document;
use App\Models\System\DocumentType;
use App\Models\System\Faq;
use App\Models\System\File;
use App\Models\System\Gallery;
use App\Models\System\Link;
use App\Models\System\Menu;
use App\Models\System\Position;
use App\Models\System\Project;
use App\Models\System\Staff;
use App\Models\System\Team;
use App\Models\System\Feedback;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\View;
use MilanTarami\NepaliCalendar\Facades\NepaliCalendar;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Mail;
use App\Mail\FeedbackMail;
use App\Models\System\Designation;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\Log;

class PageController extends Controller
{
    protected $content, $menu, $staff, $researchTeam, $project, $bulletin, $documentType, $documents, $position, $files, $gallery, $faq, $link, $feedback, $designation;

    public function __construct(
        Content $content,
        Menu $menu,
        Staff $staff,
        Team $researchTeam,
        Project $project,
        Bulletin $bulletin,
        DocumentType $documentType,
        Document $documents,
        Position $position,
        Gallery $gallery,
        File $files,
        Faq $faq,
        Link $link,
        Feedback $feedback,
        Designation $designation
    ) {
        $this->content = $content;
        $this->menu = $menu;
        $this->staff = $staff;
        $this->researchTeam = $researchTeam;
        $this->project = $project;
        $this->bulletin = $bulletin;
        $this->documentType = $documentType;
        $this->documents = $documents;
        $this->position = $position;
        $this->gallery = $gallery;
        $this->files = $files;
        $this->faq = $faq;
        $this->link = $link;
        $this->feedback = $feedback;
        $this->$designation = $designation;
    }

    public function render($path = null)
    {

        if (is_null($path)) {

            $aboutPageId = $this->menu->where('slug', 'introduction')->value('id');
            $bulletinId = $this->documentType->where('slug', 'bulletin')->value('id');
            $recruitmentId = $this->documentType->where('slug', 'recruitment')->value('id');
            $positionId = Designation::whereJsonContains('title->eng', 'Nodal Officer')->value('id');
            $informationOfficer = $this->staff->where('designation_id', $positionId)->value('id');
            $data = [
                'highlights' => $this->documents->with('documentType')
                    ->where('is_marquee', true)
                    ->where('status', true)
                    ->whereDate('published_date->eng', '<=', Carbon::today())
                    ->whereDate('expiry_date->eng', '>', Carbon::today())
                    ->get(),
                'sliders' => $this->files->where('is_slider', true)->get(),
                'gallery' => $this->gallery->where('status', true)->orderby('rank', 'ASC')->take(6)->get(),
                'about' => $this->content->where('status', true)->where('menu_id', $aboutPageId)->first(),
                'documentTypes' => $this->documentType->where('parent_id', null)->orderby('rank', 'ASC')->where('status', true)->where('is_bulletin', false)->where('id', '!=', $bulletinId)->where('id', '!=', $recruitmentId)->get(),
                'documents' => $this->documents->where('status', true)->get(),
                'bulletin' => $this->bulletin->where('status', true)->orderby('published_date', 'DESC')->where('document_type_id', $bulletinId)->get()->take(5),
                'data' => $this->staff->where('id', $informationOfficer)->where('status', true)->first(),
                'important_link' => $this->link->where('status', true)->where('link_type', 'important_links')->get(),
                'other_link' => $this->link->where('status', true)->where('link_type', 'other_links')->get(),
                'social_link' => $this->link->where('status', true)->where('link_type', 'social_links')->get(),
                'lastUpdatedAt' => $this->getLatestUpdateTime(),
                'pop_up' => $this->files->where('is_notice', true)->whereDate('published_date->eng', '<=', Carbon::today())
                    ->whereDate('expiry_date->eng', '>', Carbon::today())->take(3)->get(),
            ];
            // dd($data);
            return view('frontend.home.index', $data);
        }


        // $menu = Menu::where('slug', request()->segment(2))->first();
        // if ($menu) {
        //     if ($menu->parent && $menu->parent->slug === 'agro-met-bulletin') {
        //         $slug = $path;
        //         $slugId = DocumentType::where('slug', $slug)->pluck('id')->first();
        //         $bulletinData = $this->bulletin->where('status', true)->where('document_type_id', $slugId)->orderby('created_at', 'DESC')->get();
        //         return view('frontend.agro-bulletin.view', ['bulletinData' => $bulletinData, 'path' => $path]);
        //     }
        // }


        // if (request()->is('publication/news/*')) {
        //     $documentId = request()->id;
        //     $documentData = $this->documents->where('status', true)->find($documentId);
        //     if (!$documentData) {
        //         return response()->view('404');
        //     }
        //     return view('frontend.pdf', compact('documentData'));
        // }


        // if (request()->is('publication/press-release/*')) {
        //     $documentId = request()->id;
        //     $documentData = $this->documents->where('status', true)->find($documentId);
        //     if (!$documentData) {
        //         return response()->view('404');
        //     }
        //     return view('frontend.pdf', compact('documentData'));
        // }

        // if (request()->is('publication/notice/*')) {

        //     $documentId = request()->id;
        //     $documentData = $this->documents->where('status', true)->find($documentId);
        //     if (!$documentData) {
        //         return response()->view('404');
        //     }
        //     return view('frontend.pdf', compact('documentData'));
        // }




        if (request()->is('publication/*/*')) {
            $publicationType = request()->segment(2);
            $documentType = request()->segment(2);
            $slugId = DocumentType::where('slug', $documentType)->pluck('id')->first();
            $documentData = $this->documents->where('status', true)->where('document_type_id', $slugId)->where('id', request()->segment(3))->first();
            if ($documentData) {
                return view('frontend.pdf', compact('documentData'));
            }
        }

        $menu = Menu::where('slug', request()->segment(2))->first();

        if ($menu) {
            if ($menu->parent && $menu->parent->slug === 'agro-met-bulletin') {
                $data = $path;
                $slugId = DocumentType::where('slug', $data)->pluck('id')->first();
                $limit = 10;
                $bulletinData = $this->bulletin
                    ->where('status', true)
                    ->where('document_type_id', $slugId)
                    ->orderby('created_at', 'DESC')
                    ->paginate($limit);

                return view('frontend.agro-bulletin.view', [
                    'bulletinData' => $bulletinData,
                    'data' => $data
                ]);
            }
        }

        $menu = Menu::where('slug', request()->segment(2))->first();

        if ($menu) {
            if ($menu->parent && $menu->parent->slug === 'publication') {
                $slug = str_replace('publication/', '', $path);
                $slugId = DocumentType::where('slug', $slug)->pluck('id')->first();
                $title = DocumentType::where('slug', $slug)->pluck('title')->first();
                $data = $slug;
                $limit = 10;
                $documentData = $this->documents
                    ->where('status', true)
                    ->where('document_type_id', $slugId)
                    ->orderby('created_at', 'DESC')
                    ->paginate($limit);

                return view('frontend.publication.view', [
                    'documentData' => $documentData,
                    'data' => $data,
                    'title' => $title
                ]);
            }
        }


        if (request()->is('about/faq')) {
            $aboutSlug = str_replace('about/', '', request()->path());
            $menu = $this->menu->where('status', true)->where('slug', 'faqs')->first();
            $data = $this->faq->where('status', true)->get();
            return view('frontend.faq.faq', compact('data', 'menu'));
        }

        if (request()->is('about/gallery/*')) {
            $aboutSlug = str_replace('about/', '', request()->path());
            $menu = $this->menu->where('status', true)->where('slug', $aboutSlug)->first();
            $id = request()->id;
            $viewPath = 'frontend.about.photos';
            $data = $this->gallery->where('status', true)->find($id);

            if (View::exists($viewPath)) {
                return view($viewPath, compact('data', 'menu'));
            }
            abort(404);
        }
        if (request()->is('about/*')) {
            $aboutSlug = str_replace('about/', '', request()->path());
            $menu = $this->menu->where('status', true)->where('slug', $aboutSlug)->first();

            $menuId = $this->menu->where('status', true)->where('slug', $aboutSlug)->value('id');
            $data = null;
            if ($aboutSlug === 'previous-chiefs') {
                $data = $this->staff->where('status', true)->where('is_an_ed', true)->orderby('joined_date', 'ASC')->get();
            } elseif ($aboutSlug === 'staffs') {
                $data = $this->staff->where('status', true)->where('is_an_ed', 0)->orderBy('rank', 'asc')->get();
            } elseif ($aboutSlug === 'gallery') {
                $page = (int) request()->query('page', 1);
                $limit = 8;

                $skip = ($page - 1) * $limit;

                $photos = $this->gallery->where('status', true)->where('data_type', 1)->skip($skip)->take($limit)->get();
                $audio = $this->gallery->where('status', true)->where('data_type', 2)->skip($skip)->take($limit)->get();
                $video = $this->gallery->where('status', true)->where('data_type', 3)->skip($skip)->take($limit)->get();

                $totalPhotos = $this->gallery->where('status', true)->where('data_type', 1)->count();
                $totalAudio = $this->gallery->where('status', true)->where('data_type', 2)->count();
                $totalVideo = $this->gallery->where('status', true)->where('data_type', 3)->count();
                $totalItems = $totalPhotos + $totalAudio + $totalVideo;

                $data = [
                    'photos' => $photos,
                    'audio' => $audio,
                    'video' => $video,
                    'totalItems' => $totalItems,
                    'currentPage' => $page,
                    'limit' => $limit,
                ];
            } else {
                $data = $this->content->where('status', true)->where('menu_id', $menuId)->first();
            }

            $viewPath = 'frontend.about.' . $aboutSlug;
            if (View::exists($viewPath)) {
                return view($viewPath, compact('data', 'menu'));
            }
            abort(404);
        }


        if (request()->is('team/*')) {
            $teamId = request()->route('id');
            $menu = $this->menu->where('status', true)->where('slug', 'research-team')->first();
            $memberData = $this->researchTeam->where('status', true)->orderBy('rank', 'ASC')->find($teamId);
            if (!$memberData) {
                abort(404, 'Team member not found');
            }
            return view('frontend.research_team.team', compact('memberData', 'menu'));
        }

        if (request()->is('projects/regular-project/project_desc/*')) {
            $projectId = request()->projectId;
            $projectData = $this->project->where('status', true)->find($projectId);
            if (!$projectData) {
                return response()->view('404');
            }
            return view('frontend.project.project_desc', compact('projectData'));
        }

        if (request()->is('projects/special-project/project_desc/*')) {
            $projectId = request()->projectId;
            $projectData = $this->project->where('project_type', false)->where('status', true)->find($projectId);
            if (!$projectData) {
                return response()->view('404');
            }
            return view('frontend.project.project_desc', compact('projectData'));
        }

        // if (request()->is('bulletin')) {
        //     $subDocumentType = $this->documentType->where('status', true)->where('slug', 'bulletin')->first();
        //     $documents = $this->bulletin->where('document_type_id', $subDocumentType->id)->where('status', true)->orderby('created_at', 'DESC')->get();
        //     return view('frontend.agro-bulletin.bulletin', compact('documents'));
        // }

        if (request()->is('bulletin')) {
            $subDocumentType = $this->documentType->where('status', true)->where('slug', 'bulletin')->first();

            $page = (int) request()->query('page', 1);
            $limit = 10;
            $skip = ($page - 1) * $limit;

            $documents = $this->bulletin
                ->where('document_type_id', $subDocumentType->id)
                ->where('status', true)
                ->orderby('created_at', 'DESC')
                ->skip($skip)
                ->take($limit)
                ->get();

            $totalDocuments = $this->bulletin
                ->where('document_type_id', $subDocumentType->id)
                ->where('status', true)
                ->count();

            return view('frontend.agro-bulletin.bulletin', [
                'documents' => $documents,
                'totalDocuments' => $totalDocuments,
                'currentPage' => $page,
                'limit' => $limit,
            ]);
        }



        if (request()->is('recruitment')) {
            $subDocumentType = $this->documentType->where('status', true)->where('slug', 'recruitment')->first();
            $documents = $this->documents->where('document_type_id', $subDocumentType->id)->where('status', true)->get();
            return view('frontend.recruitment.recruitment', compact('documents'));
        }


        if (request()->is('bulletin/pdf')) {
            return view('frontend.pdf');
        }


        if ($path === 'sitemap') {
            $menus = Menu::where('status', true)
                ->orderBy('rank', 'asc')
                ->get()
                ->groupBy('parent_id');

            $menuTree = $this->buildMenuTree($menus);
            return view('frontend.siteMap', compact('menuTree'));
        }


        if ($path === 'contact') {

            $menu = $this->menu->where('status', true)->where('url', '/contact')->first();

            $positionId = Designation::whereJsonContains('title->eng', 'Nodal Officer')->value('id');
            $informationOfficer = $this->staff->where('designation_id', $positionId)->value('id');

            $data = $this->staff->where('id', $informationOfficer)->where('status', true)->first();

            $viewPath = 'frontend.contact.contact';
            if (View::exists($viewPath)) {
                return view($viewPath, compact('data', 'menu'));
            }
            // abort(404);
            return response()->view('404');
        }


        if (request()->is('bulletin/*')) {
            $documentId = request()->id;
            $documentData = $this->bulletin->where('status', true)->find($documentId);
            // dd($documentData);
            if (!$documentData) {
                return response()->view('404');
            }
            return view('frontend.pdf', compact('documentData'));
        }




        $specialCases = [
            'projects/regular-project' => 'project.project_regular',
            'projects/regular-project/project_desc' => 'project.project_desc',

            'projects/special-project' => 'project.project_special',
            'projects/special-project/project_desc' => 'project.project_desc',

            'research-team' => 'research_team.research_team',
            'team' => 'research_team.team',

            'atlas' => 'atlas.atlas',

            'pdf' => 'pdf',

            'faq' => 'faq.faq',

            'contact' => 'contact.contact',

            'publication/news' => 'publication.news',
            'publication/news/pdf' => 'pdf',

            'publication/press-release' => 'publication.press-release',
            'publication/press-release/pdf' => 'pdf',

            'publication/notice' => 'publication.notices',
            'publication/notice/pdf' => 'pdf',
        ];

        if (array_key_exists($path, $specialCases)) {

            $viewPath = 'frontend.' . $specialCases[$path];

            if ($path === 'atlas') {

                $menu = $this->menu->where('status', true)->where('url', '/atlas')->first();
                $menuId = $this->menu->where('url', '/atlas')->where('status', true)->value('id');
                $atlasData = $this->content->where('menu_id', $menuId)->where('status', true)->orderBy('rank', 'asc')->first();
                if (View::exists($viewPath)) {
                    return view($viewPath, compact('atlasData', 'menu'));
                }
            }

            if ($path === 'research-team') {

                $menu = $this->menu->where('status', true)->where('slug', 'research-team')->first();

                $data = $this->researchTeam->where('status', true)->orderBy('rank', 'ASC')->get();
                if (View::exists($viewPath)) {
                    return view($viewPath, compact('data', 'menu'));
                }
            }

            if ($path === 'projects/regular-project') {
                $ongoingProjects = $this->project->where('status', true)->where('project_status', 1)->where('project_type', 1)->get();
                $completedProjects = $this->project->where('status', true)->where('project_status', 0)->where('project_type', 1)->get();
                if (View::exists($viewPath)) {
                    return view($viewPath, compact('ongoingProjects', 'completedProjects'));
                }
            }

            if ($path === 'projects/special-project') {
                $ongoingProjects = $this->project->where('status', true)->where('project_status', 1)->where('project_type', 0)->get();
                $completedProjects = $this->project->where('status', true)->where('project_status', 0)->where('project_type', 0)->get();
                if (View::exists($viewPath)) {
                    return view($viewPath, compact('ongoingProjects', 'completedProjects'));
                }
            }

            if (View::exists($viewPath)) {
                return view($viewPath);
            }

            // abort(404);
            return response()->view('404');
        }

        $viewPath = 'frontend.' . str_replace('/', '.', $path);

        if (View::exists($viewPath)) {
            return view($viewPath);
        }


        return response()->view('404');
    }


    public function download($id)
    {
        try {
            $document = Document::findOrFail($id);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            $document = Bulletin::findOrFail($id);
        }

        $filePath = $document->files()->value('path');
        $fileName = $document->title['eng'] . '.' . pathinfo($filePath, PATHINFO_EXTENSION);

        if (File::exists(public_path($filePath))) {
            if ($document instanceof Bulletin) {
                // Generate PDF with watermark
                $pdf = new Mpdf();
                $pdf->WriteHTML(file_get_contents(public_path($filePath))); // Load the document content
                $this->addWatermarkImage($pdf, 'original-narc.jpg'); // Add watermark
                return $pdf->Output($fileName, 'I'); // Output the PDF with watermark
            }

            return response()->download(public_path($filePath), $fileName);
        } else {
            return redirect()->back()->with('error', 'File not found.');
        }
    }

    public function addWatermarkImage($pdf, $imagePath)
    {
        $pdf->SetAlpha(0.1); // Set opacity
        $pdf->Image(public_path($imagePath), 0, 0, 210, 297, '', '', true, false); // Add watermark image
        $pdf->SetAlpha(1); // Reset opacity
    }


    private function buildMenuTree($menus, $parentId = null)
    {
        $tree = [];
        if (isset($menus[$parentId])) {
            foreach ($menus[$parentId] as $menu) {
                $tree[] = [
                    'id' => $menu->id,
                    'title' => $menu->title,
                    'url' => $menu->url,
                    'slug' => $menu->slug,
                    'children' => $this->buildMenuTree($menus, $menu->id),
                ];
            }
        }
        return $tree;
    }


    public function getLatestUpdateTime()
    {
        try {
            $latestUpdate = FacadesDB::table('configs', 'contents', 'documents', 'galleries', 'projects', 'staffs', 'teams',)
                ->max('updated_at');
            $date = $latestUpdate ? Carbon::parse($latestUpdate)->format('Y-m-d') : null;
            if (app()->getLocale() === 'np') {
                return NepaliCalendar::AD2BS($date);
            } else {
                return $date;
            }
        } catch (\Exception $e) {
            return null;
        }
    }


    public function searchGetResults()
    {
        $locale = app()->getLocale();
        $tables = FacadesDB::select('SHOW TABLES');
        if (request()->sort) {
            $searchKeyword = request()->search_from_selection;
            if (request()->sort == 'relevance') {
                $sortFrom = 'relevance';
            } elseif (request()->sort == 'date') {
                $sortFrom = 'date';
            } else {
                $sortFrom = 'normalsearch';
            }
        } else {
            $searchKeyword = request()->search;
            $sortFrom = 'normalsearch';
        }
        if ($locale == 'en') {
            $searchKeywordLower = strtolower($searchKeyword);
        } else {
            $searchKeywordLower = $searchKeyword;
        }


        // Get the list of table names
        $tableNames = array_map(function ($table) {
            return (array)$table;
        }, $tables);
        // Flatten the array to a simple list of table names
        $tableNames = array_map(function ($table) {
            return reset($table); // Get the first value of the array (the table name)
        }, $tableNames);
        // Define the tables you want to exclude
        $except = ['activity_log', 'cache', 'cache_logs', 'configs', 'cache_locks', 'login_logs', 'migrations', 'permission_role', 'sessions', 'translations', 'visitors'];

        // Filter out the tables you want to exclude
        $tablesToUse = array_diff($tableNames, $except);
        $results = [];
        $databaseName = env('DB_DATABASE');
        $columns = ['title', 'description', 'name'];
        $tablesToUse = ['contents', 'designations', 'documents', 'faqs', 'galleries', 'menus', 'positions', 'projects', 'staffs', 'teams'];
        // Loop through each table

        foreach ($tablesToUse as $table) {
            $tableName = $table;
            // Get columns for each table
            $existingColumns = Schema::getColumnListing($tableName); // Get columns from the table
            $resultColumns = array_intersect($existingColumns, $columns);
            $matches = FacadesDB::table($tableName)
                ->where(function ($query) use ($searchKeyword, $tableName, $locale, $searchKeywordLower) {
                    if (Schema::hasColumn($tableName, 'status')) {
                        $query = $query->where('status', 1);
                    }
                    if (Schema::hasColumn($tableName, 'name')) {
                        if ($locale == 'en') {
                            $query->where(FacadesDB::raw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, '$.eng')))"), 'LIKE', "%{$searchKeywordLower}%");
                        } elseif ($locale == 'np') {
                            $query->where(FacadesDB::raw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, '$.np')))"), 'LIKE', "%{$searchKeywordLower}%");
                        }
                    }
                    if (Schema::hasColumn($tableName, 'title')) {
                        if ($locale == 'en') {
                            $query->where(FacadesDB::raw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(title, '$.eng')))"), 'LIKE', "%{$searchKeywordLower}%");
                        } elseif ($locale == 'np') {
                            $query->where(FacadesDB::raw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(title, '$.np')))"), 'LIKE', "%{$searchKeywordLower}%");
                        }
                    }
                    if (Schema::hasColumn($tableName, 'description')) {
                        $query = $query->orWhere('description', 'LIKE', '%' . $searchKeywordLower . '%');
                    }
                });
            if (request()->sort == 'date') {
                $matches = $matches->orderBy('updated_at', 'desc')->get();
            } else {
                $matches = $matches->get();
            }

            if ($tableName == 'documents') {
                foreach ($matches as $myKey => $match) {
                    $matches[$myKey] = Document::with('documentType')->find($match->id);
                }
            }


            if ($tableName == 'contents') {
                foreach ($matches as $myKey => $match) {
                    $matches[$myKey] = Content::with('menu')->find($match->id);
                }
            }
            if ($tableName == 'menus') {
                foreach ($matches as $myKey => $match) {
                    $parentId = $match->id;
                    $children = Menu::where('parent_id', $parentId)->get();
                    if ($children) {
                        $matches[$myKey]->children = $children;
                    }
                }
            }

            // If there are matches, store the results
            if ($matches->isNotEmpty()) {
                $matches = searchResultLink($matches, $searchKeyword);
                $results[$tableName] = $matches;
            }
        }
        return view('frontend.search_results', compact('results', 'searchKeyword', 'sortFrom'));
    }

    public function getSearchDetails()
    {
        $searchKeyword = request()->search_keyword;
        $searchDetails = FacadesDB::table(request()->table_name)->where('id', request()->table_id)->first();
        return view('frontend.search_details', compact('searchKeyword', 'searchDetails'));
    }

    public function feedbackForm(Request $request)
    {
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'g-recaptcha-response' => 'required',
        ]);

        // dd($validatedData);
        $name = $validatedData['first_name'] . ' ' . $validatedData['last_name'];

        DB::beginTransaction();
        try {
            $feedback = $this->feedback->create($validatedData);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'An error occurred while saving your feedback. Please try again later.');
        }

        try {
            // Mail::to($validatedData['email'])->send(new FeedbackMail($name, $validatedData['subject']));
            Mail::to('env.narc@gmail.com')->send(new FeedbackMail($name, $validatedData['email'], $validatedData['subject'], $validatedData['message']));
            $feedback->update(['is_mail' => true]);
        } catch (\Exception $e) {
            Log::error("The bug is " . $e->getMessage());
            return redirect()->back()->with('error', 'Your feedback was saved, but the confirmation email could not be sent.');
        }

        return redirect()->back()->with('success', 'Thank you for your feedback! Your submission was successful.');
    }

    public function show()
    {

        $slug = request()->segment(2);
        $bulletinId = request()->segment(3);

        $menu = DocumentType::where('slug', $slug)->first();

        if (!$menu) {
            abort(404, "Document type not found");
        }

        $documentData = Bulletin::where('status', true)
            ->where('id', $bulletinId)
            ->first();
        // dd($documentData);
        if (!$documentData) {
            abort(404, "Document not found");
        }

        return view('frontend.agro-bulletin.bulletinTemplate', compact('documentData', 'slug'));
    }
}
