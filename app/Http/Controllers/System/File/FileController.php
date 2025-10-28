<?php

namespace App\Http\Controllers\System\File;

use App\Http\Controllers\ResourceController;
use App\Models\System\File;
use App\Services\System\File\FileService;
use Illuminate\Http\Request;

class FileController extends ResourceController
{
    public $service;
    public function __construct(FileService $service)
    {
        $this->service = $service;
    }

    public function moduleName()
    {
        return 'files';
    }

    public function folderName()
    {
        return 'file';
    }

    public function destroy($id)
    {
        $this->service->delete($moduleName = null, $id);
        $this->toastMessage('delete');
        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        if (!empty($this->storeValidationRequest())) {
            $request = $this->storeValidationRequest();
        } else {
            $request = $this->defaultRequest();
        }
        $request = app()->make($request);
        $this->service->update($request, $id);
        $this->toastMessage('update');
        $data = $this->service->getItemById($id);
        return redirect()->route('galleries.show', $data->fileable_id);
    }

    public function toggleSlider(Request $request)
    {
        if ($request->badge_type == 'off') {
            $file = File::findOrFail($request->image_id);
            $file->update([
                'is_slider' => false,
            ]);
            return redirect()->back()->with('success', 'Slider description updated successfully!');
        } else {
            $request->validate([
                'image_id' => 'required|exists:files,id',
                'description_en' => 'nullable|string|max:255',
                'description_np' => 'nullable|string|max:255',
                'sub_description_en' => 'nullable|string|max:255',
                'sub_description_np' => 'nullable|string|max:255',
            ]);

            $file = File::findOrFail($request->image_id);
            $file->update([
                'description_en' => $request->description_en,
                'description_np' => $request->description_np,
                'sub_description_en' => $request->sub_description_en,
                'sub_description_np' => $request->sub_description_np,
                'is_slider' => true,
            ]);

            return redirect()->back()->with('success', 'Slider description updated successfully!');
        }
    }


    public function toggleGalleryNotice(Request $request)
    {
        $file = File::findOrFail($request->id);
        $data['published_date'] = dates($request['published_date']);
        $data['expiry_date'] = dates($request['expiry_date']);

        $file->update([
            'is_notice' =>  true,
            'published_date' => $data['published_date'],
            'expiry_date' => $data['expiry_date'],
        ]);
        return redirect()->back()->with('success', 'Gallery notice updated successfully!');
    }
}
