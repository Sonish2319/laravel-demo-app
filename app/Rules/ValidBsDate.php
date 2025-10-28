<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Helper\NepaliDateHelper;

class ValidBsDate implements Rule
{
    public function passes($attribute, $value)
    {
        return NepaliDateHelper::isValidBsDate($value);
    }

    public function message()
    {
        return 'The :attribute is not a valid Nepali (BS) date.';
    }
}
