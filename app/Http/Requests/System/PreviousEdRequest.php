<?php

namespace App\Http\Requests\System;

use Illuminate\Foundation\Http\FormRequest;

class PreviousEdRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name.eng' => [
                'required',
                'max:255',
                'regex:/^[a-zA-Z .]+$/'

            ],
            'name.np' => [
                'max:255',
                // 'regex:/^[\p{Devanagari} ]+$/u',
            ],

            'email' => 'nullable|email:rfc,dns|max:191|unique:users,email',

        ];
    }
    public function messages()
    {
        return [
            'name.eng.required' => 'The English name field is required.',
            'name.eng.max' => 'The English name may not be greater than 255 characters.',
            'name.eng.regex' => 'The English name may only contain letters, dot and spaces.',

            'name.np.max' => 'The Nepali name may not be greater than 255 characters.',
            'name.np.regex' => 'The Nepali name may only contain letters, numbers and spaces.',
        ];
    }
}
