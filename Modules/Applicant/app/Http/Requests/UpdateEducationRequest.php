<?php

namespace Modules\Applicant\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEducationRequest extends FormRequest
{
    public function rules()
    {
        return [
            'end_date' => ['sometimes', 'date'],
            'start_date' => ['sometimes', 'date'],
            'pdf' => ['sometimes', 'mimes:pdf'],
            'link' => ['sometimes', 'string'],
            'grade' => ['sometimes', 'numeric', 'min:1', 'max:100'],
            'description' => ['sometimes', 'string'],
            'university' => ['sometimes', 'string'],
            'name' => ['sometimes', 'string'],
        ];
    }

}
