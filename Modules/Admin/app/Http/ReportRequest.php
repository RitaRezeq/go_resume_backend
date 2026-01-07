<?php

namespace Modules\Admin\app\Http;

class ReportRequest extends \Illuminate\Foundation\Http\FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'reported_id' => ['required', 'exists:users,id'],
            'description' => ['nullable', 'string'],
            'category' => ['string', 'in:stolen_identity,bad_language,fraud,bad_behavior'],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return auth()->user()->id != $this->reported_id;
    }
}
