<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class ApplicationRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'university' => 'required|string|max:255',
            'phone_number' => 'required|string|min:10|unique:applicants,phone_number',
            'course' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:applicants,email',
            'github_url' => 'nullable|url|max:255|unique:applicants,github_url',
            'linkedin_url' => 'nullable|url|max:255|unique:applicants,linkedin_url',
            'dob' => 'required|date',
            'address' => 'required|string|max:255',
            'referral' => 'required|string|max:255',
            'resume' => 'required|mimes:pdf|max:2048',
            'g-recaptcha-response' => 'required|captcha'
        ];
    }

    public function messages()
    {
        return [
            'g-recaptcha-response.required' => 'Please complete the reCAPTCHA.'
        ];
    }
}
