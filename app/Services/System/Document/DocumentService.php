<?php

namespace App\Services\System\Document;

use App\Models\System\Document;
use App\Models\System\DocumentType;
use App\Models\System\File;
use App\Services\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DocumentService extends Service
{
    public function __construct(Document $model)
    {
        parent::__construct($model);
    }

    public function getAllData($request)
    {
        $query = $this->query();
        if ($request->filled('keyword')) {
            $query->where('title', 'LIKE', '%' . $request->keyword . '%')->orWhere('href', 'LIKE', '%' . $request->keyword . '%');
        }

        $query->whereHas('documentType', function ($q) {
            $q->where('slug', '!=', 'bulletin');
        });

        $data = $query->with(['documentType', 'files'])->orderBy('is_marquee', 'DESC')->orderBy('updated_at', 'DESC')->paginate(10);

        $data->getCollection()->transform(function ($item) {
            $fileIds = $item->files->pluck('id');

            $item->file_ids = $fileIds;
            $item->file_details = File::whereIn('id', $fileIds)->get();

            return $item;
        });
        return $data;
        // return $query->with('documentType')->orderBy('updated_at', 'DESC')->paginate(10);
    }

    public function createPageData($request)
    {
        $document_types = DocumentType::whereNull('parent_id')
            ->where('slug', '!=', 'bulletin')
            ->where('is_bulletin', false)
            ->get();

        return [
            'status' => $this->status(),
            'document_types' => $document_types->pluck('title', 'id'),
        ];
    }

    public function editPageData($id)
    {
        $document_types = DocumentType::whereNull('parent_id')
            ->where('slug', '!=', 'bulletin')
            ->get();

        return [
            'item' => $this->getItemById($id),
            'status' => $this->status(),
            'document_types' => $document_types->pluck('title', 'id'),
        ];
    }

    public function store($request)
    {
        DB::transaction(function () use ($request) {
            $data = $request->except('_token');
            $data['created_by'] = authUser()->id;
            $model = $this->model->create($data);
            if ($request->document) {
                $this->uploadPdf($request->document, 'uploads/' . $request->folder, $model);
            }
        });
    }

    public function update($request, $id)
    {
        DB::transaction(function () use ($request, $id) {
            $data = $request->except('_token');
            $data['updated_by'] = authUser()->id;
            $model = $this->getItemById($id);
            $model->update($data);
            if (isset($data['document'])) {
                $this->updatePdf($request->document, 'uploads/' . $request->folder, $model);
            }
        });
    }


    public function toggleMarqueeStatus($request)
    {
        $model = $this->model->find($request->document_id);
        if ($request->action == 'no') {
            $model->update([
                'published_date' => null,
                'expiry_date' => null,
                'is_marquee' => $model->is_marquee ? false : true,
            ]);
        } else {
            $model->update([
                'published_date' => dates($request->marquee_published_date),
                'expiry_date' => dates($request->marquee_expiry_date),
                'is_marquee' => $model->is_marquee ? false : true,
            ]);
        }
    }


    public function toggleNoticeStatus(Request $request)
    {

        $files = File::where('fileable_id', $request->file_id)->get();

        if ($files->isEmpty()) {
            return redirect()->back()->with('error', 'No files found for the given ID.');
        }

        foreach ($files as $file) {
            if ($request->action == 'no') {

                $file->update([
                    'is_notice' => false,
                    'published_date' => null,
                    'expiry_date' => null,
                ]);
            } else {

                $file->update([
                    'is_notice' => true,
                    'published_date' => dates($request->notice_published_date),
                    'expiry_date' => dates($request->notice_expiry_date),
                ]);
            }
        }
    }
}
