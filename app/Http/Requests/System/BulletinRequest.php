<?php

namespace App\Http\Requests\System;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\ValidBsDate;

class BulletinRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|array',
            'title.eng' => 'required|string|max:255',
            'title.np' => 'nullable|string|max:255',
            'rank' => 'nullable|integer',
            'document_type_id' => 'nullable',
            'description' => 'nullable|string',
            'status' => 'nullable|boolean',
            'published_date' => ['nullable', new ValidBsDate], 
            'is_special' => 'nullable|boolean',
        ];
    }
}
