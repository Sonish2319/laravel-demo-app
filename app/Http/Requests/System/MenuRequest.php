<?php

namespace App\Http\Requests\System;

use App\Rules\NepaliDateRule;
use Illuminate\Foundation\Http\FormRequest;

class MenuRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        dd('here');
        return [
            'title_np' => 'required',
            'title_eng' => 'required',
        ];
    }
}
