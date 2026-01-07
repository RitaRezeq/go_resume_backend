<?php

namespace Modules\Auth\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Auth\app\Models\User;

/**
 * @property mixed $verification_code
 * @property mixed $mobile
 */
class VerifyAndRegisterRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'mobile' => ['required', 'string', 'size:12', Rule::unique(User::class),'exists:mobile_verifications'],
            'email' => ['string', 'email', 'max:255', Rule::unique(User::class)],
            'password' => ['required', 'string', 'min:8'],
            'cover_image' => ['mimes:png,jpeg,jpg,webp'],
            'profile_image' => ['mimes:png,jpeg,jpg,webp'],
            'website_link' => ['string'],
            'instagram' => ['string'],
            'facebook' => ['string'],
            'linkedin' => ['string'],
            'is_company' => ['required', 'boolean'],
            'verification_code' => ['required', 'numeric', 'digits:4', 'exists:mobile_verifications'],
            'fcm_token' => ['string'],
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
