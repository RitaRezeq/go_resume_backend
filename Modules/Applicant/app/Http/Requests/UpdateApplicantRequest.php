<?php

namespace Modules\Applicant\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Applicant\Policies\ApplicantPolicy;

class UpdateApplicantRequest extends FormRequest
{
    public function rules(): array
    {
        $user_id = auth()->user();
        return [
            'cover_image' => ['sometimes', 'mimes:png,jpg,jpeg,webp'],
            'profile_image' => ['sometimes', 'mimes:png,jpg,jpeg,webp'],
            'website_link' => ['sometimes', 'string'],
            'instagram' => ['sometimes', 'string'],
            'facebook' => ['sometimes', 'string'],
            'linkedin' => ['sometimes', 'string'],
            'mobile' => ['sometimes', 'size:12', Rule::unique('users')->ignore($user_id)],
            'full_name' => ['sometimes', 'string'],
            'email' => ['sometimes', 'email', Rule::unique('users')->ignore($user_id)],
            'dob' => ['sometimes', 'date_format:Y-m-d', 'before:today'],
            'gender' => ['sometimes', 'in:f,m,none'],
            'resume' => ['sometimes'],
            'work_field_id' => ['sometimes', 'exists:work_fields,id'],
            'city_id' => ['sometimes', 'exists:cities,id'],
            'bio' => ['sometimes', 'string'],
            'skills' => ['sometimes', 'array'],
            'skills.*' => ['exists:skills,id'],
            'fcm_token' => ['sometimes', 'string'],
        ];
    }

}
