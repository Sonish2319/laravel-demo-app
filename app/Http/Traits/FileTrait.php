<?php

namespace App\Http\Traits;

use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Spatie\PdfToImage\Pdf;

trait FileTrait
{
    public function storeImage($image, $path, $model)
    {
        $imageName = time() . '.' . $image->extension();

        if ($image->extension() == 'pdf') {
            $image  = new Pdf($image);
            $image->saveImage('test');
        } else {
            $image->move(public_path($path), $imageName);
        }

        $data = [
            'title' => $imageName,
            'path' => $path . '/' . $imageName
        ];

        $model->files()->create($data);
    }

    public function storeMultipleImages($images, $path, $model)
    {
        foreach ($images as $key => $image) {
            $imageName = time() . '-' . $key + 1  . '.' . $image->extension();
            $image->move(public_path($path), $imageName);
            $data = [
                'title' => $imageName,
                'path' => $path . '/' . $imageName,
                'is_feature' => true
            ];

            $model->files()->create($data);
        }
    }


    public function updateImage($image, $path, $model)
    {
        //Delete older File
        $filePath = public_path($path . '/' . $model->files()->value('title'));

        if (File::exists($filePath)) {
            File::delete($filePath);
        }

        //Create new File
        $imageName = time() . '.' . $image->extension();
        $image->move(public_path($path), $imageName);

        //Update File Name
        $oldImage = $model->files()->first();
        if ($oldImage) {
            $oldImage->update([
                'title' => $imageName
            ]);
        }
    }

    public function updateOrCreateImage($image, $path, $model)
    {
        if ($model->files()->exists()) {
            // Update existing image
            $this->updateImage($image, $path, $model);
        } else {
            // Create new image
            $this->storeImage($image, $path, $model);
        }
    }


    public function uploadPdf($image, $path, $model)
    {
        DB::transaction(function () use ($image, $path, $model) {

            $fileName = time() . '.' . $image->extension();
            $image->move(public_path($path), $fileName);
            try {
                $model->files()->create([
                    'title' => $fileName,
                    'path' => $path . '/' . $fileName
                ]);
            } catch (Exception $e) {
                dd($e->getMessage());
            }
        });
    }

    public function updatePdf($image, $path, $model)
    {
        DB::transaction(function () use ($image, $path, $model) {
            $currentFile = $model->files()->first();
            $fileName =  time() . '.' . $image->extension();
            $image->move(public_path($path), $fileName);
            try {
                if ($currentFile) {
                    $oldFilePath = public_path($currentFile->path);
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }

                    $currentFile->update([
                        'title' => $fileName,
                        'path' => $path . '/' . $fileName,
                    ]);
                } else {
                    $model->files()->create([
                        'title' => $fileName,
                        'path' => $path . '/' . $fileName,
                    ]);
                }
            } catch (Exception $e) {
                dd($e->getMessage());
            }
        });
    }


    public function deleteFile($path, $model)
    {
        $filePath = public_path($path . '/' . $model->files()->value('title'));
        if (File::exists($filePath)) {
            File::delete($filePath);
        }
    }


    public function storeBase64Image($fileData)
    {
        $imageExtension = explode('/', mime_content_type($fileData['file']))[1];
        $imageName = time() . '_' . uniqid() . '.' . $imageExtension;
        $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $fileData['file']));
        $uploadPath = public_path($fileData['path']);
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }
        file_put_contents($uploadPath . '/' . $imageName, $imageData);

        $data = [
            'title' => $imageName,
            'path' => $fileData['path'] . '/' . $imageName,
            'file_type' => $fileData['file_type'] ?? null
        ];

        return $fileData['model']->files()->create($data);
    }


    // public function updateBase64Image($fileData)
    // {

    //     if ($fileData['model']->files()->exists()) {
    //         $filePath = $fileData['model']->files()->value('path');

    //         if (File::exists($filePath)) {
    //             File::delete($filePath);
    //         }
    //         $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $fileData['file']));
    //         $uploadPath = public_path($filePath);
    //         file_put_contents($uploadPath, $imageData);
    //     } else {
    //         $this->storeBase64Image($fileData);
    //     }
    // }


    public function updateBase64Image($fileData)
    {
        $model = $fileData['model'];
        $base64Image = $fileData['file'];
        $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));


        // $filePath = method_exists($model, 'files') && $model->files()->exists()
        //     ? $model->files()->value('path')
        //     : $model->value('path');

        $filePath = method_exists($model, 'files') && $model->files()->exists()
            ? ($model->files()->value('path') ?? null)
            : (null);



        if ($filePath && File::exists($filePath)) {
            File::delete($filePath);
        }

        if (!$filePath) {
            return $this->storeBase64Image($fileData);
        }

        $uploadPath = public_path($filePath);
        file_put_contents($uploadPath, $imageData);
    }
}
