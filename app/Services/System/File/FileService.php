<?php

namespace App\Services\System\File;

use App\Http\Traits\ActivityLogTrait;
use App\Http\Traits\FileTrait;
use App\Models\System\DocumentType;
use App\Models\System\File;
use App\Services\Service;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File as FacadesFile;

class FileService extends Service
{

    protected $documentType;
    public function __construct(File $model, DocumentType $documentType)
    {
        parent::__construct($model);
        $this->documentType = $documentType;
    }


    public function editPageData($id)
    {
        return  [
            'item' => $this->getItemById($id),
            'status' => $this->status()
        ];
    }

    public function update($request, $id)
    {


        DB::transaction(function () use ($request, $id) {
            $data = $request->except('_token');
            $data['updated_by'] = authUser()->id;
            $update = $this->getItemById($id);
            $fileData = [
                'file' => $request->cropped_image,
                'model' => $update,
            ];
            $this->updateBase64Image($fileData);
            $update->update($data);
        });
    }


    public function delete($moduleName = null, $id)
    {
        DB::transaction(function () use ($id) {
            $data = $this->getItemById($id);
            if (FacadesFile::exists($data['path'])) {
                FacadesFile::delete($data['path']);
            }
            $data->delete();
        });
    }
}
