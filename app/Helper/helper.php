<?php

use Illuminate\Support\Str;
use App\Models\System\Config;
use App\Models\System\File;
use App\Models\System\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use MilanTarami\NepaliCalendar\Facades\NepaliCalendar;

// function getConfig($slug)
// {
//     if (authUser()) {

//         $configExists = Config::where(['slug' => $slug])->where('status', 1)->first();
//         if ($configExists) {
//             return $configExists->value;
//         } else {
//             return Config::where(['slug' => $slug])->where('status', 1)->value('value');
//         }
//     } else {
//         return Config::where(['slug' => $slug])->where('status', 1)->value('value');
//     }
// }


// function getConfig($slug)
// {
//     if (authUser()) {
//         $configExists = Config::where(['slug' => $slug, 'status' => 1])->first();

//         if ($configExists) {
//             if ($configExists->files()->exists()) {
//                 return $configExists->files->first()->title ?? null;
//             }
//             return $configExists->value ?? null;
//         }

//         return null;
//     }

//     return Config::where(['slug' => $slug, 'status' => 1])->value('value');
// }

function getConfig($slug)
{
    $configExists = Config::where(['slug' => $slug, 'status' => 1])->first();

    if ($configExists) {
        if ($configExists->files()->exists()) {
            return $configExists->files->first()->title ?? null;
        }

        return app()->getLocale() === 'np' && !empty($configExists->value_np)
            ? $configExists->value_np
            : $configExists->value_en;
    }

    return null;
}

function configText($slug)
{
    if (authUser()) {
        $configExists = Config::where(['slug' => $slug, 'status' => 1])->first();

        if ($configExists) {
            return app()->getLocale() === 'np' && !empty($configExists->value_np)
                ? $configExists->value_np
                : $configExists->value_en;
        }

        return null;
    }

    return Config::where(['slug' => $slug, 'status' => 1])
        ->value(app()->getLocale() === 'np' && !empty(Config::where('slug', $slug)->value('value_np'))
            ? 'value_np'
            : 'value_en');
}





function statusBadge($item, $indexUrl)
{
    return $item->status ? '<a class="badge badge-success" href="' . $indexUrl . '/change-status/' . $item->id  . '">' . translate('Active') . '</a>' : '<a class="badge badge-danger" href="' . $indexUrl . '/change-status/' . $item->id  . '">' . translate('Inactive') . '</a>';
}

function availabilityBadge($item)
{
    return $item->is_available ? '<span class="badge badge-success">' . translate('Available') . '</span>' : '<span class="badge badge-danger">' . translate('Unavailable') . '</span>';
}


function paginate()
{
    return 10;
}

function authUser()
{
    return Auth::user();
}

function generateToken($length)
{
    return bin2hex(openssl_random_pseudo_bytes($length));
}

function generatePassword($length)
{
    return Str::random(6);
}

function printFirstNameOnly($name)
{
    $nameParts = explode(" ", $name);
    return $nameParts[0];
}

function moduleId($moduleName)
{
    return Module::where('route', $moduleName)->value('id') ?? null;
}

function limitWords($word, $limit)
{
    return Str::words($word, $limit, '...');
}

function urlFormatter($seg1, $seg2, $seg3)
{
    $url = $seg1 . '/' . $seg2 . '/' . $seg3;
    $finalUrl = preg_replace('/\d+/', '*', $url);
    return rtrim($finalUrl, '/');
}

function convertToTime($time)
{
    $dateTime = \Carbon\Carbon::parse($time);
    $time12Hour = $dateTime->format('Y-m-d h:i A');
    return $time12Hour;
}


function convertToAmount($amount)
{
    return  translate('Rs. ' . $amount) . '/-';
}

function indexImagePreview($item)
{
    return '<a class="image-link" href=" ' . asset($item->files()->value('path')) . '">   
    <img src="' . asset($item->files()->value('path'))  . '" width="120px" alt="" class="img-thumbnail">
    </a>
    ';
}

function formatter($name)
{
    $name = str_replace('_id', '', $name);
    $name = preg_replace('/\[[^\]]*\]/', '', $name);
    $formattedName = ucwords(str_replace('_', ' ', $name));
    return $formattedName;
}


function convertToJson($data)
{
    return array_map('trim', explode(',', $data));
}

function convertToString($array)
{
    return implode(', ', $array);
}

function generateSlug($string)
{
    $slug = strtolower($string);
    $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug;
}

function addressFormatter($data)
{
    return ($data->address ? $data->address . ', ' : '') . $data->municipality->name . ', ' . $data->district->name . ', ' . $data->province->name;
}

function noDataFound($colspan)
{
    return '<tr><th colspan=' . $colspan . ' class="text text-danger">' . translate('No data found.') . '</th></tr>';
}

function  convertToKg($weight)
{
    return translate($weight . 'K.G');
}

function  dates($nepaliDate)
{
    return [
        'eng' => NepaliCalendar::BS2AD($nepaliDate),
        'np' => $nepaliDate,
    ];
}

function featureBadge($item, $indexUrl)
{
    return $item->is_feature
        ? '<a class="badge badge-success" href="' . $indexUrl . '/change-feature/' . $item->id . '">' . translate('Yes') . '</a>'
        : '<a class="badge badge-secondary" href="' . $indexUrl . '/change-feature/' . $item->id . '">' . translate('No') . '</a>';
}

function sliderBadge($item, $indexUrl)
{
    return $item->is_slider
        ? '<a class="badge badge-info" href="' . $indexUrl . '/toggle-slider/' . $item->id . '">' . translate('Yes') . '</a>'
        : '<a class="badge badge-secondary" href="' . $indexUrl . '/toggle-slider/' . $item->id . '">' . translate('No') . '</a>';
}

function noticeBadge($item, $indexUrl)
{
    // dd($item);
    return $item->is_notice
        ? '<a class="badge badge-info" href="' . $indexUrl . '/toggle-notice/' . $item->id . '">' . translate('Yes') . '</a>'
        : '<a class="badge badge-secondary" href="' . $indexUrl . '/toggle-notice/' . $item->id . '">' . translate('No') . '</a>';
}


function noticeDocumentBadge($item, $indexUrl)
{

    if (!isset($item['file_ids']) || $item['file_ids'] === null) {
        return '<span class="badge badge-secondary">' . translate('No File IDs') . '</span>';
    }

    $fileId = $item['file_ids']->first();

    if (!$fileId) {
        return '<span class="badge badge-secondary">' . translate('No File') . '</span>';
    }

    $file = File::find($fileId);

    if (!$file) {
        return '<span class="badge badge-secondary">' . translate('File Not Found') . '</span>';
    }

    $url = route('toggleNotice', ['id' => $file->id]);

    return $file->is_notice
        ? '<a class="badge badge-info" href="' . $url . '">' . translate('Yes') . '</a>'
        : '<a class="badge badge-secondary" href="' . $url . '">' . translate('No') . '</a>';
}




function fileSizeCalculator($bytes)
{
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $i = 0;
    while ($bytes >= 1024 && $i < count($units) - 1) {
        $bytes /= 1024;
        $i++;
    }
    return round($bytes, 2) . ' ' . $units[$i];
}
function errorTitleFormatter($string)
{
    return str_replace(['[', ']'], ['.', ''], $string);
}

function titleDecoder($json, $key)
{
    $decodedTitle = json_decode($json, true);
    return $decodedTitle[$key];
}
