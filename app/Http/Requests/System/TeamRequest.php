<?php

namespace App\Http\Requests\System;

use Illuminate\Foundation\Http\FormRequest;

class TeamRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        // dd(request()->all());
        return [
            'name.eng' => [
                'required',
                'max:255',
                'regex:/^[a-zA-Z0-9 .]+$/',
            ],
            'name.np' => [
                'nullable',
                'max:255',
                // 'regex:/^[\p{Devanagari} .]+$/u', 
            ],
            'email' => 'email:rfc,dns|max:191',
            'phone_number' => ['nullable', 'regex:/^\d{10}$/'],
        ];
    }
    public function messages()
    {
        return [
            'name.eng.required' => 'The English name field is required.',
            'name.eng.max' => 'The English name may not be greater than 255 characters.',
            'name.eng.regex' => 'The English name may only contain letters, numbers and spaces.',

            'name.np.max' => 'The Nepali name may not be greater than 255 characters.',
            'name.np.regex' => 'The Nepali name may only contain letters, numbers and spaces.',
            'phone_number.regex' => 'The Phone Number may only 10 digits of contain numbers and spaces.',
        ];
    }
}
