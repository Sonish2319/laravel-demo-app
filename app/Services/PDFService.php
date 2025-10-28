<?php

namespace App\Services;

use App\Models\System\File;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use Barryvdh\Snappy\Facades\SnappyPdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\View;
use Mpdf\Config\FontVariables;
use PDF;

class PDFService
{
    public function generatePDFFromView($view, $data = [], $model)
    {
        $html = View::make($view, $data)->render();
        $defaultFontConfig = (new FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];
        $customFontData = array_merge($fontData, [
            'nepali' => [
                'R' => 'kalimati.ttf',
            ],
        ]);
        $fontDir = array_merge((new \Mpdf\Config\ConfigVariables())->getDefaults()['fontDir'], [
            public_path('fonts'),
        ]);
        $pdf = new Mpdf([
            'fontdata' => $customFontData,
            'default_font' => 'nepali',
            'fontDir' => $fontDir,
        ]);
        $pdf->WriteHTML($html);
        $fileName = 'bulletin_' . now()->format('Ymd_His') . '.pdf';
        $filePath = public_path('uploads/bulletins/' . $fileName);
        if (!is_dir(dirname($filePath))) {
            mkdir(dirname($filePath), 0755, true);
        }
        $pdf->Output($filePath, 'F');
        if ($model) {
            $this->savePdfToDatabase($fileName, 'uploads/bulletins', $model);
        }

        return response()->download($filePath)->deleteFileAfterSend(true);
    }

    public function savePdfToDatabase($fileName, $path, $model)
    {
        DB::transaction(function () use ($fileName, $path, $model) {
            try {
                $model->files()->create([
                    'title' => $fileName,
                    'path' => $path . '/' . $fileName,
                ]);
            } catch (\Exception $e) {
                Log::error('Error saving file to database: ' . $e->getMessage());
            }
        });
    }


    // public function generatePdf($data)
    // {
    //     $data = [
    //         'description' => 'नेपाल कृषि अनुसन्धान परिषद्, राष्ट्रिय कृषि वातावरण अनुसन्धान केन्द्रद्वारा जल तथा मौसम विज्ञान विभागसँगको सहयोगमा जारी मौसम बुलेटिन।'
    //     ];
    //     $pdf = FacadePdf::loadView('pdf.bulletin', $data);
    //     $fileName = 'bulletin_' . now()->format('Ymd_His') . '.pdf';
    //     $directory = public_path('uploads' . DIRECTORY_SEPARATOR . 'bulletins');
    //     if (!is_dir($directory)) {
    //         mkdir($directory, 0777, true);
    //     }
    //     $filePath = $directory . DIRECTORY_SEPARATOR . $fileName;
    //     try {
    //         $pdf->save($filePath);
    //         if (!file_exists($filePath)) {
    //             dd("Error: File was NOT saved at " . $filePath);
    //         }
    //     } catch (\Exception $e) {
    //         dd("PDF save failed: " . $e->getMessage());
    //     }
    //     return response()->download($filePath)->deleteFileAfterSend(true);
    // }


    // public function generatePDF()
    // {
    //     $data = ['message' => 'यो एक परीक्षण पाठ हो।'];
    //     $pdf = FacadePdf::loadView('pdf.bulletin', $data);
    //     $fileName = 'bulletin_' . now()->format('Ymd_His') . '.pdf';
    //     $directory = public_path('uploads' . DIRECTORY_SEPARATOR . 'bulletins');

    //     // Ensure directory exists
    //     if (!is_dir($directory)) {
    //         mkdir($directory, 0777, true);
    //     }

    //     $filePath = $directory . DIRECTORY_SEPARATOR . $fileName;

    //     try {
    //         $pdf->save($filePath);
    //         if (!file_exists($filePath)) {
    //             return response()->json(["error" => "File was NOT saved at " . $filePath]);
    //         }
    //     } catch (\Exception $e) {
    //         return response()->json(["error" => "PDF save failed: " . $e->getMessage()]);
    //     }
    //     dd($filePath);

    //     return response()->download($filePath);
    // }

    // public function generatePDF()
    // {

    //     \Log::info('Font Directory: ' . storage_path('fonts/'));
    //     \Log::info('Font Files: ' . implode(', ', scandir(storage_path('fonts/'))));

    //     $data = ['message' => 'यो एक परीक्षण पाठ हो।'];

    //     $pdf = FacadePdf::loadView('pdf.bulletin', $data)
    //         ->setOptions([
    //             'defaultFont' => 'Noto Sans Devanagari',
    //             'isRemoteEnabled' => true,
    //             'isHtml5ParserEnabled' => true,
    //             'debugCss' => false,
    //             'debugKeepTemp' => false,
    //         ]);

    //     // Set the font explicitly
    //     $pdf->setOption('defaultFont', 'Noto Sans Devanagari');

    //     $fileName = 'bulletin_' . now()->format('Ymd_His') . '.pdf';
    //     $directory = public_path('uploads' . DIRECTORY_SEPARATOR . 'bulletins');

    //     // Ensure directory exists
    //     if (!is_dir($directory)) {
    //         mkdir($directory, 0777, true);
    //     }

    //     $filePath = $directory . DIRECTORY_SEPARATOR . $fileName;

    //     try {
    //         $pdf->save($filePath);
    //         if (!file_exists($filePath)) {
    //             return response()->json(["error" => "File was NOT saved at " . $filePath]);
    //         }
    //     } catch (\Exception $e) {
    //         return response()->json(["error" => "PDF save failed: " . $e->getMessage()]);
    //     }
    //     dd($filePath);
    //     return response()->download($filePath);
    // }
}
