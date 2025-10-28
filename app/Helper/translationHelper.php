<?php

use App\Models\System\Translation;
use Illuminate\Support\Facades\Cache;

function translatePagination($currentPage, $recordsPerPage, $totalRecords)
{
    $startRecord = ($currentPage - 1) * $recordsPerPage + 1;
    $endRecord = min($currentPage * $recordsPerPage, $totalRecords);

    // Adjust the translation based on the locale
    if (app()->getLocale() === 'np') {
        return translate($totalRecords) . " प्रविष्टिहरू मध्ये " .
            translate($startRecord) . " देखि " .
            translate($endRecord) . " देखाउँदै।";
    }

    return "Showing $startRecord to $endRecord of $totalRecords entries.";
}

function translate($text)
{
    if (is_array($text)) {
        $currentLocale = app()->getLocale();
        if ($currentLocale === 'np') {
            return isset($text['np']) ? $text['np'] : $text['eng'];
        } else {
            return $text['eng'];
        }
    }

    $decoded = json_decode($text);
    $isJson = json_last_error() === JSON_ERROR_NONE && (is_object($decoded) || is_array($decoded));


    if ($isJson) {
        $word = json_decode($text);
        $currentLocale = app()->getLocale();
        if ($currentLocale === 'np') {
            return $word->np;
        } else {
            return $word->eng ?? $text;
        }
    }

    // Using Cache
    $cacheKey = 'translations.all';

    // $translations = Cache::remember($cacheKey, 3600, function () {
    //     return Translation::pluck('local', 'english')->toArray();
    // });


    $translations = config('translations.theTranslations');



    $lowercaseText = trim(strtolower($text));
    $currentLocale = app()->getLocale();

    if ($currentLocale == 'en') {
        return $text;
    }

    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $lowercaseText)) {
        return join('-', array_map(function ($part) use ($translations) {
            return join('', array_map(function ($digit) use ($translations) {
                return $translations[$digit] ?? $digit;
            }, str_split($part)));
        }, explode('-', $lowercaseText)));
    }

    preg_match_all('/[a-zA-Z]+|\d+/', $lowercaseText, $matches);

    $elements = $matches[0];


    if (array_key_exists($lowercaseText, $translations)) {
        return $translations[$lowercaseText];
    } elseif (isset($elements[0]) && $elements[0] == 'select') {
        return textFormatter($elements, $elements[0]) . ' ' . $translations[$elements[0]];
    } elseif (end($elements) == 'detail' || end($elements) == 'type') {
        return textFormatter($elements, end($elements)) . 'को' . ' ' . $translations[end($elements)];
    } elseif (end($elements) == 'management') {
        return textFormatter($elements, end($elements)) . ' ' . $translations[end($elements)];
    } elseif (isset($elements[0]) && in_array($elements[0], ['create', 'update'])) {
        return textFormatter($elements, $elements[0]) . ' ' . $translations[$elements[0]];
    }

    $translatedElements = array_map(function ($element) use ($translations) {
        if (array_key_exists($element, $translations)) {
            return $translations[$element];
        }

        if (is_numeric($element)) {
            return join('', array_map(function ($digit) use ($translations) {
                return $translations[$digit] ?? $digit;
            }, str_split($element)));
        }
        return $element;
    }, $elements);

    return join(' ', $translatedElements);
}

function textFormatter($elements, $keyword)
{
    $filteredWords = array_filter($elements, function ($word) use ($keyword) {
        return strtolower($word) !== $keyword;
    });

    $joinedWords = join(' ', $filteredWords);
    return translate($joinedWords);
}

function searchResultLink($matches, $searchKeyword)
{
    if ($searchKeyword == 'en') {
        $searchKeywordLower = strtolower($searchKeyword);
    } else {
        $searchKeywordLower = $searchKeyword;
    }
    foreach ($matches as $theMatch) {
        if (isset($theMatch->name)) {
            $inputText = json_decode($theMatch->name, true);
        } elseif (isset($theMatch->title)) {
            if (gettype($theMatch->title) == "array") {
                $inputText = $theMatch->title;
            } else {
                $inputText = json_decode($theMatch->title, true);
            }
        }

        if (isset($theMatch->name) || isset($theMatch->title)) {
            if (app()->getLocale() == 'np') {
                $input = $inputText['np'];
            } elseif (app()->getLocale() == 'en') {
                $input = $inputText['eng'];
            }
            $outputLinkTextTitleName = searchGetSentenceNameTitle($input, $searchKeywordLower); //returns '' if not found            
            if (isset($theMatch->description)) {
                $inputDes = $theMatch->description;
                $outputLinkTextDescription = searchGetSentenceDescription($inputDes, $searchKeywordLower); //returns '' if not found
                if (($outputLinkTextTitleName == '') && ($outputLinkTextDescription == '')) {
                    $outputLink = $outputLinkTextTitleName;
                } elseif (($outputLinkTextTitleName != '') && ($outputLinkTextDescription == '')) {
                    $outputLink = $outputLinkTextTitleName;
                } elseif (($outputLinkTextTitleName == '') && ($outputLinkTextDescription != '')) {
                    $outputLink = $input . '<br>' . $outputLinkTextDescription;
                } elseif (($outputLinkTextTitleName != '') && ($outputLinkTextDescription != '')) {
                    $outputLink = $outputLinkTextTitleName . '<br>' . $outputLinkTextDescription;
                }
            } else {
                $outputLink = $outputLinkTextTitleName;
            }
        } elseif (isset($theMatch->description)) {
            $input = $theMatch->description;
            $outputLinkTextDescription = searchGetSentenceDescription($input, $searchKeywordLower); //returns '' if not found
            $outputLink = $outputLinkTextDescription;
        }
        $theMatch->outputlink = $outputLink;
    }
    return $matches;
}

function searchGetSentenceDescription($input, $searchKeyword)
{
    // Make the input case-insensitive and ensure it's wrapped in word boundaries.
    $pattern = '/([^.!?]*\b' . preg_quote($searchKeyword, '/') . '\b[^.!?]*[.!?])/i';

    // Find all matches of sentences containing the $input
    preg_match_all($pattern, $input, $matches);
    // If there are matches, get the latest one (last match)
    if (!empty($matches[0])) {
        // Get the latest sentence
        $latest_sentence = end($matches[0]);

        // Replace the $input with <b> tags in the latest sentence
        $output = preg_replace('/\b' . preg_quote($searchKeyword, '/') . '\b/i', '<b>$0</b>', $latest_sentence);
    } else {
        // If no match is found, return an empty string or the original description
        $output = '';
    }
    return $output;
}

function searchGetSentenceNameTitle($input, $searchKeyword)
{
    // Use preg_replace to replace the search term with the highlighted version
    $pattern = '/(' . preg_quote($searchKeyword, '/') . ')/i'; // Case-insensitive search
    if (preg_match($pattern, $input) === 0) {
        return ''; // Return empty string if search term is not found
    }
    $replacement = '<b>$1</b>'; // Wrap the matched search term in <b> tags
    // Perform the replacement
    $output = preg_replace($pattern, $replacement, $input);
    return $output;
}


function translateNumbers($dateArray)
{
    $date = app()->getLocale() === 'np' ? ($dateArray['np'] ?? '') : ($dateArray['eng'] ?? '');

    if (!is_string($date) || empty($date)) {
        return '';
    }

    if (app()->getLocale() === 'np') {
        $englishNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $devanagariNumbers = ['०', '१', '२', '३', '४', '५', '६', '७', '८', '९'];
        $date = str_replace($englishNumbers, $devanagariNumbers, $date);
    }
    return $date;
}
