<?php

namespace App\Http\Requests\System;

use Illuminate\Foundation\Http\FormRequest;

class DocumentRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            // 'document' => 'required|file|max:20048'
            'document' => 'file|mimes:pdf|max:20048',
        ];
    }
}
