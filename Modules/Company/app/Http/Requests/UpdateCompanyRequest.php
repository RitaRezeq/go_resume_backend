<?php

namespace Modules\Company\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCompanyRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $user_id = auth()->user()->id;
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
            'mission' => ['sometimes', 'string'],
            'vision' => ['sometimes', 'string'],
            'about' => ['sometimes', 'string'],
            'location' => ['sometimes', 'string'],
            'city_id' => ['sometimes', 'exists:cities,id'],
            'work_field_id' => ['sometimes', 'exists:work_fields,id'],
            'fcm_token' => ['sometimes', 'string'],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

}
